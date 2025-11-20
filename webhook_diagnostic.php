<?php
/**
 * WEBHOOK DIAGNOSTIC TOOL
 * 
 * This script helps diagnose webhook issues and can manually trigger webhooks for testing.
 * Run this from CLI to test webhook functionality.
 * 
 * Usage:
 *   php webhook_diagnostic.php status          - Show webhook configuration status
 *   php webhook_diagnostic.php test [order_id] - Test webhook with an order
 *   php webhook_diagnostic.php manual [payment_status] - Manually trigger webhook
 */

require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Order;
use Illuminate\Http\Request;

$action = $argv[1] ?? 'status';

function showStatus() {
    echo "\n╔════════════════════════════════════════════════════════════╗\n";
    echo "║           WEBHOOK DIAGNOSTIC STATUS                        ║\n";
    echo "╚════════════════════════════════════════════════════════════╝\n\n";
    
    echo "🔧 CONFIGURATION:\n";
    echo "   APP_URL: " . env('APP_URL', 'NOT SET') . "\n";
    echo "   Webhook Route: " . route('midtrans.notification') . "\n";
    echo "   Environment: " . env('APP_ENV') . "\n";
    echo "   Debug Mode: " . (env('APP_DEBUG') ? 'ON' : 'OFF') . "\n\n";
    
    echo "💳 MIDTRANS:\n";
    echo "   Production Mode: " . (config('midtrans.is_production') ? 'YES' : 'NO (Sandbox)') . "\n";
    echo "   Server Key: " . substr(config('midtrans.server_key'), 0, 15) . "...\n";
    echo "   Client Key: " . substr(config('midtrans.client_key'), 0, 15) . "...\n\n";
    
    echo "📊 DATABASE STATUS:\n";
    $total = Order::count();
    $pending = Order::where('payment_status', 'pending')->count();
    $paid = Order::where('payment_status', 'paid')->count();
    $failed = Order::where('payment_status', 'failed')->count();
    echo "   Total Orders: $total\n";
    echo "   Pending: $pending\n";
    echo "   Paid: $paid\n";
    echo "   Failed: $failed\n\n";
    
    echo "🌐 LOCALHOST ISSUE:\n";
    if (strpos(route('midtrans.notification'), 'localhost') !== false) {
        echo "   ⚠️  Webhook URL uses localhost - NOT reachable from Midtrans servers!\n";
        echo "   ✅ SOLUTION: Use ngrok to tunnel localhost to a public URL\n";
        echo "   📖 Read: WEBHOOK_FIX_GUIDE.md\n";
    } else {
        echo "   ✅ Webhook URL is public\n";
    }
    echo "\n";
}

function testWebhook($orderId = null) {
    echo "\n╔════════════════════════════════════════════════════════════╗\n";
    echo "║           WEBHOOK TEST                                     ║\n";
    echo "╚════════════════════════════════════════════════════════════╝\n\n";
    
    $order = null;
    if ($orderId) {
        $order = Order::where('order_id', $orderId)->first();
    } else {
        $order = Order::where('payment_status', 'pending')->latest()->first();
    }
    
    if (!$order) {
        echo "❌ No pending order found\n";
        if ($orderId) {
            echo "   Searched for: $orderId\n";
        }
        return;
    }
    
    echo "📦 Test Order: " . $order->order_id . "\n";
    echo "   Status: " . $order->payment_status . "\n";
    echo "   Amount: Rp " . number_format($order->total_amount, 0, ',', '.') . "\n";
    echo "   Customer: " . $order->customer_name . "\n\n";
    
    echo "🔄 Simulating Midtrans settlement notification...\n\n";
    
    $request = new Request([
        'transaction_id' => 'sim-' . date('YmdHis'),
        'order_id' => $order->order_id,
        'payment_type' => 'credit_card',
        'transaction_status' => 'settlement',
        'fraud_status' => 'accept',
        'status_code' => '200'
    ]);
    
    try {
        $controller = new \App\Http\Controllers\CheckoutController();
        $response = $controller->handleNotification($request);
        
        echo "✅ Webhook processed successfully\n";
        echo "   Response: " . $response->getStatusCode() . "\n\n";
    } catch (\Exception $e) {
        echo "❌ Error: " . $e->getMessage() . "\n\n";
        return;
    }
    
    $updated = Order::find($order->id);
    echo "📊 AFTER PROCESSING:\n";
    echo "   Status: " . $updated->payment_status . "\n";
    echo "   Midtrans ID: " . ($updated->midtrans_transaction_id ?? 'NULL') . "\n";
    echo "   Updated At: " . $updated->updated_at . "\n\n";
    
    if ($updated->payment_status === 'paid') {
        echo "✅ SUCCESS! Order status changed from pending → paid\n";
    } else {
        echo "❌ Order status did not update as expected\n";
    }
    echo "\n";
}

function manualWebhook($status = 'settlement') {
    echo "\n╔════════════════════════════════════════════════════════════╗\n";
    echo "║           MANUAL WEBHOOK TRIGGER                           ║\n";
    echo "╚════════════════════════════════════════════════════════════╝\n\n";
    
    $order = Order::where('payment_status', 'pending')->latest()->first();
    if (!$order) {
        echo "❌ No pending order found\n";
        return;
    }
    
    echo "📦 Order: " . $order->order_id . "\n";
    echo "🔄 Triggering webhook with status: $status\n\n";
    
    $request = new Request([
        'transaction_id' => 'manual-' . time(),
        'order_id' => $order->order_id,
        'payment_type' => 'credit_card',
        'transaction_status' => $status,
        'fraud_status' => 'accept',
        'status_code' => '200'
    ]);
    
    try {
        $controller = new \App\Http\Controllers\CheckoutController();
        $response = $controller->handleNotification($request);
        echo "✅ Webhook triggered\n\n";
        
        $updated = Order::find($order->id);
        echo "Result:\n";
        echo "   Old Status: " . ($order->payment_status) . " → New Status: " . $updated->payment_status . "\n";
    } catch (\Exception $e) {
        echo "❌ Error: " . $e->getMessage() . "\n";
    }
    echo "\n";
}

// Main logic
if ($action === 'status') {
    showStatus();
} elseif ($action === 'test') {
    testWebhook($argv[2] ?? null);
} elseif ($action === 'manual') {
    manualWebhook($argv[2] ?? 'settlement');
} else {
    echo "Unknown action: $action\nValid actions: status, test [order_id], manual [status]\n";
}
