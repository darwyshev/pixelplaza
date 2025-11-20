<?php
/**
 * TEST PAYMENT SUCCESS CALLBACK
 * 
 * Simulates user returning from Midtrans after successful payment
 */

require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Order;
use Illuminate\Http\Request;

echo "=== TESTING PAYMENT SUCCESS CALLBACK ===\n\n";

// Get a pending order
$order = Order::where('payment_status', 'pending')->latest()->first();

if (!$order) {
    echo "❌ No pending orders found\n";
    exit;
}

echo "📦 Test Order: " . $order->order_id . "\n";
echo "   Status Before: " . $order->payment_status . "\n";
echo "   Midtrans ID Before: " . ($order->midtrans_transaction_id ?? 'NULL') . "\n\n";

// Simulate user returning from Midtrans
$request = new Request(['order_id' => $order->order_id]);

try {
    $controller = new \App\Http\Controllers\CheckoutController();
    $response = $controller->paymentSuccess($request);
    
    echo "✅ Callback executed\n\n";
} catch (\Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    exit;
}

// Check if order was updated
$updated = Order::find($order->id);
echo "📊 AFTER PAYMENT SUCCESS CALLBACK:\n";
echo "   Status After: " . $updated->payment_status . "\n";
echo "   Midtrans ID After: " . ($updated->midtrans_transaction_id ?? 'NULL') . "\n";
echo "   Updated At: " . $updated->updated_at . "\n\n";

if ($updated->payment_status === 'paid') {
    echo "✅ SUCCESS! Order status changed from pending → paid\n";
    echo "   This happens because payment success callback now checks Midtrans API!\n";
} else {
    echo "⚠️  Order status: " . $updated->payment_status . "\n";
}
