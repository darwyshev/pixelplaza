<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Order;
use Illuminate\Support\Facades\DB;

// Get user 21 product IDs
$user21ProductIds = DB::table('penjuals')
    ->where('user_id', 21)
    ->pluck('id')
    ->toArray();

echo "User 21 Product IDs: " . implode(', ', $user21ProductIds) . "\n";

// Update all user 21 orders to PAID
$updated = Order::whereIn('product_id', $user21ProductIds)
    ->where('payment_status', 'pending')
    ->update([
        'payment_status' => 'paid',
        'payment_method' => 'test_update'
    ]);

echo "✅ Updated $updated orders for User 21 to PAID\n\n";

// Check result
$paid = Order::whereIn('product_id', $user21ProductIds)
    ->where('payment_status', 'paid')
    ->count();

$pending = Order::whereIn('product_id', $user21ProductIds)
    ->where('payment_status', 'pending')
    ->count();

echo "User 21 Orders Status:\n";
echo "  Paid: $paid\n";
echo "  Pending: $pending\n";

// Count unique buyers for user 21
$buyers = DB::table('orders')
    ->join('penjuals', 'orders.product_id', '=', 'penjuals.id')
    ->where('penjuals.user_id', 21)
    ->where('orders.payment_status', 'paid')
    ->select('orders.customer_email')
    ->groupBy('orders.customer_email')
    ->get()
    ->count();

echo "  Unique buyers (PAID): $buyers\n";
