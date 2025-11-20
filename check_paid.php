<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Order;

$orders = Order::where('payment_status', 'paid')->get(['id', 'order_id', 'customer_email', 'payment_status']);

echo "=== PAID ORDERS ===\n";
foreach($orders as $o) {
    echo $o->order_id . " | " . $o->customer_email . "\n";
}
