<?php
/**
 * Script untuk test webhook Midtrans secara manual
 * Jalankan: php test_webhook_manual.php
 */

require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Order;
use Midtrans\Config;

// Setup Midtrans
Config::$serverKey = env('MIDTRANS_SERVER_KEY');
Config::$clientKey = env('MIDTRANS_CLIENT_KEY');
Config::$isProduction = false;

echo "=== MANUAL WEBHOOK TEST ===\n\n";

// Get pending order untuk test
$pendingOrder = Order::where('payment_status', 'pending')->first();

if (!$pendingOrder) {
    echo "❌ Tidak ada order PENDING\n";
    exit(1);
}

echo "Test Order: " . $pendingOrder->order_id . "\n";
echo "Current Status: " . $pendingOrder->payment_status . "\n";
echo "Midtrans Transaction ID: " . ($pendingOrder->midtrans_transaction_id ?? 'NULL') . "\n\n";

// Try to get transaction status from Midtrans
if ($pendingOrder->midtrans_transaction_id) {
    try {
        $status = \Midtrans\Transaction::status($pendingOrder->midtrans_transaction_id);
        
        echo "=== MIDTRANS TRANSACTION STATUS ===\n";
        echo "Status: " . $status['transaction_status'] . "\n";
        echo "Payment Type: " . $status['payment_type'] . "\n";
        echo "Fraud Status: " . ($status['fraud_status'] ?? 'N/A') . "\n\n";
        
        // Simulate notification with actual status from Midtrans
        $notificationData = [
            'transaction_time' => date('Y-m-d H:i:s'),
            'transaction_status' => $status['transaction_status'],
            'transaction_id' => $status['transaction_id'],
            'status_code' => $status['status_code'],
            'gross_amount' => $status['gross_amount'],
            'order_id' => $status['order_id'],
            'payment_type' => $status['payment_type'],
            'fraud_status' => $status['fraud_status'] ?? 'accept',
            'signature_key' => 'manual_test',
        ];
        
        echo "=== SIMULATED WEBHOOK PAYLOAD ===\n";
        echo json_encode($notificationData, JSON_PRETTY_PRINT) . "\n\n";
        
        // Call webhook handler
        $request = new \Illuminate\Http\Request();
        $request->merge($notificationData);
        
        $controller = app('App\Http\Controllers\CheckoutController');
        $response = $controller->handleNotification($request);
        
        echo "=== WEBHOOK HANDLER RESPONSE ===\n";
        echo $response . "\n\n";
        
        // Check result
        $pendingOrder->refresh();
        echo "=== AFTER WEBHOOK ===\n";
        echo "Order Status: " . $pendingOrder->payment_status . "\n";
        
        if ($pendingOrder->payment_status === 'paid') {
            echo "✅ Status berhasil diupdate ke PAID!\n";
        } else {
            echo "❌ Status masih " . $pendingOrder->payment_status . "\n";
        }
        
    } catch (\Exception $e) {
        echo "❌ Error checking Midtrans: " . $e->getMessage() . "\n";
    }
} else {
    echo "⚠️  Order tidak punya midtrans_transaction_id\n";
    echo "Ini berarti order tidak dibuat melalui Midtrans Snap\n";
}

echo "\n=== WEBHOOK URL CHECK ===\n";
echo "Webhook URL: " . route('midtrans.notification') . "\n";
echo "Full URL: " . url(route('midtrans.notification', [], false)) . "\n";
echo "\nConfigure this URL di Midtrans Dashboard:\n";
echo "Settings > Configuration > Notification URL\n";
