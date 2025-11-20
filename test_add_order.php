<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Order;
use Illuminate\Support\Facades\DB;

$userId = 21;

// Get product untuk user 21
$product = DB::table('penjuals')
    ->where('user_id', $userId)
    ->first();

if (!$product) {
    echo "❌ Product not found for user 21\n";
    exit(1);
}

// Create new order untuk test (same customer)
$newOrder = Order::create([
    'order_id' => 'ORD-TEST-' . strtoupper(substr(md5(time()), 0, 6)),
    'product_id' => $product->id,
    'customer_name' => 'Test Buyer',
    'customer_email' => 'halim.habibi0902@gmail.com', // Same customer
    'customer_phone' => '082132262751',
    'customer_address' => 'Test Address',
    'quantity' => 1,
    'subtotal' => $product->harga,
    'convenience_fee' => 0,
    'total_amount' => $product->harga,
    'payment_status' => 'paid', // Langsung PAID untuk test
    'payment_method' => 'test_direct',
    'created_at' => now(),
    'updated_at' => now()
]);

echo "✅ New order created: " . $newOrder->order_id . "\n\n";

// Count total transactions now
$total = Order::whereIn('product_id', DB::table('penjuals')->where('user_id', $userId)->pluck('id'))
    ->where('payment_status', 'paid')
    ->count();

echo "Total PAID transactions sekarang: $total\n";
