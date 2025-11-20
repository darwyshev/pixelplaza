<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

$userId = 21;

echo "=== DEBUG CHART DATA ===\n\n";

// Get user's products
$productIds = DB::table('penjuals')
    ->where('user_id', $userId)
    ->pluck('id')
    ->toArray();

// Recreate getBuyersPerMonth logic
$months = array_fill(0, 12, 0);

$today = Carbon::now();
echo "Today: " . $today->format('Y-m-d H:i:s') . "\n";
echo "Current month: " . $today->format('F (m)') . "\n\n";

for ($i = 11; $i >= 0; $i--) {
    $date = $today->copy()->subMonths($i);
    
    $buyers = Order::whereIn('product_id', $productIds)
        ->where('payment_status', 'paid')
        ->whereYear('created_at', $date->year)
        ->whereMonth('created_at', $date->month)
        ->count();
    
    $index = 11 - $i;
    $months[$index] = $buyers;
    
    echo "Loop i=$i: date=" . $date->format('M Y') . " index=$index value=$buyers\n";
}

echo "\n=== FINAL ARRAY ===\n";
print_r($months);

echo "\nJSON output for Chart.js:\n";
echo json_encode($months) . "\n";

// Show month names mapping
echo "\n=== MONTH MAPPING ===\n";
$monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
foreach($months as $index => $value) {
    echo "Index $index = " . $monthNames[$index] . ": $value\n";
}
