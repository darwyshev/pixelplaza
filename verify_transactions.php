<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Order;
use Illuminate\Support\Facades\DB;

$userId = 21;

echo "=== TOTAL PEMBELI (TRANSAKSI) ===\n\n";

// Get user's product IDs
$productIds = DB::table('penjuals')
    ->where('user_id', $userId)
    ->pluck('id')
    ->toArray();

// Count total PAID transactions (not unique customers)
$totalTransactions = Order::whereIn('product_id', $productIds)
    ->where('payment_status', 'paid')
    ->count();

echo "Total PAID transactions: $totalTransactions\n";

// Show breakdown by customer
$byCustomer = Order::whereIn('product_id', $productIds)
    ->where('payment_status', 'paid')
    ->select('customer_email')
    ->get()
    ->groupBy('customer_email');

echo "\nBreakdown by customer:\n";
foreach($byCustomer as $email => $orders) {
    echo "  $email: " . count($orders) . " transaksi\n";
}

// Count PAID per month
echo "\n=== TRANSAKSI PER BULAN ===\n";
$byMonth = Order::whereIn('product_id', $productIds)
    ->where('payment_status', 'paid')
    ->selectRaw('MONTH(created_at) as month, YEAR(created_at) as year, COUNT(*) as count')
    ->groupBy('year', 'month')
    ->orderBy('year')
    ->orderBy('month')
    ->get();

foreach($byMonth as $row) {
    $monthName = [
        'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ][$row->month - 1];
    echo "$monthName $row->year: " . $row->count . " transaksi\n";
}
