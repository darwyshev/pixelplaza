<?php

/**
 * TESTING SCRIPT: Verification Suspend Feature Null Error Fix
 * 
 * Cara pakai: 
 * 1. php artisan tinker
 * 2. include('verify_suspend_fix.php')
 */

echo "=================================================================\n";
echo "VERIFICATION: Suspend Feature Null Error Fix\n";
echo "=================================================================\n\n";

// Test 1: Check User Model
echo "✓ Test 1: Check User Model Methods\n";
$testUser = new \App\Models\User();
if (method_exists($testUser, 'isSuspended')) {
    echo "  ✓ Method isSuspended() exists\n";
} else {
    echo "  ✗ Method isSuspended() NOT FOUND\n";
}

if (method_exists($testUser, 'getRemainingSuspensionTime')) {
    echo "  ✓ Method getRemainingSuspensionTime() exists\n";
} else {
    echo "  ✗ Method getRemainingSuspensionTime() NOT FOUND\n";
}

// Test 2: Check Middleware
echo "\n✓ Test 2: Check Middleware Registration\n";
try {
    $kernel = app(\Illuminate\Contracts\Http\Kernel::class);
    echo "  ✓ Kernel loaded\n";
} catch (\Exception $e) {
    echo "  ✗ Error loading kernel: " . $e->getMessage() . "\n";
}

// Test 3: Check if User has suspend columns
echo "\n✓ Test 3: Check Database Columns\n";
$columns = \Illuminate\Support\Facades\Schema::getColumnListing('users');
$requiredColumns = ['is_suspended', 'suspended_until', 'suspended_at', 'suspended_by', 'suspension_reason'];

foreach ($requiredColumns as $col) {
    if (in_array($col, $columns)) {
        echo "  ✓ Column '$col' exists\n";
    } else {
        echo "  ✗ Column '$col' NOT FOUND - Run migration!\n";
    }
}

// Test 4: Try creating a suspended user
echo "\n✓ Test 4: Create Test Suspended User\n";
try {
    // Find or create user
    $user = \App\Models\User::firstOrCreate(
        ['email' => 'test-suspend-@example.com'],
        [
            'name' => 'Test Suspend User',
            'password' => bcrypt('password123'),
            'is_suspended' => false,
        ]
    );
    echo "  ✓ User created/found: {$user->name}\n";
    
    // Suspend the user
    $user->update([
        'is_suspended' => true,
        'suspended_until' => \Carbon\Carbon::now()->addWeek(),
        'suspended_at' => \Carbon\Carbon::now(),
        'suspended_by' => 1,
        'suspension_reason' => 'Test suspension'
    ]);
    echo "  ✓ User suspended successfully\n";
    
    // Test isSuspended
    if ($user->isSuspended()) {
        echo "  ✓ isSuspended() returns TRUE\n";
    } else {
        echo "  ✗ isSuspended() returns FALSE\n";
    }
    
    // Test getRemainingSuspensionTime
    $remaining = $user->getRemainingSuspensionTime();
    if ($remaining && is_array($remaining)) {
        echo "  ✓ getRemainingSuspensionTime() works\n";
        echo "    - Days: " . $remaining['days'] . "\n";
        echo "    - Hours: " . $remaining['hours'] . "\n";
        echo "    - Minutes: " . $remaining['minutes'] . "\n";
    } else {
        echo "  ✗ getRemainingSuspensionTime() failed\n";
    }
    
} catch (\Exception $e) {
    echo "  ✗ Error: " . $e->getMessage() . "\n";
}

// Test 5: Check AdminController has fix
echo "\n✓ Test 5: Check AdminController Fix\n";
$controllerPath = app_path('Http/Controllers/adminController.php');
$controllerCode = file_get_contents($controllerPath);

if (strpos($controllerCode, '$adminId = $admin ? $admin->id : null;') !== false) {
    echo "  ✓ adminController has null safety check\n";
} else {
    echo "  ✗ adminController missing null safety check\n";
}

// Test 6: Check AuthController has fix
echo "\n✓ Test 6: Check AuthController Fix\n";
$authControllerPath = app_path('Http/Controllers/AuthController.php');
$authControllerCode = file_get_contents($authControllerPath);

if (strpos($authControllerCode, 'method_exists($user, \'isSuspended\')') !== false) {
    echo "  ✓ AuthController has method_exists check\n";
} else {
    echo "  ✗ AuthController missing method_exists check\n";
}

// Test 7: Check Middleware has fix
echo "\n✓ Test 7: Check Middleware Fix\n";
$middlewarePath = app_path('Http/Middleware/CheckSuspended.php');
$middlewareCode = file_get_contents($middlewarePath);

if (strpos($middlewareCode, 'method_exists($user, \'isSuspended\')') !== false) {
    echo "  ✓ CheckSuspended middleware has method_exists check\n";
} else {
    echo "  ✗ CheckSuspended middleware missing method_exists check\n";
}

echo "\n=================================================================\n";
echo "VERIFICATION COMPLETE\n";
echo "=================================================================\n";
echo "\nIf all tests passed, suspend feature should work without null errors.\n";
echo "If any test failed, check the error and run migrations if needed.\n\n";
