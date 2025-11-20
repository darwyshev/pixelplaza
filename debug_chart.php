<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

$userId = 21;

echo "=== DEBUG BUYERS PER MONTH ===\n\n";

// Get user's products
$productIds = DB::table('penjuals')
    ->where('user_id', $userId)
    ->pluck('id')
    ->toArray();

// Mimic the getBuyersPerMonth logic (NEW FIXED VERSION)
$months = array_fill(0, 12, 0);
$today = Carbon::now();

for ($i = 11; $i >= 0; $i--) {
    $date = $today->copy()->subMonths($i);
    
    $buyers = Order::whereIn('product_id', $productIds)
        ->where('payment_status', 'paid')
        ->whereYear('created_at', $date->year)
        ->whereMonth('created_at', $date->month)
        ->count();
    
    $monthName = $date->format('M Y');
    echo "$monthName: $buyers transaksi\n";
    
    // NEW: Index 0 = 12 bulan lalu, 11 = bulan sekarang
    $index = 11 - $i;
    $months[$index] = $buyers;
}

// Show array
echo "\nArray struktur:\n";
print_r($months);

// Calculate growth
echo "\n=== GROWTH CALCULATION ===\n";
function calculateGrowth($monthlyData) {
    if (count($monthlyData) < 2) return 0;
    
    $lastMonth = $monthlyData[count($monthlyData) - 1] ?? 0;
    $previousMonth = $monthlyData[count($monthlyData) - 2] ?? 0;
    
    echo "Last month: $lastMonth\n";
    echo "Previous month: $previousMonth\n";
    
    if ($previousMonth == 0) {
        $result = $lastMonth > 0 ? 100 : 0;
        echo "Previous = 0, returning $result\n";
        return $result;
    }
    
    $growth = round((($lastMonth - $previousMonth) / $previousMonth) * 100, 1);
    echo "Growth: $growth%\n";
    return $growth;
}

$growth = calculateGrowth($months);
echo "\nFinal Growth: $growth%\n";
