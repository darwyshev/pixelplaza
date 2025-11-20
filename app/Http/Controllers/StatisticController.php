<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Penjual;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class StatisticController extends Controller
{
    /**
     * Tampilkan halaman statistik untuk penjual yang login
     */
    public function index()
    {
        $user = auth()->user();

        if (!$user) {
            return redirect()->route('login');
        }

        // ===== TOTAL VIEWS =====
        $totalViews = (int) (Penjual::where('user_id', $user->id)->sum('views') ?? 0);

        // ===== TOTAL PEMBELI (TRANSAKSI BERHASIL) =====
        // Hitung jumlah transaksi PAID (bukan unique customers)
        // Setiap pembeli yang berhasil membayar akan menambah total
        $totalBuyers = DB::table('orders')
            ->join('penjuals', 'orders.product_id', '=', 'penjuals.id')
            ->where('penjuals.user_id', $user->id)
            ->where('orders.payment_status', Order::STATUS_PAID)
            ->count();

        // ===== VIEWS PER MONTH (12 bulan terakhir) =====
        $viewsPerMonth = $this->getViewsPerMonth($user->id);

        // ===== BUYERS PER MONTH (12 bulan terakhir) =====
        $buyersPerMonth = $this->getBuyersPerMonth($user->id);

        // ===== RATA-RATA MONTHLY VIEWS & BUYERS =====
        $avgMonthlyViews = array_sum($viewsPerMonth) > 0 ? round(array_sum($viewsPerMonth) / 12) : 0;
        $avgMonthlyBuyers = array_sum($buyersPerMonth) > 0 ? round(array_sum($buyersPerMonth) / 12) : 0;

        // ===== TOP PRODUCT BY VIEWS =====
        $topProductByViews = Penjual::where('user_id', $user->id)
            ->orderByDesc('views')
            ->first();

        // ===== TOP PRODUCT BY SALES =====
        $topProductBySales = Penjual::where('user_id', $user->id)
            ->withCount(['orders' => function ($q) {
                $q->where('payment_status', Order::STATUS_PAID);
            }])
            ->orderByDesc('orders_count')
            ->first();

        // ===== HIGHEST MONTH BY VIEWS =====
        $highestMonthViews = array_key_exists(array_search(max($viewsPerMonth), $viewsPerMonth), $viewsPerMonth) 
            ? $this->getMonthName(array_search(max($viewsPerMonth), $viewsPerMonth)) 
            : 'N/A';
        $highestViewsValue = max($viewsPerMonth) ?? 0;

        // ===== HIGHEST MONTH BY BUYERS =====
        $highestMonthBuyers = array_key_exists(array_search(max($buyersPerMonth), $buyersPerMonth), $buyersPerMonth)
            ? $this->getMonthName(array_search(max($buyersPerMonth), $buyersPerMonth))
            : 'N/A';
        $highestBuyersValue = max($buyersPerMonth) ?? 0;

        // ===== PERFORMANCE METRICS =====
        $conversionRate = $totalViews > 0 ? round(($totalBuyers / $totalViews) * 100, 2) : 0;
        $totalRevenue = $this->getTotalRevenue($user->id);
        $avgOrderValue = $totalBuyers > 0 ? round($totalRevenue / $totalBuyers, 0) : 0;
        $ctr = $totalViews > 0 ? round(($totalBuyers / $totalViews) * 100, 2) : 0; // Click-through rate

        // ===== GROWTH METRICS =====
        $viewsGrowth = $this->calculateGrowthPercentage($viewsPerMonth);
        $buyersGrowth = $this->calculateGrowthPercentage($buyersPerMonth);

        return view('statistic', compact(
            'totalViews',
            'totalBuyers',
            'viewsPerMonth',
            'buyersPerMonth',
            'avgMonthlyViews',
            'avgMonthlyBuyers',
            'topProductByViews',
            'topProductBySales',
            'highestMonthViews',
            'highestViewsValue',
            'highestMonthBuyers',
            'highestBuyersValue',
            'conversionRate',
            'avgOrderValue',
            'ctr',
            'viewsGrowth',
            'buyersGrowth'
        ));
    }

    /**
     * Dapatkan views per bulan (12 bulan terakhir)
     */
    private function getViewsPerMonth($userId)
    {
        // Initialize array dengan 12 bulan, urut dari yang paling lama ke sekarang
        $months = array_fill(0, 12, 0);
        
        // Hitung views total per bulan untuk 12 bulan terakhir
        for ($i = 11; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            
            // Ambil total views dari orders yang dibuat di bulan tersebut
            // Setiap order dipandang sebagai satu \"view\"
            $views = DB::table('orders')
                ->join('penjuals', 'orders.product_id', '=', 'penjuals.id')
                ->where('penjuals.user_id', $userId)
                ->whereYear('orders.created_at', $date->year)
                ->whereMonth('orders.created_at', $date->month)
                ->count();
            
            // Index: 0 untuk 12 bulan lalu, 11 untuk bulan sekarang
            $index = 11 - $i;
            $months[$index] = $views;
        }
        
        return $months;
    }

    /**
     * Dapatkan buyers per bulan (12 bulan terakhir)
     * Buyers = Total unique customers dalam transaksi PAID
     */
    private function getBuyersPerMonth($userId)
    {
        // Initialize array dengan 12 bulan, urut dari yang paling lama ke sekarang
        $months = array_fill(0, 12, 0);
        
        for ($i = 11; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            
            // Hitung jumlah unique customers yang berhasil membayar per bulan
            $buyers = DB::table('orders')
                ->join('penjuals', 'orders.product_id', '=', 'penjuals.id')
                ->where('penjuals.user_id', $userId)
                ->where('orders.payment_status', Order::STATUS_PAID)
                ->whereYear('orders.created_at', $date->year)
                ->whereMonth('orders.created_at', $date->month)
                ->distinct('orders.customer_email')
                ->count('orders.customer_email');
            
            // Index: 0 untuk 12 bulan lalu, 11 untuk bulan sekarang
            $index = 11 - $i;
            $months[$index] = $buyers;
        }
        
        return $months;
    }

    /**
     * Hitung total revenue
     */
    private function getTotalRevenue($userId)
    {
        return DB::table('orders')
            ->join('penjuals', 'orders.product_id', '=', 'penjuals.id')
            ->where('penjuals.user_id', $userId)
            ->where('orders.payment_status', Order::STATUS_PAID)
            ->sum('orders.total_amount') ?? 0;
    }

    /**
     * Hitung growth percentage antara bulan sekarang dan bulan lalu
     */
    private function calculateGrowthPercentage($monthlyData)
    {
        if (count($monthlyData) < 2) return 0;
        
        // Index 11 = current month, Index 10 = previous month
        $currentMonth = $monthlyData[count($monthlyData) - 1] ?? 0;
        $previousMonth = $monthlyData[count($monthlyData) - 2] ?? 0;
        
        // Jika bulan sebelumnya 0 dan bulan ini ada transaksi = 100% growth
        if ($previousMonth == 0) {
            return $currentMonth > 0 ? 100 : 0;
        }
        
        // Hitung persentase growth
        $growth = round((($currentMonth - $previousMonth) / $previousMonth) * 100, 1);
        
        // Jika hasilnya negative dan current month = 0, artinya tidak ada transaksi bulan ini
        // Tampilkan 0% saja (bukan -100%)
        if ($growth < 0 && $currentMonth == 0) {
            return 0;
        }
        
        return $growth;
    }

    /**
     * Dapatkan nama bulan dari index (0-11)
     */
    private function getMonthName($index)
    {
        $months = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];
        return $months[$index] ?? 'N/A';
    }

    /**
     * AJAX endpoint untuk menambah views produk
     */
    public function incrementProductViews($productId)
    {
        $product = Penjual::findOrFail($productId);
        
        // Increment views
        $product->increment('views');

        return response()->json([
            'success' => true,
            'views' => $product->views
        ]);
    }
}
