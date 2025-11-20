<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Order;
use Illuminate\Http\Request;

echo "=== DIRECT WEBHOOK CONTROLLER TEST ===\n\n";

$order = Order::where('payment_status', 'pending')->latest()->first();

if (!$order) {
    echo "No pending orders\n";
    exit;
}

echo "Test Order: " . $order->order_id . "\n";
echo "Current Status: " . $order->payment_status . "\n";
echo "Current Midtrans ID: " . ($order->midtrans_transaction_id ?? 'NULL') . "\n\n";

// Create fake request
$request = new Request([
    'transaction_id' => 'txn-test-' . time(),
    'order_id' => $order->order_id,
    'payment_type' => 'credit_card',
    'transaction_status' => 'settlement',
    'fraud_status' => 'accept',
    'status_code' => '200'
]);

// Call controller method
try {
    $controller = new \App\Http\Controllers\CheckoutController();
    $response = $controller->handleNotification($request);
    
    echo "✅ Controller called successfully\n";
    echo "Response Status: " . $response->getStatusCode() . "\n";
    echo "Response Content: " . $response->getContent() . "\n\n";
} catch (\Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . ":" . $e->getLine() . "\n";
}

// Check if order was updated
$updated = Order::find($order->id);
echo "\n=== AFTER WEBHOOK PROCESSING ===\n";
echo "Order Status: " . $updated->payment_status . "\n";
echo "Midtrans Transaction ID: " . ($updated->midtrans_transaction_id ?? 'NULL') . "\n";
echo "Updated At: " . $updated->updated_at . "\n";

if ($updated->payment_status === 'paid' && $updated->midtrans_transaction_id) {
    echo "\n✅ SUCCESS! Order updated from pending to paid\n";
} else {
    echo "\n❌ Order status did not change as expected\n";
}
