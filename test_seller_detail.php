<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use App\Models\Order;

echo "=== TESTING DETAIL PENJUAL CONTROLLER DATA (User 21) ===\n\n";

$user = User::find(21);
if (!$user) {
    echo "User not found\n";
    exit;
}

echo "Seller: " . $user->name . "\n";
echo "Email: " . $user->email . "\n";
echo "Status: " . ($user->is_suspended ? "SUSPENDED" : "ACTIVE") . "\n";
echo "Saldo: Rp" . number_format($user->saldo ?? 0, 0, ',', '.') . "\n\n";

// Replicate controller logic
$totalProducts = $user->produk()->count();
$totalOrders = Order::whereIn('product_id', $user->produk()->pluck('id'))->count();
$totalPaidOrders = Order::whereIn('product_id', $user->produk()->pluck('id'))
    ->where('payment_status', 'paid')
    ->count();
$totalRevenue = Order::whereIn('product_id', $user->produk()->pluck('id'))
    ->where('payment_status', 'paid')
    ->sum('total_amount');

echo "=== METRICS ===\n";
echo "Total Products: $totalProducts\n";
echo "Total Orders: $totalOrders\n";
echo "Total Paid Orders: $totalPaidOrders\n";
echo "Total Revenue: Rp" . number_format($totalRevenue, 0, ',', '.') . "\n\n";

// Get recent transactions
$recentTransactions = Order::whereIn('product_id', $user->produk()->pluck('id'))
    ->latest()
    ->take(5)
    ->get();

echo "=== RECENT TRANSACTIONS ===\n";
foreach ($recentTransactions as $t) {
    echo "Order: " . $t->order_id . "\n";
    echo "  Product: " . ($t->product->judul_produk ?? 'N/A') . "\n";
    echo "  Amount: Rp" . number_format($t->total_amount, 0, ',', '.') . "\n";
    echo "  Status: " . $t->payment_status . "\n";
    echo "  Date: " . $t->created_at->format('d M Y H:i') . "\n";
}

echo "\n=== PRODUCTS ===\n";
$products = $user->produk()->with(['orders' => function($q) {
    $q->where('payment_status', 'paid');
}])->get();

foreach ($products as $p) {
    echo "Product: " . $p->judul_produk . "\n";
    echo "  Price: Rp" . number_format($p->harga, 0, ',', '.') . "\n";
    echo "  Terjual: " . $p->orders->count() . "\n";
}

echo "\n✅ All data ready for view!\n";
