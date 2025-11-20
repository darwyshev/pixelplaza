<?php
require_once __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Order;

echo "=== TESTING ADMIN RIWAYAT AKTIVITAS ===\n\n";

// Get all orders count
$totalOrders = Order::count();
$paidOrders = Order::where('payment_status', 'paid')->count();
$pendingOrders = Order::where('payment_status', 'pending')->count();
$failedOrders = Order::where('payment_status', 'failed')->count();

echo "Total Orders dari semua penjual: " . $totalOrders . "\n";
echo "Orders Selesai (Paid): " . $paidOrders . "\n";
echo "Orders Pending: " . $pendingOrders . "\n";
echo "Orders Failed: " . $failedOrders . "\n";

echo "\nSample orders dengan seller info:\n";
$sample = Order::with(['product', 'product.user'])->limit(3)->get();
foreach ($sample as $order) {
    $sellerName = $order->product && $order->product->user ? $order->product->user->name : 'N/A';
    echo "- Order " . $order->order_id . " | Seller: " . $sellerName . " | Status: " . $order->payment_status . " | Amount: Rp" . number_format((float)$order->total_amount, 0, ',', '.') . "\n";
}

echo "\n✅ Admin riwayat aktivitas siap menampilkan data semua penjual!\n";
