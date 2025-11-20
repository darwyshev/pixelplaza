<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\Route;

echo "=== CHECKING MIDTRANS ROUTE ===\n\n";

// Get all routes
$routes = Route::getRoutes();
$found = false;

foreach ($routes as $route) {
    if (strpos($route->getPath(), 'midtrans') !== false) {
        echo "✅ Found Route: " . $route->getPath() . "\n";
        echo "   Methods: " . implode(', ', $route->getMethods()) . "\n";
        echo "   Name: " . ($route->getName() ?? 'N/A') . "\n";
        echo "   Controller: " . $route->getControllerClass() . "\n";
        $found = true;
    }
}

if (!$found) {
    echo "❌ No midtrans routes found\n";
}

echo "\n=== TESTING WEBHOOK WITH CSRF EXEMPTION ===\n";

// Try with proper Laravel middleware bypass
$testData = [
    'transaction_id' => 'txn-test-' . time(),
    'order_id' => 'ORD-20251117-7093F1',
    'payment_type' => 'credit_card',
    'transaction_status' => 'settlement',
    'fraud_status' => 'accept',
    'status_code' => '200'
];

// Check middleware
$testRoute = null;
foreach ($routes as $route) {
    if ($route->getName() === 'midtrans.notification') {
        $testRoute = $route;
        break;
    }
}

if ($testRoute) {
    echo "✅ Route found\n";
    echo "Middleware: " . implode(', ', $testRoute->getMiddleware()) . "\n";
}

echo "\n=== TESTING WITH CURL AND PROPER HEADERS ===\n";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'http://localhost/midtrans/notification');
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($testData));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);
curl_setopt($ch, CURLOPT_VERBOSE, true);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/x-www-form-urlencoded',
    'Accept: application/json'
]);

$verboseHandle = fopen('php://temp', 'w+');
curl_setopt($ch, CURLOPT_STDERR, $verboseHandle);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);

rewind($verboseHandle);
$verboseLog = stream_get_contents($verboseHandle);
fclose($verboseHandle);

curl_close($ch);

echo "HTTP Code: $httpCode\n";
if ($error) {
    echo "cURL Error: $error\n";
}
echo "Response: " . substr($response, 0, 500) . "...\n";

// Show last part of verbose log for debugging
$lines = explode("\n", $verboseLog);
echo "\nLast 10 verbose lines:\n";
echo implode("\n", array_slice($lines, -10)) . "\n";
