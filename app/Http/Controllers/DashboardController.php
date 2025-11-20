<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Tampilkan dashboard yang berisi metrik untuk penjual yang sedang login
     */
    public function index()
    {
        $userId = auth()->id();

        // Pastikan ada user yang login
        if (!$userId) {
            return redirect()->route('login');
        }

        // Log untuk debugging
        \Log::info('Dashboard accessed by user: ' . $userId);

        // Cek jumlah produk milik user
        $userProducts = \App\Models\Penjual::where('user_id', $userId)->pluck('id');
        \Log::info('User product IDs: ' . $userProducts->implode(', '));

        // Cek jumlah orders untuk produk-produk user
        $userOrders = Order::whereIn('product_id', $userProducts)->get();
        \Log::info('User orders count: ' . $userOrders->count(), ['orders' => $userOrders->pluck('id')->toArray()]);

        // Query builder dasar: order yang terkait produk milik user
        // Untuk DEMO/DEVELOPMENT: hitung order dengan status PAID atau PENDING
        // Untuk PRODUCTION: ubah menjadi hanya STATUS_PAID
        $baseQuery = function () use ($userId) {
            return Order::whereHas('product', function ($q) use ($userId) {
                $q->where('user_id', $userId);
            })->whereIn('payment_status', [Order::STATUS_PAID, Order::STATUS_PENDING]);
        };

        // Total pendapatan (semua waktu)
        // Untuk DEMO: hitung PAID dan PENDING
        // Untuk PRODUCTION: ubah ke hanya Status_PAID
        $totalPendapatan = (float) Order::whereHas('product', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })->whereIn('payment_status', [Order::STATUS_PAID, Order::STATUS_PENDING])->sum('total_amount');

        // Pendapatan bulan ini
        // Untuk DEMO: hitung PAID dan PENDING
        // Untuk PRODUCTION: ubah ke hanya STATUS_PAID
        $now = Carbon::now();
        $pendapatanBulanan = (float) Order::whereHas('product', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })->whereIn('payment_status', [Order::STATUS_PAID, Order::STATUS_PENDING])
            ->whereMonth('created_at', $now->month)
            ->whereYear('created_at', $now->year)
            ->sum('total_amount');

        // Total pesanan (hanya PAID)
        $totalPesanan = (int) Order::whereHas('product', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })->where('payment_status', Order::STATUS_PAID)->count();

        // Produk terjual (hanya PAID orders)
        $produkTerjual = (int) Order::whereHas('product', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })->where('payment_status', Order::STATUS_PAID)->sum('quantity');

        // Aktivitas Terbaru - ambil orders milik user dengan pagination
        $aktivitas = Order::whereHas('product', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })->with('product')
            ->latest('created_at')
            ->paginate(5); // 5 items per page

        // Log hasil metrik
        \Log::info('Dashboard metrics calculated', [
            'total_pendapatan' => $totalPendapatan,
            'pendapatan_bulanan' => $pendapatanBulanan,
            'total_pesanan' => $totalPesanan,
            'produk_terjual' => $produkTerjual,
            'aktivitas_count' => $aktivitas->count()
        ]);

        return view('dashboard', compact('totalPendapatan', 'pendapatanBulanan', 'totalPesanan', 'produkTerjual', 'aktivitas'));
    }
}
