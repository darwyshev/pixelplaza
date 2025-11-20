<?php
require_once __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Order;

echo "=== CHECKING FAILED ORDERS ===\n\n";

$failedOrders = Order::where('payment_status', 'failed')->get();

echo "Total Failed Orders: " . $failedOrders->count() . "\n\n";

if ($failedOrders->count() > 0) {
    foreach ($failedOrders as $order) {
        echo "- Order ID: " . $order->id . "\n";
        echo "  Order Code: " . $order->order_id . "\n";
        echo "  Status: " . $order->payment_status . "\n";
        echo "  Amount: Rp" . number_format((float)$order->total_amount, 0, ',', '.') . "\n";
        echo "  Created: " . $order->created_at . "\n\n";
    }
} else {
    echo "No failed orders found.\n\n";
    
    echo "=== ALL PAYMENT STATUS VALUES ===\n";
    $statuses = Order::select('payment_status')->distinct()->get();
    foreach ($statuses as $status) {
        $count = Order::where('payment_status', $status->payment_status)->count();
        echo "- " . $status->payment_status . ": " . $count . " orders\n";
    }
}
