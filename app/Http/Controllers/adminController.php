<?php

namespace App\Http\Controllers;

use App\Models\Penjual;
use App\Models\Order;
use App\Models\User;
use App\Models\Withdrawal;
use App\Models\Produk;
use Carbon\Carbon;
use Illuminate\Http\Request;

class adminController extends Controller
{
    public function dashboard()
    {
        // Total Pendapatan - Total dari SEMUA pendapatan akun penjual (SEMUA orders tanpa filter status)
        $totalRevenue = Order::sum('total_amount');
        
        // Pendapatan Bulan Ini - Total dari SEMUA pendapatan akun penjual di bulan ini (tanpa filter status)
        $monthlyRevenue = Order::whereYear('created_at', now()->year)
                                ->whereMonth('created_at', now()->month)
                                ->sum('total_amount');
        
        // Total Transaksi - Jumlah semua penjualan/orders (HANYA yang paid)
        $totalTransactions = Order::where('payment_status', 'paid')->count();
        
        // Pengguna Aktif - Semua akun yang terdaftar
        $activeUsers = User::count();
        
        // Data untuk chart (opsional)
        $todayRevenue = Order::whereDate('created_at', today())->sum('total_amount');
        $weeklyRevenue = Order::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->sum('total_amount');
        
        // Chart Data - Pendapatan per hari dalam minggu ini
        $chartLabels = [];
        $chartData = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $chartLabels[] = $date->format('d M');
            $dayRevenue = Order::whereDate('created_at', $date)->sum('total_amount');
            $chartData[] = $dayRevenue;
        }
        
        // Recent Activities - Aktivitas transaksi dan pendaftar terakhir
        $recentActivities = [];
        
        // Ambil transaksi terakhir
        $recentTransactions = Order::latest('created_at')
                                   ->take(5)
                                   ->get();
        
        foreach ($recentTransactions as $order) {
            $recentActivities[] = [
                'created_at' => $order->created_at,
                'title' => 'Transaksi: ' . $order->customer_name,
                'description' => 'Transaksi Rp ' . number_format((float)$order->total_amount, 0, ',', '.') . ' - ' . ucfirst($order->payment_status),
                'time' => $order->created_at ? $order->created_at->diffForHumans() : 'Waktu tidak diketahui',
                'icon' => 'fas fa-credit-card',
            ];
        }
        
        // Ambil pengguna terbaru
        $recentUsers = User::latest('created_at')->take(3)->get();
        
        foreach ($recentUsers as $user) {
            $recentActivities[] = [
                'created_at' => $user->created_at,
                'title' => 'Pengguna Baru: ' . $user->name,
                'description' => 'Bergabung ke sistem dengan email ' . $user->email,
                'time' => $user->created_at ? $user->created_at->diffForHumans() : 'Waktu tidak diketahui',
                'icon' => 'fas fa-user-plus',
            ];
        }
        
        // Urutkan berdasarkan yang paling baru (descending)
        usort($recentActivities, function($a, $b) {
            return $b['created_at']->timestamp <=> $a['created_at']->timestamp;
        });
        
        // Ambil hanya 5 aktivitas terbaru
        $recentActivities = array_slice($recentActivities, 0, 5);
        
        // DEBUG: Cek berapa banyak orders yang ada
        $debugInfo = [
            'totalOrdersPaid' => Order::where('payment_status', 'paid')->count(),
            'totalOrdersAll' => Order::count(),
            'currentMonth' => now()->format('Y-m'),
        ];
        
