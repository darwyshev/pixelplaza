<?php
/**
 * Database Query Helper
 * Run this from browser: http://localhost/check_database.php
 */

// Minimal Laravel bootstrap untuk akses database
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

echo "<h1>Database Status Check</h1>";

// Check orders table
$totalOrders = DB::table('orders')->count();
echo "<h2>Total Orders: $totalOrders</h2>";

if ($totalOrders > 0) {
    echo "<h3>Recent Orders:</h3>";
    $orders = DB::table('orders')->latest('id')->take(5)->get();
    
    echo "<table border='1' cellpadding='10'>";
    echo "<tr><th>ID</th><th>Order ID</th><th>Product ID</th><th>Email</th><th>Status</th><th>Amount</th><th>Created</th></tr>";
    foreach ($orders as $order) {
        $status_color = $order->payment_status === 'paid' ? 'green' : ($order->payment_status === 'pending' ? 'orange' : 'red');
        echo "<tr>";
        echo "<td>{$order->id}</td>";
        echo "<td>{$order->order_id}</td>";
        echo "<td>{$order->product_id}</td>";
        echo "<td>{$order->customer_email}</td>";
        echo "<td style='background-color: {$status_color}; color: white;'>{$order->payment_status}</td>";
        echo "<td>Rp " . number_format($order->total_amount, 0) . "</td>";
        echo "<td>{$order->created_at}</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    // Count by status
    echo "<h3>Orders by Status:</h3>";
    $byStatus = DB::table('orders')->groupBy('payment_status')->selectRaw('payment_status, COUNT(*) as count')->get();
    foreach ($byStatus as $row) {
        echo "<p><strong>{$row->payment_status}:</strong> {$row->count}</p>";
    }
    
    // Check PAID orders
    $paidOrders = DB::table('orders')->where('payment_status', 'paid')->count();
    echo "<h3>Paid Orders: $paidOrders</h3>";
    
    // Check unique buyers (PAID)
    $uniqueBuyers = DB::table('orders')
        ->where('payment_status', 'paid')
        ->select('customer_email')
        ->groupBy('customer_email')
        ->count();
    echo "<h3>Unique Buyers (PAID): $uniqueBuyers</h3>";
    
} else {
    echo "<p><strong>⚠️ No orders found in database!</strong></p>";
}

echo "<hr>";
echo "<h2>Penjuals Table Check:</h2>";
$penjuals = DB::table('penjuals')->selectRaw('COUNT(*) as total, SUM(views) as total_views')->first();
echo "<p>Total Products: {$penjuals->total}</p>";
echo "<p>Total Views: {$penjuals->total_views}</p>";

echo "<p><a href='javascript:location.reload()'>Refresh</a></p>";
