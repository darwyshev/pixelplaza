<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Order;

// Update 10 more pending orders to PAID untuk better test data
$updated = Order::where('payment_status', 'pending')
    ->take(10)
    ->update([
        'payment_status' => 'paid',
        'payment_method' => 'sandbox_test'
    ]);

echo "✅ Updated $updated orders to PAID\n\n";

// Show summary
$paid = Order::where('payment_status', 'paid')->count();
$pending = Order::where('payment_status', 'pending')->count();
$total = Order::count();

echo "Database Summary:\n";
echo "Total orders: $total\n";
echo "Paid orders: $paid\n";
echo "Pending orders: $pending\n";

// Show unique buyers for paid orders
$buyers = Order::where('payment_status', 'paid')
    ->select('customer_email')
    ->distinct()
    ->count();

echo "Unique buyers (PAID): $buyers\n";
