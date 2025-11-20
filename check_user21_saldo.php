<?php
require_once __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;

$user = User::find(21);
echo "User: " . $user->name . "\n";
echo "Saldo: " . $user->saldo . "\n";
echo "Formatted: Rp" . number_format($user->saldo ?? 0, 0, ',', '.') . "\n";
