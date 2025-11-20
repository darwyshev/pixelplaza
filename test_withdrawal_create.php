<?php
// Simulate form submission
session_start();
require_once 'vendor/autoload.php';
require_once 'bootstrap/app.php';

use Illuminate\Support\Facades\DB;
use App\Models\Withdrawal;
use App\Models\User;

// Get user ID 1 (test)
$user = User::find(1);

if (!$user) {
    echo "User not found\n";
    exit;
}

echo "Testing withdrawal creation for user: {$user->name}\n";
echo "Current saldo: {$user->saldo}\n\n";

// Test create withdrawal
$withdrawal = Withdrawal::create([
    'user_id' => $user->id,
    'amount' => 100000,
    'status' => 'pending',
    'bank_details' => json_encode([
        'bank_name' => 'BCA',
        'account_number' => '1234567890',
        'account_holder' => 'Test User',
    ]),
]);

echo "Withdrawal created!\n";
echo "ID: {$withdrawal->id}\n";
echo "Amount: {$withdrawal->amount}\n";
echo "Status: {$withdrawal->status}\n";

// Check if exists
$check = Withdrawal::find($withdrawal->id);
echo "\nVerified in DB: " . ($check ? 'YES' : 'NO') . "\n";
?>
