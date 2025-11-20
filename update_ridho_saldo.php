<?php
require_once __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;

echo "=== MANUALLY UPDATING SALDO ===\n\n";

$user = User::find(21);
echo "Before: " . $user->name . " - Saldo: Rp" . number_format($user->saldo, 0, ',', '.') . "\n";

// Update saldo to 3,000,000
$user->update(['saldo' => 3000000]);

echo "After: " . $user->name . " - Saldo: Rp" . number_format($user->saldo, 0, ',', '.') . "\n";

// Verify from DB
$user->refresh();
echo "Verified: " . $user->name . " - Saldo: Rp" . number_format($user->saldo, 0, ',', '.') . "\n";
