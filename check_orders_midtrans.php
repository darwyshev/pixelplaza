<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Order;

echo "=== CHECKING ORDERS WITH MIDTRANS ID ===\n\n";

// Get latest orders
$orders = Order::orderByDesc('created_at')->limit(10)->get();

foreach($orders as $o) {
    echo "Order: " . $o->order_id . " | Status: " . $o->payment_status . " | Midtrans ID: " . ($o->midtrans_transaction_id ?? 'NULL') . "\n";
}

echo "\n=== PENDING ORDERS WITH MIDTRANS ID ===\n";
$pendingWithMidtrans = Order::where('payment_status', 'pending')
    ->whereNotNull('midtrans_transaction_id')
    ->latest()
    ->first();

if ($pendingWithMidtrans) {
    echo "Found: " . $pendingWithMidtrans->order_id . " | Midtrans ID: " . $pendingWithMidtrans->midtrans_transaction_id . "\n";
} else {
    echo "No pending orders with Midtrans ID\n";
}
