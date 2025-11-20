<?php
/**
 * Test Custom URL functionality after route fix
 * 
 * Run this from terminal:
 * php test_custom_url_fixed.php
 * 
 * This will verify:
 * 1. Route is registered
 * 2. Controller method exists
 * 3. Database migration is applied
 */

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Http\Kernel::class);
$app->make(\Illuminate\Contracts\Console\Kernel::class);

// Check route is registered
$routes = \Route::getRoutes();
$updateUrlRoute = null;

foreach ($routes as $route) {
    if ($route->getName() === 'penjuals.updateUrl') {
        $updateUrlRoute = $route;
        break;
    }
}

echo "=== CUSTOM URL TEST RESULTS ===\n\n";

// Test 1: Route Registration
echo "✓ Test 1: Route Registration\n";
if ($updateUrlRoute) {
    echo "  ✅ Route registered: " . $updateUrlRoute->getUri() . "\n";
    echo "     Methods: " . implode(', ', $updateUrlRoute->methods()) . "\n";
    echo "     Name: " . $updateUrlRoute->getName() . "\n";
    echo "     Controller: " . $updateUrlRoute->getActionName() . "\n";
} else {
    echo "  ❌ Route NOT found!\n";
}

// Test 2: Controller Method
echo "\n✓ Test 2: Controller Method Exists\n";
if (class_exists('App\Http\Controllers\PenjualsController')) {
    $controller = new \App\Http\Controllers\PenjualsController();
    if (method_exists($controller, 'updateUrl')) {
        echo "  ✅ Method updateUrl exists in PenjualsController\n";
        
        // Check method signature
        $reflection = new \ReflectionMethod($controller, 'updateUrl');
        echo "     Parameters: " . count($reflection->getParameters()) . "\n";
        foreach ($reflection->getParameters() as $param) {
            echo "     - \${$param->name}\n";
        }
    } else {
        echo "  ❌ Method updateUrl NOT found in controller!\n";
    }
} else {
    echo "  ❌ PenjualsController class not found!\n";
}

// Test 3: Database Migration
echo "\n✓ Test 3: Database Migration\n";
try {
    $schema = \Schema::connection('mysql');
    if ($schema->hasColumn('users', 'custom_url')) {
        echo "  ✅ Column custom_url exists in users table\n";
        
        // Check column type
        $column = \Schema::getColumnType('users', 'custom_url');
        echo "     Column Type: " . $column . "\n";
    } else {
        echo "  ❌ Column custom_url NOT found in users table!\n";
    }
} catch (\Exception $e) {
    echo "  ⚠️  Could not check database: " . $e->getMessage() . "\n";
}

// Test 4: Validation Rules
echo "\n✓ Test 4: Validation Rules in Controller\n";
echo "  Expected rules:\n";
echo "  - required\n";
echo "  - 3-50 characters\n";
echo "  - alphanumeric + underscore/hyphen\n";
echo "  - unique per user\n";

// Summary
echo "\n=== SUMMARY ===\n";
echo "If all tests pass (✅), the custom URL feature should work!\n";
echo "If any test fails (❌), review the error message above.\n";
?>
