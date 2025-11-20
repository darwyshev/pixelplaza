<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Order;
use Illuminate\Support\Facades\DB;
use App\Models\User;

// Get the logged-in user ID (same as statistic page)
$userId = 21; // Adjust this to match your user ID

echo "=== DEBUGGING BUYER COUNT ===\n";
echo "User ID: $userId\n\n";

// Test 1: Count PAID orders
$paidOrders = Order::where('payment_status', 'paid')->count();
echo "Total PAID orders in database: $paidOrders\n";

// Test 2: Get user's products
$userProducts = DB::table('penjuals')
    ->where('user_id', $userId)
    ->pluck('id')
    ->toArray();
echo "User's product IDs: " . implode(', ', $userProducts) . "\n";

// Test 3: Get orders for user's products
$userOrders = DB::table('orders')
    ->whereIn('product_id', $userProducts)
    ->where('payment_status', 'paid')
    ->get();
echo "Paid orders for user's products: " . $userOrders->count() . "\n";

// Test 4: Debug the exact query from StatisticController
echo "\n=== EXACT QUERY DEBUG ===\n";
$query = DB::table('orders')
    ->join('penjuals', 'orders.product_id', '=', 'penjuals.id')
    ->where('penjuals.user_id', $userId)
    ->where('orders.payment_status', 'paid')
    ->select('orders.customer_email')
    ->groupBy('orders.customer_email');

echo "Query: " . $query->toSql() . "\n";
echo "Bindings: " . json_encode($query->getBindings()) . "\n\n";

$results = $query->get();
echo "Query results count: " . $results->count() . "\n";

if ($results->count() > 0) {
    echo "Results:\n";
    foreach($results as $row) {
        echo "  - " . $row->customer_email . "\n";
    }
}

// Test 5: Show all users and their product counts
echo "\n=== ALL USERS ===\n";
$allUsers = DB::table('penjuals')
    ->select('user_id')
    ->distinct()
    ->get();
foreach($allUsers as $u) {
    $count = DB::table('penjuals')->where('user_id', $u->user_id)->count();
    echo "User $u->user_id: $count products\n";
}
