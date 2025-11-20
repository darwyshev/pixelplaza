<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Order;
use Midtrans\Config;
use Illuminate\Http\Request;

Config::$serverKey = config('midtrans.server_key');
Config::$isProduction = false;

echo "=== TEST: PAYMENT SUCCESS CALLBACK WITH REAL MIDTRANS STATUS ===\n\n";

// Find a pending order that EXISTS in Midtrans with settlement status
$testOrder = null;
$pendingOrders = Order::where('payment_status', 'pending')->limit(10)->get();

foreach ($pendingOrders as $order) {
    try {
        $status = \Midtrans\Transaction::status($order->order_id);
        $transStatus = is_array($status) ? $status['transaction_status'] : $status->transaction_status;
        if ($transStatus == 'settlement') {
            $testOrder = $order;
            $midtransStatus = $status;
            break;
        }
    } catch (\Exception $e) {
        // Skip
    }
}

if (!$testOrder) {
    echo "❌ No pending order with settlement status found in Midtrans\n";
    exit;
}

echo "✅ Found test order!\n\n";
echo "📦 Order: " . $testOrder->order_id . "\n";
echo "   Database Status: " . $testOrder->payment_status . "\n";
echo "   Midtrans Status: settlement (✅ PAID)\n";
echo "   Database Midtrans ID: " . ($testOrder->midtrans_transaction_id ?? 'NULL') . "\n";
echo "   Midtrans Transaction ID: " . (is_array($midtransStatus) ? $midtransStatus['transaction_id'] : $midtransStatus->transaction_id) . "\n\n";

// Simulate payment success callback
echo "🔄 Calling payment success callback...\n\n";

$request = new Request(['order_id' => $testOrder->order_id]);

try {
    $controller = new \App\Http\Controllers\CheckoutController();
    $response = $controller->paymentSuccess($request);
    echo "✅ Callback executed\n\n";
} catch (\Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    exit;
}

// Check results
$updated = Order::find($testOrder->id);
echo "📊 AFTER CALLBACK:\n";
echo "   Database Status: " . $updated->payment_status . "\n";
echo "   Database Midtrans ID: " . ($updated->midtrans_transaction_id ?? 'NULL') . "\n";
echo "   Updated At: " . $updated->updated_at . "\n\n";

if ($updated->payment_status === 'paid') {
    echo "✅✅✅ SUCCESS! \n";
    echo "   Order automatically updated from pending → paid\n";
    echo "   This is because callback now checks Midtrans API status!\n";
} else {
    echo "❌ Order status did not update\n";
}
