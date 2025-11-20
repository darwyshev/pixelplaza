<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Order;

echo "=== TESTING WEBHOOK ENDPOINT ===\n\n";

// Get a pending order
$order = Order::where('payment_status', 'pending')->latest()->first();

if (!$order) {
    echo "No pending orders found\n";
    exit;
}

echo "Test Order: " . $order->order_id . "\n";
echo "Order ID for Midtrans: " . $order->order_id . "\n\n";

// Simulate what Midtrans would send
$testData = [
    'transaction_id' => 'txn-' . date('YmdHis') . rand(1000, 9999),
    'order_id' => $order->order_id,
    'merchant_id' => 'G123456MERCHANT',
    'payment_type' => 'credit_card',
    'transaction_time' => date('Y-m-d H:i:s'),
    'transaction_status' => 'settlement',
    'fraud_status' => 'accept',
    'signature_key' => md5('test-sig'),
    'status_code' => '200',
    'masked_card' => '48111111****1111'
];

echo "=== SENDING TEST WEBHOOK POST ===\n";
echo "URL: http://localhost/midtrans/notification\n";
echo "Data: " . json_encode($testData, JSON_PRETTY_PRINT) . "\n\n";

// Test POST
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'http://localhost/midtrans/notification');
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($testData));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

echo "HTTP Response Code: " . $httpCode . "\n";
echo "Response Body: " . $response . "\n";

if ($error) {
    echo "cURL Error: " . $error . "\n";
}

// Check if order was updated
$updatedOrder = Order::find($order->id);
echo "\n=== AFTER WEBHOOK TEST ===\n";
echo "Order Status: " . $updatedOrder->payment_status . "\n";
echo "Midtrans Transaction ID: " . ($updatedOrder->midtrans_transaction_id ?? 'NULL') . "\n";

echo "\n=== CHECK LOGS ===\n";
$logs = shell_exec('powershell -Command "Get-Content C:\\xampp\\htdocs\\jubelin\\storage\\logs\\laravel.log -Tail 50 | Select-String \\"Midtrans notification\\" "');
if ($logs) {
    echo "Recent notification logs:\n" . $logs . "\n";
} else {
    echo "No notification logs found\n";
}

echo "\n=== ROUTE CHECK ===\n";
echo "Checking if route exists...\n";
// Check if route is registered
$routes = shell_exec('cd c:\\xampp\\htdocs\\jubelin && php artisan route:list 2>&1 | findstr "midtrans"');
if ($routes) {
    echo $routes;
} else {
    echo "No midtrans routes found!\n";
}
