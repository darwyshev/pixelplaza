<?php

/**
 * Test Custom URL Feature
 * 
 * This test script verifies:
 * 1. Migration adds custom_url column to users table
 * 2. User model has custom_url in fillable
 * 3. Route penjuals.updateUrl is defined
 * 4. Controller method updateUrl exists and validates input
 */

require 'vendor/autoload.php';
require 'bootstrap/app.php';

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Models\User;

echo "=== Testing Custom URL Feature ===\n\n";

// Test 1: Check if custom_url column exists in users table
echo "Test 1: Checking if custom_url column exists in users table...\n";
if (Schema::hasColumn('users', 'custom_url')) {
    echo "✅ PASS: custom_url column exists in users table\n";
} else {
    echo "❌ FAIL: custom_url column NOT found in users table\n";
}

// Test 2: Check User model fillable
echo "\nTest 2: Checking User model fillable array...\n";
$user = new User();
if (in_array('custom_url', $user->getFillable())) {
    echo "✅ PASS: 'custom_url' is in User model fillable array\n";
} else {
    echo "❌ FAIL: 'custom_url' is NOT in User model fillable array\n";
}

// Test 3: Check route definition
echo "\nTest 3: Checking if route 'penjuals.updateUrl' is defined...\n";
$routes = collect(\Illuminate\Support\Facades\Route::getRoutes())->map(function($route) {
    return $route->getName();
})->toArray();

if (in_array('penjuals.updateUrl', $routes)) {
    echo "✅ PASS: Route 'penjuals.updateUrl' is defined\n";
} else {
    echo "❌ FAIL: Route 'penjuals.updateUrl' NOT found\n";
    echo "Available penjuals routes:\n";
    foreach ($routes as $route) {
        if (strpos($route, 'penjuals') !== false) {
            echo "  - $route\n";
        }
    }
}

// Test 4: Check controller method
echo "\nTest 4: Checking if PenjualsController has updateUrl method...\n";
$controller = new \App\Http\Controllers\PenjualsController();
if (method_exists($controller, 'updateUrl')) {
    echo "✅ PASS: PenjualsController has updateUrl() method\n";
    
    // Get reflection to check parameters
    $reflection = new ReflectionMethod($controller, 'updateUrl');
    $params = $reflection->getParameters();
    echo "  Method signature: updateUrl(" . implode(', ', array_map(function($p) { return '$' . $p->getName(); }, $params)) . ")\n";
} else {
    echo "❌ FAIL: PenjualsController does NOT have updateUrl() method\n";
}

// Test 5: Try to update a test user's custom URL
echo "\nTest 5: Attempting to save custom URL to a test user...\n";
try {
    // Create or get a test user
    $testUser = User::firstOrCreate(
        ['email' => 'test_custom_url@jubelin.test'],
        [
            'name' => 'Test Custom URL User',
            'password' => bcrypt('password123'),
            'phone' => '081234567890',
        ]
    );
    
    // Update custom URL
    $testUser->update(['custom_url' => 'test_custom_slug']);
    
    // Verify it was saved
    $updated = User::find($testUser->id);
    if ($updated->custom_url === 'test_custom_slug') {
        echo "✅ PASS: Successfully saved custom_url to user\n";
        echo "  User ID: {$updated->id}\n";
        echo "  Custom URL: {$updated->custom_url}\n";
    } else {
        echo "❌ FAIL: custom_url was not saved correctly\n";
    }
} catch (Exception $e) {
    echo "❌ FAIL: Error updating user: " . $e->getMessage() . "\n";
}

echo "\n=== Test Complete ===\n";
?>
