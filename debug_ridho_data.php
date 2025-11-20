<?php
require_once __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use App\Models\Order;

echo "=== CHECKING USER 21 (RIDHO) DATA ===\n\n";

$user = User::find(21);
echo "User: " . $user->name . " (ID: " . $user->id . ")\n\n";

// Check products
$products = $user->produk()->get();
echo "Products: " . $products->count() . "\n";
foreach ($products as $prod) {
    echo "  - ID: " . $prod->id . " | " . $prod->judul_produk . "\n";
}

echo "\n";

// Check orders for those products
if ($products->count() > 0) {
    $productIds = $products->pluck('id')->toArray();
    $orders = Order::whereIn('product_id', $productIds)->get();
    
    echo "Total Orders: " . $orders->count() . "\n";
    
    $paidOrders = $orders->where('payment_status', 'paid');
    echo "Paid Orders: " . $paidOrders->count() . "\n";
    
    $totalRevenue = $orders->where('payment_status', 'paid')->sum('total_amount');
    echo "Total Revenue (from paid orders): Rp" . number_format($totalRevenue, 0, ',', '.') . "\n";
    
    echo "\nOrders:\n";
    foreach ($orders as $order) {
        echo "  - " . $order->id . " | " . $order->total_amount . " | " . $order->payment_status . "\n";
    }
} else {
    echo "No products found!\n";
}
