<?php
/**
 * Test script untuk simulate Midtrans webhook notification
 * Jalankan script ini untuk test webhook handler
 */

require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Order;
use Midtrans\Config;
use Midtrans\Notification;

// Konfigurasi Midtrans dari env
Config::$serverKey = env('MIDTRANS_SERVER_KEY');
Config::$clientKey = env('MIDTRANS_CLIENT_KEY');
Config::$isProduction = false; // Sandbox mode

// Ambil order PENDING untuk test
$testOrder = Order::where('payment_status', 'pending')->first();

if (!$testOrder) {
    echo "❌ Tidak ada order PENDING untuk test\n";
    exit(1);
}

echo "Testing webhook untuk order: " . $testOrder->order_id . "\n";
echo "Current status: " . $testOrder->payment_status . "\n\n";

// Simulasi notification payload dari Midtrans
// Ini adalah format standard Midtrans settlement notification
$notificationData = [
    'transaction_time' => date('Y-m-d H:i:s'),
    'transaction_status' => 'settlement', // Ini akan trigger PAID status
    'transaction_id' => $testOrder->midtrans_transaction_id ?? 'SANDBOX_' . $testOrder->id,
    'status_code' => '200',
    'gross_amount' => $testOrder->total_amount,
    'order_id' => $testOrder->order_id,
    'payment_type' => 'credit_card',
    'signature_key' => 'signature',
    'fraud_status' => 'accept',
];

echo "Notification Payload:\n";
echo json_encode($notificationData, JSON_PRETTY_PRINT) . "\n\n";

// Panggil webhook handler secara direct
$controller = app('App\Http\Controllers\CheckoutController');

try {
    // Simulasi form request
    $request = new \Illuminate\Http\Request();
    $request->merge($notificationData);
    
    $response = $controller->handleNotification($request);
    
    echo "✅ Webhook handler executed\n";
    echo "Response: " . $response . "\n\n";
} catch (\Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString();
    exit(1);
}

// Check hasil update
$testOrder->refresh();
echo "After webhook:\n";
echo "Order status: " . $testOrder->payment_status . "\n";

if ($testOrder->payment_status === 'paid') {
    echo "✅ Order berhasil diupdate ke PAID!\n";
} else {
    echo "❌ Order tidak terupdate\n";
}
