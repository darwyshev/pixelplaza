<?php
require_once __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Order;

echo "=== TESTING ADMIN RIWAYAT STATISTICS ===\n\n";

$totalTransaksi = Order::count();
$transaksiSelesai = Order::where('payment_status', 'paid')->count();
$transaksiPending = Order::where('payment_status', 'pending')->count();
$transaksiFailed = Order::where('payment_status', 'failed')->count();

echo "Total Transaksi: " . $totalTransaksi . "\n";
echo "Transaksi Selesai (Paid): " . $transaksiSelesai . "\n";
echo "Transaksi Pending: " . $transaksiPending . "\n";
echo "Transaksi Gagal (Failed): " . $transaksiFailed . "\n\n";

echo "Verification: " . ($totalTransaksi == ($transaksiSelesai + $transaksiPending + $transaksiFailed) ? "✅ CORRECT" : "❌ MISMATCH") . "\n";
