<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Order;
use Midtrans\Config;
use Illuminate\Http\Request;

Config::$serverKey = config('midtrans.server_key');
Config::$isProduction = false;

echo "=== BULK FIX: UPDATE ALL PENDING ORDERS THAT ARE PAID IN MIDTRANS ===\n\n";

$pendingOrders = Order::where('payment_status', 'pending')->get();
$fixed = 0;
$notInMidtrans = 0;
$actuallyPending = 0;

foreach ($pendingOrders as $order) {
    try {
        $status = \Midtrans\Transaction::status($order->order_id);
        
        $transactionStatus = is_array($status) ? $status['transaction_status'] : $status->transaction_status;
        $fraudStatus = is_array($status) ? ($status['fraud_status'] ?? null) : ($status->fraud_status ?? null);
        $transactionId = is_array($status) ? $status['transaction_id'] : $status->transaction_id;
        
        // Check if payment is complete
        if ($transactionStatus == 'settlement' || $transactionStatus == 'capture') {
            if ($fraudStatus == 'accept' || is_null($fraudStatus)) {
                // Update order
                $order->update([
                    'payment_status' => Order::STATUS_PAID,
                    'midtrans_transaction_id' => $transactionId,
                    'paid_at' => now()
                ]);
                
                echo "✅ FIXED: " . $order->order_id . " → paid (Midtrans ID: " . substr($transactionId, 0, 20) . "...)\n";
                $fixed++;
            }
        } else {
            echo "⏳ Actual pending: " . $order->order_id . " (status: " . $transactionStatus . ")\n";
            $actuallyPending++;
        }
    } catch (\Exception $e) {
        if (strpos($e->getMessage(), 'not found') !== false) {
            echo "❌ Not in Midtrans: " . $order->order_id . "\n";
            $notInMidtrans++;
        }
    }
}

echo "\n=== SUMMARY ===\n";
echo "Fixed (settlement/capture → paid): $fixed\n";
echo "Actually pending in Midtrans: $actuallyPending\n";
echo "Not in Midtrans: $notInMidtrans\n";

echo "\n=== NEW ORDER STATUS ===\n";
$total = Order::count();
$pending = Order::where('payment_status', 'pending')->count();
$paid = Order::where('payment_status', 'paid')->count();
$failed = Order::where('payment_status', 'failed')->count();
echo "Total Orders: $total\n";
echo "Pending: $pending (before: " . ($pending + $fixed) . ")\n";
echo "Paid: $paid (before: " . ($paid - $fixed) . ")\n";
echo "Failed: $failed\n";
