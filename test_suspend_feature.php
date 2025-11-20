<?php

/**
 * Test Script untuk fitur Suspend User
 * Jalankan: php artisan tinker < test_suspend.php
 */

// Test 1: Create suspended user
echo "=== TEST 1: Create Suspended User ===\n";
$user = \App\Models\User::create([
    'name' => 'Test Seller',
    'email' => 'seller@example.com',
    'password' => bcrypt('password123'),
    'is_suspended' => false,
]);
echo "User created: {$user->name} ({$user->email})\n";

// Test 2: Suspend user untuk 1 minggu
echo "\n=== TEST 2: Suspend User (1 Week) ===\n";
$user->update([
    'is_suspended' => true,
    'suspended_until' => now()->addWeek(),
    'suspended_at' => now(),
    'suspended_by' => 1, // Admin ID
    'suspension_reason' => 'Melanggar kebijakan penjualan'
]);
echo "User disuspend selama 1 minggu\n";
echo "Suspend Until: {$user->suspended_until}\n";

// Test 3: Check isSuspended()
echo "\n=== TEST 3: Check Suspended Status ===\n";
if ($user->isSuspended()) {
    echo "✓ User sedang disuspend\n";
} else {
    echo "✗ User tidak disuspend\n";
}

// Test 4: Get remaining suspension time
echo "\n=== TEST 4: Get Remaining Suspension Time ===\n";
$remaining = $user->getRemainingSuspensionTime();
echo "Hari: {$remaining['days']}\n";
echo "Jam: {$remaining['hours']}\n";
echo "Menit: {$remaining['minutes']}\n";
echo "Detik: {$remaining['seconds']}\n";

// Test 5: Permanent suspension
echo "\n=== TEST 5: Permanent Suspension ===\n";
$user->update([
    'is_suspended' => true,
    'suspended_until' => null,
    'suspended_at' => now(),
    'suspended_by' => 1,
    'suspension_reason' => 'Permanent Ban - Fraud Activity'
]);
echo "User disuspend secara permanen\n";

if ($user->isSuspended()) {
    echo "✓ User sedang disuspend secara permanen\n";
}

$remaining = $user->getRemainingSuspensionTime();
echo "Status: {$remaining['message']}\n";

// Test 6: Unsuspend user
echo "\n=== TEST 6: Unsuspend User ===\n";
$user->update([
    'is_suspended' => false,
    'suspended_until' => null,
    'suspended_at' => null,
    'suspended_by' => null,
    'suspension_reason' => null
]);

if (!$user->isSuspended()) {
    echo "✓ User berhasil di-unsuspend\n";
} else {
    echo "✗ Gagal unsuspend user\n";
}

echo "\n=== ALL TESTS COMPLETED ===\n";
