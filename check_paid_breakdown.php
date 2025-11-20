<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== PAID ORDERS BREAKDOWN ===\n\n";

$paidOrders = DB::table('orders')
    ->join('penjuals', 'orders.product_id', '=', 'penjuals.id')
    ->where('orders.payment_status', 'paid')
    ->select('orders.id', 'orders.order_id', 'orders.product_id', 'orders.customer_email', 'penjuals.user_id', 'penjuals.judul_produk')
    ->get();

echo "Total PAID orders: " . $paidOrders->count() . "\n\n";

// Group by user_id
$grouped = $paidOrders->groupBy('user_id');

foreach($grouped as $userId => $orders) {
    echo "User ID $userId:\n";
    foreach($orders as $order) {
        echo "  - " . $order->order_id . " | Product: " . $order->judul_produk . " (ID: " . $order->product_id . ") | Customer: " . $order->customer_email . "\n";
    }
    echo "  Total: " . $orders->count() . "\n\n";
}

// Show which products were bought for user 21
echo "=== USER 21 PRODUCTS ===\n";
$user21Products = DB::table('penjuals')
    ->where('user_id', 21)
    ->pluck('id')
    ->toArray();

$user21Orders = DB::table('orders')
    ->whereIn('product_id', $user21Products)
    ->select('id', 'order_id', 'product_id', 'customer_email', 'payment_status')
    ->get();

echo "User 21 has " . $user21Orders->count() . " orders (any status)\n";
foreach($user21Orders as $o) {
    echo "  - " . $o->order_id . " | Status: " . $o->payment_status . "\n";
}