        return view('dbadmin', compact(
            'totalRevenue',
            'monthlyRevenue',
            'totalTransactions',
            'activeUsers',
            'todayRevenue',
            'weeklyRevenue',
            'chartLabels',
            'chartData',
            'recentActivities',
            'debugInfo'
        ));
    }

    /**
     * Daftar penjual dengan pagination dan filter
     */
    public function daftarPenjuals(Request $request)
    {
        // Start building the query
        $query = User::query();

        // Apply search filter
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('name', 'like', '%' . $searchTerm . '%')
                  ->orWhere('email', 'like', '%' . $searchTerm . '%');
            });
        }

        // Apply status filter
        if ($request->filled('status')) {
            if ($request->status == 'aktif') {
                // User aktif: is_suspended = false OR (is_suspended = true BUT suspended_until sudah lewat)
                $query->where(function($q) {
                    $q->where('is_suspended', false)
                      ->orWhereNull('is_suspended')
                      ->orWhere(function($subQ) {
                          $subQ->where('is_suspended', true)
                               ->where('suspended_until', '<', now());
                      });
                });
            } elseif ($request->status == 'nonaktif') {
                // User nonaktif: is_suspended = true AND (suspended_until NULL OR suspended_until >= sekarang)
                $query->where('is_suspended', true)
                      ->where(function($q) {
                          $q->whereNull('suspended_until')
                            ->orWhere('suspended_until', '>=', now());
                      });
            }
        }

        // Apply sorting for products count
        if ($request->filled('sort')) {
            if ($request->sort == 'terbanyak') {
                // Sort by product count descending
                $query->withCount(['produk as products_count'])->orderBy('products_count', 'desc');
            } elseif ($request->sort == 'terdikit') {
                // Sort by product count ascending
                $query->withCount(['produk as products_count'])->orderBy('products_count', 'asc');
            }
        } else {
            // Default sorting by newest first
            $query->orderBy('created_at', 'desc');
        }

        // Paginate results with 10 items per page
        $users = $query->paginate(10);

        // Append query parameters to pagination links
        $users->appends($request->query());

        return view('daftarpenjuals', compact('users'));
    }

    public function profil()
    {
        $admin = auth()->user();
        return view('profil', compact('admin'));
    }

    public function laporankeuangan(Request $request) {
        // Get search parameter
        $search = $request->get('search');
        
        // Get total revenue - sama dengan di dashboard (SEMUA orders tanpa filter status)
        $totalRevenue = Order::sum('total_amount');
        
        // Get total admin fee (dari convenience_fee semua transaksi yang paid)
        $totalAdminFee = Order::where('payment_status', 'paid')->sum('convenience_fee');
        
        // Get total saldo that was given to sellers (dari tabel users kolom saldo)
        $totalSaldoPenjual = User::sum('saldo');
        
        // Calculate admin profit = total admin fee - total saldo yang sudah diberikan ke penjual
        $adminProfit = $totalAdminFee - $totalSaldoPenjual;
        
        // Get total transactions count
        $totalTransactions = Order::where('payment_status', 'paid')->count();
        
        // Get pending withdrawals count - with fallback if table doesn't exist
        $withdrawPending = 0;
        try {
            $withdrawPending = \DB::table('withdrawals')
                ->where('status', 'pending')
                ->count();
        } catch (\Exception $e) {
            // Table doesn't exist or error occurred, default to 0
            $withdrawPending = 0;
        }
        
        // Build query with search filter
        $query = Order::with(['product' => function($query) {
                $query->with('user');
            }])
            ->where('payment_status', 'paid');
        
        // Apply search filter
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('order_id', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_email', 'like', "%{$search}%")
                  ->orWhere('customer_phone', 'like', "%{$search}%")
                  ->orWhereHas('product.user', function($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%");
                  });
            });
        }
        
        // Get all transactions with pagination
        $allTransactions = $query->latest()->paginate(10);
        
        // Format transactions for display
        $transaksiPenjual = $allTransactions->map(function($transaction) {
            return [
                'id' => $transaction->id,
                'nama_penjual' => $transaction->product->user->name ?? 'N/A',
                'nominal' => $transaction->total_amount,
                'biaya_admin' => $transaction->convenience_fee,
                'tanggal' => $transaction->created_at->format('d-m-Y'),
                'status' => $transaction->payment_status
            ];
        })->toArray();
        
        // Calculate saldo admin = total revenue (saldo awal) - total admin fee yang dikeluarkan
        $saldoAdmin = $totalRevenue - $totalAdminFee;
        
        return view('laporankeuangan', [
            'saldoAdmin' => $saldoAdmin,
            'totalSaldoAwal' => $totalRevenue,
            'totalBiayaAdmin' => $totalAdminFee,
            'totalSaldoPenjual' => $totalSaldoPenjual,
            'adminProfit' => $adminProfit,
            'totalTransaksi' => $totalTransactions,
            'withdrawPending' => $withdrawPending,
            'transaksiPenjual' => $transaksiPenjual,
            'transactions' => $allTransactions,
            'search' => $search
        ]);
    }

    public function detailPenjual($id)
    {
        $user = User::findOrFail($id);
        // Load relationships for better performance
        $user->load(['produk' => function($query) {
            $query->latest()->take(10); // Load latest 10 products
        }]);
        
        // Calculate seller metrics
        $totalProducts = $user->produk()->count();
        $totalOrders = Order::whereIn('product_id', $user->produk()->pluck('id'))->count();
        $totalPaidOrders = Order::whereIn('product_id', $user->produk()->pluck('id'))
            ->where('payment_status', 'paid')
            ->count();
        $totalRevenue = Order::whereIn('product_id', $user->produk()->pluck('id'))
            ->where('payment_status', 'paid')
            ->sum('total_amount');
        
        // Get recent transactions
        $recentTransactions = Order::whereIn('product_id', $user->produk()->pluck('id'))
            ->latest()
            ->take(5)
            ->get();
        
        // Get all products with their metrics
        $products = $user->produk()->with(['orders' => function($query) {
            $query->where('payment_status', 'paid');
        }])->get();
        
        $data = compact('user', 'totalProducts', 'totalOrders', 'totalPaidOrders', 'totalRevenue', 'recentTransactions', 'products');
        
        return view('detailpenjual', $data);
    }

    public function suspendPenjual(Request $request, $id)
    {
        $request->validate([
            'duration' => 'required|in:1week,1month,3months,6months,permanent',
            'reason' => 'nullable|string|max:500'
        ]);

        $user = User::findOrFail($id);
        $admin = auth()->user();
        
        // Jika admin tidak terdeteksi, gunakan fallback
        $adminId = $admin ? $admin->id : null;
        
        // Calculate suspension end date based on duration
        $suspensionEnd = null;
        switch($request->duration) {
            case '1week':
                $suspensionEnd = Carbon::now()->addWeek();
                break;
            case '1month':
                $suspensionEnd = Carbon::now()->addMonth();
                break;
            case '3months':
                $suspensionEnd = Carbon::now()->addMonths(3);
                break;
            case '6months':
                $suspensionEnd = Carbon::now()->addMonths(6);
                break;
            case 'permanent':
                $suspensionEnd = null; // Permanent suspension
                break;
        }

        // Update user status
        $user->update([
            'is_suspended' => true,
            'suspended_until' => $suspensionEnd,
            'suspended_at' => Carbon::now(),
            'suspended_by' => $adminId,
            'suspension_reason' => $request->reason ?? 'Suspended by admin'
        ]);

        return redirect()->back()->with('success', 'Penjual berhasil disuspend');
    }

    public function unsuspendPenjual($id)
    {
        $user = User::findOrFail($id);
        
        $user->update([
            'is_suspended' => false,
            'suspended_until' => null,
            'suspension_reason' => null
        ]);

        return redirect()->back()->with('success', 'Suspend penjual berhasil dicabut');
    }

    public function deletePenjual($id)
    {
        $user = User::findOrFail($id);
        
        // Handle related data (products) before deleting user
        $user->produk()->delete(); // Delete all products first
        
        $userName = $user->name;
        $user->delete();

        return redirect()->route('daftarpenjual')->with('success', "Penjual {$userName} berhasil dihapus");
    }

    public function withdraw()
    {
        return view('withdraw');
    }

    /**
     * Daftar semua produk dengan pagination dan filter
     */
    public function allproduct(Request $request)
    {
        $query = Penjual::with('user'); // Load relasi user untuk menampilkan nama penjual
        
        // Jika ada pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('judul_produk', 'LIKE', '%' . $search . '%')
                  ->orWhere('deskripsi', 'LIKE', '%' . $search . '%')
                  ->orWhereHas('user', function($userQuery) use ($search) {
                      $userQuery->where('name', 'LIKE', '%' . $search . '%');
                  });
            });
        }
        
        // Filter berdasarkan kategori jika ada
        if ($request->filled('category')) {
            $query->where('kategori', $request->category);
        }
        
        // Filter berdasarkan harga
        if ($request->filled('price_range')) {
            switch($request->price_range) {
                case 'under_100k':
                    $query->where('harga', '<', 100000);
                    break;
                case '100k_500k':
                    $query->whereBetween('harga', [100000, 500000]);
                    break;
                case '500k_1m':
                    $query->whereBetween('harga', [500000, 1000000]);
                    break;
                case 'over_1m':
                    $query->where('harga', '>', 1000000);
                    break;
            }
        }
        
        // Sorting
        if ($request->filled('sort')) {
            switch($request->sort) {
                case 'newest':
                    $query->latest();
                    break;
                case 'oldest':
                    $query->oldest();
                    break;
                case 'price_low':
                    $query->orderBy('harga', 'asc');
                    break;
                case 'price_high':
                    $query->orderBy('harga', 'desc');
                    break;
                case 'name_az':
                    $query->orderBy('judul_produk', 'asc');
                    break;
                case 'name_za':
                    $query->orderBy('judul_produk', 'desc');
                    break;
                default:
                    $query->latest();
            }
        } else {
            $query->latest();
        }
        
        // Paginate dengan 10 produk per halaman
        $produk = $query->paginate(6);
        
        // Append query parameters to pagination links
        $produk->appends($request->query());
        
        return view('allproduct', compact('produk'));
    }

    /**
     * Tampilkan halaman riwayat aktivitas admin (semua penjual)
     */
    public function riwayatAktivitas(Request $request)
    {
        $search = $request->get('search');
        $status = $request->get('status');
        
        // Get all orders dari semua penjual
        $query = Order::with(['product', 'product.user']);
        
        // Filter berdasarkan search term
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('order_id', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_email', 'like', "%{$search}%")
                  ->orWhere('customer_phone', 'like', "%{$search}%");
            });
        }
        
        // Filter berdasarkan status pembayaran
        if ($status) {
            $query->where('payment_status', $status);
        }
        
        $activities = $query->orderByDesc('created_at')->paginate(10);
        
        // Get statistics dari semua orders
        $totalTransaksi = Order::count();
        $transaksiSelesai = Order::where('payment_status', 'paid')->count();
        $transaksiPending = Order::where('payment_status', 'pending')->count();
        $transaksiFailed = Order::where('payment_status', 'failed')->count();
        
        return view('admin-riwayat-aktivitas', compact('activities', 'totalTransaksi', 'transaksiSelesai', 'transaksiPending', 'transaksiFailed', 'status'));
    }

    /**
     * Hapus produk oleh admin
     */
    public function deleteProduct($id)
    {
        try {
            $produk = Penjual::findOrFail($id);
            
            // Simpan nama produk untuk pesan success
            $productName = $produk->judul_produk;
            
            // Hapus file foto jika ada
            if ($produk->foto_produk && file_exists(public_path('uploads/' . $produk->foto_produk))) {
                unlink(public_path('uploads/' . $produk->foto_produk));
            }
            
            // Hapus produk dari database
            $produk->delete();
            
            return redirect()->route('allproduct')->with('success', "Produk '{$productName}' berhasil dihapus");
            
        } catch (\Exception $e) {
            return redirect()->route('allproduct')->with('error', 'Terjadi kesalahan saat menghapus produk. Silakan coba lagi.');
        }
    }

    /**
     * Get statistics for dashboard
     */
    public function getStatistics()
    {
        return [
            'total_users' => User::count(),
            'active_users_month' => User::where('created_at', '>=', now()->startOfMonth())->count(),
            'registered_today' => User::where('created_at', '>=', now()->startOfDay())->count(),
            'total_products' => Penjual::count(),
            'suspended_users' => User::where('is_suspended', true)->count()
        ];
    }

    /**
     * Tampilkan halaman withdrawal management
     */
    public function withdrawalManagement(Request $request)
    {
        $status = $request->get('status', 'pending');
        $search = $request->get('search');
        
        $query = Withdrawal::with('user', 'approvedBy');
        
        // Filter berdasarkan status
        if ($status) {
            $query->where('status', $status);
        }
        
        // Filter berdasarkan search
        if ($search) {
            $query->whereHas('user', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }
        
        $withdrawals = $query->orderBy('created_at', 'desc')->paginate(15);
        
        // Get statistics
        $statistics = [
            'pending' => Withdrawal::where('status', 'pending')->count(),
            'approved' => Withdrawal::where('status', 'approved')->count(),
            'rejected' => Withdrawal::where('status', 'rejected')->count(),
            'total_pending_amount' => Withdrawal::where('status', 'pending')->sum('amount'),
        ];
        
        return view('admin.withdrawal-management', compact('withdrawals', 'statistics', 'status', 'search'));
    }

    /**
     * Approve withdrawal request
     */
    public function approveWithdrawal(Request $request, $withdrawalId)
    {
        $withdrawal = Withdrawal::findOrFail($withdrawalId);
        
        if (!$withdrawal->isPending()) {
            return redirect()->back()
                ->with('error', 'Withdrawal request tidak bisa diapprove. Status: ' . $withdrawal->status);
        }
        
        // Approve dan kurangi saldo
        $withdrawal->approve(auth()->id());
        
        return redirect()->back()
            ->with('success', 'Withdrawal request berhasil disetujui. Saldo penjual berkurang sebesar Rp ' . number_format((float)$withdrawal->amount, 0, ',', '.'));
    }

    /**
     * Reject withdrawal request
     */
    public function rejectWithdrawal(Request $request, $withdrawalId)
    {
        $request->validate([
            'reason' => 'required|string|max:500',
        ]);
        
        $withdrawal = Withdrawal::findOrFail($withdrawalId);
        
        if (!$withdrawal->isPending()) {
            return redirect()->back()
                ->with('error', 'Withdrawal request tidak bisa ditolak. Status: ' . $withdrawal->status);
        }
        
        // Reject dengan alasan
        $withdrawal->reject(auth()->id(), $request->reason);
        
        return redirect()->back()
            ->with('success', 'Withdrawal request berhasil ditolak.');
    }
}