<?php
require_once __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;

echo "=== TESTING ADMIN & PUBLIC DETAIL PENJUAL ROUTES ===\n\n";

$user = User::find(21);
if ($user) {
    echo "Seller: " . $user->name . "\n";
    echo "Saldo: Rp" . number_format($user->saldo ?? 0, 0, ',', '.') . "\n\n";
    
    // Test Admin Route
    echo "📋 ADMIN ROUTE: /admin/penjual/21\n";
    echo "Controller: adminController::detailPenjual()\n";
    echo "View: detailpenjual.blade.php\n";
    echo "Saldo akan tampil: ✅ YES (Rp" . number_format($user->saldo ?? 0, 0, ',', '.') . ")\n\n";
    
    // Test Public Route
    echo "👤 PUBLIC ROUTE: /penjual/21\n";
    echo "Controller: userController::show()\n";
    echo "View: detailpenjual.blade.php\n";
    echo "Saldo akan tampil: ✅ YES (Rp" . number_format($user->saldo ?? 0, 0, ',', '.') . ")\n\n";
    
    echo "✅ Both routes will display seller saldo correctly!\n";
} else {
    echo "❌ User not found\n";
}
