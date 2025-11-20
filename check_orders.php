<?php
// Simple database status checker
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Order;

$totalOrders = Order::count();
$paidOrders = Order::where('payment_status', 'paid')->count();
$pendingOrders = Order::where('payment_status', 'pending')->count();

echo "Total Orders: $totalOrders\n";
echo "Paid Orders: $paidOrders\n";
echo "Pending Orders: $pendingOrders\n";

if ($totalOrders > 0) {
    echo "\n=== Recent Orders ===\n";
    $recent = Order::latest('id')->take(3)->get();
    foreach ($recent as $order) {
        echo "Order: {$order->order_id} | Email: {$order->customer_email} | Status: {$order->payment_status} | Amount: Rp " . number_format($order->total_amount, 0) . "\n";
    }
}
