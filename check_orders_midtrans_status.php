<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Order;
use Midtrans\Config;

Config::$serverKey = config('midtrans.server_key');
Config::$isProduction = false;

echo "=== CHECKING WHICH ORDERS EXIST IN MIDTRANS ===\n\n";

$pendingOrders = Order::where('payment_status', 'pending')->limit(5)->get();

foreach ($pendingOrders as $order) {
    echo "Checking: " . $order->order_id . " ... ";
    
    try {
        $status = \Midtrans\Transaction::status($order->order_id);
        $transStatus = is_array($status) ? $status['transaction_status'] : $status->transaction_status;
        echo "✅ EXISTS in Midtrans - Status: " . $transStatus . "\n";
    } catch (\Exception $e) {
        if (strpos($e->getMessage(), 'not found') !== false) {
            echo "❌ NOT in Midtrans (order not created through Snap)\n";
        } else {
            echo "⚠️  Error: " . $e->getMessage() . "\n";
        }
    }
}

echo "\n=== PAID ORDERS ===\n";
$paidOrders = Order::where('payment_status', 'paid')->limit(3)->get();

foreach ($paidOrders as $order) {
    echo $order->order_id . " - Midtrans ID: " . ($order->midtrans_transaction_id ?? 'NULL') . "\n";
}
