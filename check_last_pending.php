<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Order;
use Midtrans\Config;

Config::$serverKey = config('midtrans.server_key');
Config::$isProduction = false;

$o = Order::where('payment_status', 'pending')->first();
if ($o) {
    echo "Order: " . $o->order_id . "\n";
    try {
        $s = \Midtrans\Transaction::status($o->order_id);
        $status = is_array($s) ? $s['transaction_status'] : $s->transaction_status;
        echo "Status in Midtrans: " . $status . "\n";
    } catch (\Exception $e) {
        echo "Error: " . $e->getMessage() . "\n";
    }
}
