<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Order;
use App\Models\User;

echo "=== TEST DATA DASHBOARD ===\n\n";

// Test 1: Total Users
$totalUsers = User::count();
echo "✅ Total Users: $totalUsers\n";

// Test 2: Total Orders (PAID)
$totalOrders = Order::where('payment_status', 'paid')->count();
echo "✅ Total Orders (PAID): $totalOrders\n";

// Test 3: Total Revenue (PAID)
$totalRevenue = Order::where('payment_status', 'paid')->sum('total_amount');
echo "✅ Total Revenue (PAID): Rp " . number_format($totalRevenue, 0) . "\n";

// Test 4: Monthly Revenue
$monthlyRevenue = Order::where('payment_status', 'paid')
                        ->whereYear('created_at', now()->year)
                        ->whereMonth('created_at', now()->month)
                        ->sum('total_amount');
echo "✅ Monthly Revenue: Rp " . number_format($monthlyRevenue, 0) . "\n";

// Test 5: Today Revenue
$todayRevenue = Order::where('payment_status', 'paid')
                      ->whereDate('created_at', today())
                      ->sum('total_amount');
echo "✅ Today Revenue: Rp " . number_format($todayRevenue, 0) . "\n";

// Test 6: Sample Orders
echo "\n=== SAMPLE ORDERS ===\n";
$orders = Order::where('payment_status', 'paid')->take(5)->get();
if ($orders->count() > 0) {
    foreach ($orders as $order) {
        echo "Order ID: {$order->order_id} | Amount: Rp " . number_format($order->total_amount, 0) . " | Date: {$order->created_at}\n";
    }
} else {
    echo "⚠️ No paid orders found\n";
}

echo "\n";
