<?php
require_once __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

echo "=== CALCULATING & UPDATING SELLER SALDO ===\n\n";

$sellers = User::all();
$totalUpdated = 0;

foreach ($sellers as $seller) {
    // Calculate total revenue from paid orders
    $revenue = Order::whereIn('product_id', $seller->produk()->pluck('id'))
        ->where('payment_status', 'paid')
        ->sum('total_amount');
    
    // Update seller's saldo
    $seller->update(['saldo' => $revenue]);
    
    $totalUpdated++;
    echo "✓ {$seller->name}: Rp" . number_format($revenue, 0, ',', '.') . "\n";
}

echo "\n✅ Updated {$totalUpdated} sellers!\n";

// Verify
echo "\n=== VERIFICATION ===\n";
$seller21 = User::find(21);
echo "User 21 (Ridho) - Saldo: Rp" . number_format($seller21->saldo, 0, ',', '.') . "\n";
