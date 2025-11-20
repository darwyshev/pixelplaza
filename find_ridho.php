<?php
require_once __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;

echo "=== FINDING RIDHO ===\n\n";

$ridho = User::where('name', 'Ridho')->first();
if ($ridho) {
    echo "Found: " . $ridho->name . " (ID: " . $ridho->id . ")\n";
    echo "Saldo: Rp" . number_format($ridho->saldo ?? 0, 0, ',', '.') . "\n";
} else {
    echo "Ridho not found!\n";
    echo "\nAll users:\n";
    $users = User::all();
    foreach ($users as $user) {
        echo "ID: " . str_pad($user->id, 3) . " - " . $user->name . " (Saldo: Rp" . number_format($user->saldo ?? 0, 0, ',', '.') . ")\n";
    }
}
