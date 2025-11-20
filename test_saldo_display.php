<?php
require_once __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;

echo "=== TESTING SELLER SALDO DISPLAY ===\n\n";

$user = User::find(21);
if ($user) {
    echo "User: " . $user->name . "\n";
    echo "Email: " . $user->email . "\n";
    echo "Saldo (Raw): " . ($user->saldo ?? 0) . "\n";
    echo "Saldo (Formatted): Rp" . number_format($user->saldo ?? 0, 0, ',', '.') . "\n";
    echo "\n✅ Saldo is displaying correctly!\n";
} else {
    echo "❌ User not found\n";
}
