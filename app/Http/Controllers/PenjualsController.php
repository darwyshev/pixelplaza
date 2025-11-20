<?php

namespace App\Http\Controllers;

use App\Models\Penjual;
use App\Models\User;
use App\Models\Order;
use App\Models\Withdrawal;
use Illuminate\Http\Request;

class PenjualsController extends Controller
{
    /**
     * Tampilkan form create produk
     */
    public function create()
    {
        return view('penjuals.create');
    }
    
    /**
     * Simpan produk baru
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'foto_produk' => 'nullable|image|mimes:jpeg,png,jpg,gif|min:0',
            'judul_produk' => 'required|string|max:255',
            'link' => 'nullable|url|max:500',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|string', // Tetap string untuk menerima format dengan titik
        ]);

        // Tambahkan user_id dari user yang sedang login
        $data['user_id'] = auth()->id();

        // Bersihkan format harga - hapus titik dan konversi ke integer
        $data['harga'] = (int) str_replace('.', '', $data['harga']);

        if ($request->hasFile('foto_produk')) {
            $foto = $request->file('foto_produk');
            $namaFoto = time() . '.' . $foto->getClientOriginalExtension();
            $foto->move(public_path('uploads'), $namaFoto);
            $data['foto_produk'] = $namaFoto;
        } else {
            $data['foto_produk'] = null;
        }

        Penjual::create($data);
        
        return back()->with('success', 'Produk berhasil ditambahkan!');
    }

    /**
     * Tampilkan katalog produk untuk penjual yang sedang login
     */
    public function katalog()
    {
        // Hanya tampilkan produk milik user yang sedang login
        $produk = Penjual::myProducts()->latest()->get();
        return view('katalog', compact('produk'));
    }

    /**
     * Tampilkan katalog semua produk (untuk admin atau guest)
     */
    public function katalogSemua()
    {
        $produk = Penjual::with('user')->latest()->get();
        return view('katalog-semua', compact('produk'));
    }

    /**
     * Tampilkan katalog produk untuk penjual tertentu
     */
    public function katalogPenjual($userId)
    {
        $penjual = User::findOrFail($userId);
        $produk = Penjual::byUser($userId)->latest()->get();
        
        return view('katalog-penjual', compact('produk', 'penjual'));
    }

    /**
     * Tampilkan katalog dengan username/slug penjual
     */
    public function katalogByUsername($username)
    {
        $penjual = User::where('name', $username)->firstOrFail();
        $produk = Penjual::byUser($penjual->id)->latest()->get();
        
        return view('katalog-penjual', compact('produk', 'penjual'));
    }

    /**
     * Tampilkan detail produk
     */
    public function detailProduk($id)
    {
        $produk = Penjual::with('user')->findOrFail($id);
        
        // Produk terkait dari penjual yang sama
        $produkTerkait = Penjual::where('user_id', $produk->user_id)
                               ->where('id', '!=', $id)
                               ->inRandomOrder()
                               ->limit(4)
                               ->get();
        
        return view('detailproduk', compact('produk', 'produkTerkait'));
    }

    /**
     * Tampilkan halaman my-lynk untuk penjual (hanya produk sendiri)
     */
    public function mylynk()
    {
        $produk = Penjual::myProducts()->latest()->get();
        return view('my-lynk', compact('produk'));
    }

    /**
     * Tampilkan halaman setting
     */
    public function setting()
    {
        return view('penjuals.setting');
    }

    /**
     * Tampilkan halaman profil penjual
     */
    public function profilPenjual()
    {
        $user = auth()->user();
        $userPenjuals = Penjual::where('user_id', $user->id)->get();
        
        // Get total PAID orders (total penjualan)
        $totalPenjualan = Order::whereIn('product_id', $userPenjuals->pluck('id'))
            ->where('payment_status', 'paid')
            ->count();
        
        return view('profil-penjual', compact('user', 'userPenjuals', 'totalPenjualan'));
    }

