<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Order;
use App\Models\Penjual;
use Illuminate\Support\Facades\DB;

$userId = 21;

// Get product IDs
$productIds = Penjual::where('user_id', $userId)->pluck('id')->toArray();

echo "=== USER 21 METRICS ===\n\n";

// 1. Produk Terjual (PAID only)
$paidOrders = Order::whereIn('product_id', $productIds)
    ->where('payment_status', 'paid')
    ->get();

$produkTerjualPaid = $paidOrders->sum('quantity');
echo "Produk Terjual (PAID only): $produkTerjualPaid\n";

// 2. Total Pembeli (PAID transactions)
$totalBuyersPaid = $paidOrders->count();
echo "Total Pembeli (PAID transactions): $totalBuyersPaid\n";

// 3. Total Penjualan (PAID orders)
echo "Total Penjualan (PAID orders): $totalBuyersPaid\n";

// Show detail
echo "\n=== DETAIL ===\n";
foreach($paidOrders as $o) {
    echo $o->order_id . " | Qty: " . $o->quantity . " | Amount: " . number_format($o->total_amount, 0, ',', '.') . "\n";
}

// Also show product count
$productCount = Penjual::where('user_id', $userId)->count();
echo "\n\nTotal Produk: $productCount\n";
