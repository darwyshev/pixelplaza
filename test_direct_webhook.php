<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\Route;
use App\Models\Order;

echo "=== CHECKING MIDTRANS ROUTE ===\n\n";

$routes = Route::getRoutes();
$found = false;

foreach ($routes as $route) {
    if (strpos($route->uri, 'midtrans') !== false) {
        echo "✅ Found Route: " . $route->uri . "\n";
        echo "   Methods: " . implode(', ', $route->methods) . "\n";
        echo "   Name: " . ($route->name ?? 'N/A') . "\n";
        echo "   Middleware: " . implode(', ', $route->middleware()) . "\n";
        $found = true;
    }
}

if (!$found) {
    echo "❌ No midtrans routes found\n";
} else {
    echo "\n✅ Route is registered!\n";
}

echo "\n=== CHECKING APP URL ===\n";
echo "APP_URL: " . env('APP_URL') . "\n";
echo "APP_ENV: " . env('APP_ENV') . "\n";

echo "\n=== DIRECT ROUTE TEST ===\n";

// Try to manually call handleNotification via direct invocation
$order = Order::where('payment_status', 'pending')->latest()->first();

if ($order) {
    echo "Testing with order: " . $order->order_id . "\n";
    
    // Simulate Midtrans notification data
    $fakeRequest = new \Illuminate\Http\Request();
    $fakeRequest->merge([
        'transaction_id' => 'txn-test-' . time(),
        'order_id' => $order->order_id,
        'payment_type' => 'credit_card',
        'transaction_status' => 'settlement',
        'fraud_status' => 'accept',
        'status_code' => '200'
    ]);
    
    // Call controller directly
    $controller = new \App\Http\Controllers\CheckoutController();
    $result = $controller->handleNotification($fakeRequest);
    
    echo "Direct Call Result: " . $result->getStatusCode() . "\n";
    echo "Response: " . $result->getContent() . "\n";
    
    // Check if order was updated
    $updated = Order::find($order->id);
    echo "\nOrder Status After: " . $updated->payment_status . "\n";
    echo "Midtrans Transaction ID: " . ($updated->midtrans_transaction_id ?? 'NULL') . "\n";
}