    /**
     * Update profil penjual
     */
    public function updateProfilPenjual(Request $request)
    {
        $user = auth()->user();
        
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
        ]);

        // Handle profile picture upload
        if ($request->hasFile('profile_picture')) {
            // Delete old profile picture if exists
            if ($user->profile_picture && file_exists(public_path('uploads/profiles/' . $user->profile_picture))) {
                unlink(public_path('uploads/profiles/' . $user->profile_picture));
            }

            $file = $request->file('profile_picture');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/profiles'), $filename);
            $data['profile_picture'] = $filename;
        }

        $user->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Profil berhasil diperbarui!'
        ]);
    }

    /**
     * Update produk (hanya produk sendiri)
     */
    public function update(Request $request, $id)
    {
        $produk = Penjual::where('user_id', auth()->id())->findOrFail($id);
        
        $data = $request->validate([
            'foto_produk' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'judul_produk' => 'required|string|max:255',
            'link' => 'nullable|url|max:500',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|string', // Ubah dari numeric ke string
        ]);

        // Bersihkan format harga - hapus titik dan konversi ke integer
        $data['harga'] = (int) str_replace('.', '', $data['harga']);

        if ($request->hasFile('foto_produk')) {
            if ($produk->foto_produk && file_exists(public_path('uploads/' . $produk->foto_produk))) {
                unlink(public_path('uploads/' . $produk->foto_produk));
            }
            
            $foto = $request->file('foto_produk');
            $namaFoto = time() . '.' . $foto->getClientOriginalExtension();
            $foto->move(public_path('uploads'), $namaFoto);
            $data['foto_produk'] = $namaFoto;
        }

        $produk->update($data);
        
        // Return JSON for AJAX requests
        if ($request->expectsJson() || $request->header('Accept') === 'application/json') {
            return response()->json([
                'success' => true,
                'message' => 'Produk berhasil diupdate',
                'data' => $produk
            ], 200, ['Content-Type' => 'application/json']);
        }
        
        // Fallback to redirect for non-AJAX requests
        return redirect()->route('my-lynk')->with('success', 'Produk berhasil diupdate!');
    }

    /**
     * Hapus produk (hanya produk sendiri)
     */
    public function destroy($id)
    {
        $produk = Penjual::where('user_id', auth()->id())->findOrFail($id);
        
        if ($produk->foto_produk && file_exists(public_path('uploads/' . $produk->foto_produk))) {
            unlink(public_path('uploads/' . $produk->foto_produk));
        }
        
        $produk->delete();
        
        return redirect()->route('my-lynk')->with('success', 'Produk berhasil dihapus!');
    }

    /**
     * Tampilkan history penjualan (orders dari produk user) dengan search
     */
    public function history(Request $request)
    {
        $user = auth()->user();
        $search = $request->get('search');
        
        // Get all orders untuk produk user
        $query = Order::whereIn('product_id', Penjual::where('user_id', $user->id)->pluck('id'))
            ->with('product');
        
        // Filter berdasarkan search term
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('order_id', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_email', 'like', "%{$search}%")
                  ->orWhere('customer_phone', 'like', "%{$search}%");
            });
        }
        
        $orders = $query->orderByDesc('created_at')->paginate(10);
        
        return view('history', compact('orders'));
    }

    /**
     * Tampilkan detail produk untuk modal (AJAX)
     */
    public function show($id)
    {
        $produk = Penjual::with('user')->findOrFail($id);
        return response()->json([
            'id' => $produk->id,
            'judul_produk' => $produk->judul_produk,
            'link' => $produk->link,
            'harga' => $produk->harga,
            'foto_produk' => $produk->foto_produk ? asset('uploads/' . $produk->foto_produk) : null,
            'deskripsi' => $produk->deskripsi ?? 'Deskripsi produk akan segera ditambahkan.',
            'penjual' => $produk->user->name,
        ]);
    }

    /**
     * API untuk menambah ke keranjang
     */
    public function addToCart(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:penjuals,id',
            'quantity' => 'required|integer|min:1',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil ditambahkan ke keranjang!'
        ]);
    }

    /**
     * API untuk toggle wishlist
     */
    public function toggleWishlist(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:penjuals,id',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Wishlist berhasil diupdate!'
        ]);
    }

    /**
     * Tampilkan halaman riwayat aktivitas dengan statistik
     */
    public function riwayatAktivitas(Request $request)
    {
        $user = auth()->user();
        $search = $request->get('search');
        $status = $request->get('status');
        
        // Get all orders untuk produk user
        $query = Order::whereIn('product_id', Penjual::where('user_id', $user->id)->pluck('id'))
            ->with('product');
        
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
        
        // Get statistics
        $allOrders = Order::whereIn('product_id', Penjual::where('user_id', $user->id)->pluck('id'));
        $totalTransaksi = $allOrders->count();
        $transaksiSelesai = $allOrders->where('payment_status', 'paid')->count();
        $transaksiPending = $allOrders->where('payment_status', 'pending')->count();
        $transaksiFailed = $allOrders->where('payment_status', 'failed')->count();
        
        return view('riwayat-aktivitas', compact('activities', 'totalTransaksi', 'transaksiSelesai', 'transaksiPending', 'transaksiFailed', 'status'));
    }

    /**
     * API untuk get detail aktivitas (AJAX)
     */
    public function getActivityDetail($id)
    {
        $activity = Order::findOrFail($id);
        
        // Cek apakah user adalah penjual dari produk ini
        $userProducts = Penjual::where('user_id', auth()->id())->pluck('id');
        if (!$userProducts->contains($activity->product_id)) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }
        
        return response()->json([
            'id' => $activity->id,
            'order_id' => $activity->order_id,
            'customer_name' => $activity->customer_name,
            'customer_email' => $activity->customer_email,
            'payment_status' => $activity->payment_status,
            'product_name' => $activity->product->judul_produk ?? 'N/A',
            'quantity' => $activity->quantity ?? 1,
            'total_amount' => 'Rp ' . number_format((int)$activity->total_amount, 0, ',', '.'),
            'created_at' => $activity->created_at->format('d M Y H:i') . ' WIB',
        ]);
    }

    /**
     * Update custom URL untuk profile seller
     */
    public function updateUrl(Request $request)
    {
        // Ensure we always return JSON for AJAX requests
        if ($request->expectsJson() || $request->header('Accept') === 'application/json') {
            header('Content-Type: application/json; charset=UTF-8');
        }
        
        try {
            // Validasi input
            $validated = $request->validate([
                'custom_url' => [
                    'required',
                    'string',
                    'min:3',
                    'max:50',
                    'regex:/^[a-zA-Z0-9_-]+$/', // Alphanumeric, underscore, dan hyphen
                    'unique:users,custom_url,' . auth()->id(), // Unik kecuali untuk user saat ini
                ],
            ], [
                'custom_url.required' => 'URL custom harus diisi',
                'custom_url.min' => 'URL custom minimal 3 karakter',
                'custom_url.max' => 'URL custom maksimal 50 karakter',
                'custom_url.regex' => 'URL custom hanya boleh mengandung huruf, angka, underscore, dan hyphen',
                'custom_url.unique' => 'URL custom sudah digunakan oleh seller lain',
            ]);

            // Get current user
            $user = auth()->user();
            
            if (!$user) {
                throw new \Exception('User tidak ditemukan');
            }

            // Update user dengan custom URL
            $updateResult = $user->update(['custom_url' => $validated['custom_url']]);
            
            if (!$updateResult) {
                throw new \Exception('Gagal update database');
            }

            // Always return JSON response for AJAX
            if ($request->expectsJson() || $request->header('Accept') === 'application/json') {
                return response()->json([
                    'success' => true,
                    'message' => 'URL custom berhasil diperbarui',
                    'custom_url' => $validated['custom_url'],
                    'full_url' => 'https://pixelplaza/' . $validated['custom_url'],
                ], 200, ['Content-Type' => 'application/json']);
            }

            // Fallback to redirect for non-AJAX requests
            return back()->with('success', 'URL custom berhasil diperbarui menjadi: https://pixelplaza/' . $validated['custom_url']);
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Handle validation errors for AJAX requests
            if ($request->expectsJson() || $request->header('Accept') === 'application/json') {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $e->errors(),
                ], 422, ['Content-Type' => 'application/json']);
            }
            
            // For non-AJAX, re-throw to use default behavior
            throw $e;
            
        } catch (\Exception $e) {
            // Handle other exceptions for AJAX requests
            \Log::error('UpdateUrl Error: ' . $e->getMessage(), [
                'user_id' => auth()->id(),
                'exception' => get_class($e),
                'trace' => $e->getTraceAsString()
            ]);
            
            if ($request->expectsJson() || $request->header('Accept') === 'application/json') {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
                    'errors' => [],
                ], 500, ['Content-Type' => 'application/json']);
            }
            
            // For non-AJAX, re-throw
            throw $e;
        }
    }
}