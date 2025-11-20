<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\URL;

echo "=== CHECKING WEBHOOK URL CONFIGURATION ===\n\n";

echo "APP_URL: " . env('APP_URL') . "\n";
echo "APP_ENV: " . env('APP_ENV') . "\n";
echo "APP_DEBUG: " . (env('APP_DEBUG') ? 'true' : 'false') . "\n\n";

// Check what URL Laravel generates for the webhook route
echo "Generated Webhook URL: " . route('midtrans.notification') . "\n\n";

// Check Midtrans configuration
echo "=== MIDTRANS CONFIGURATION ===\n";
echo "Server Key: " . substr(config('midtrans.server_key'), 0, 15) . "...\n";
echo "Client Key: " . substr(config('midtrans.client_key'), 0, 15) . "...\n";
echo "Is Production: " . (config('midtrans.is_production') ? 'true' : 'false') . "\n";
echo "Is Sanitized: " . (config('midtrans.is_sanitized') ? 'true' : 'false') . "\n\n";

// Check if webhook URL is being sent in transaction params
$sample_params = [
    'transaction_details' => [
        'order_id' => 'TEST-001',
        'gross_amount' => 100000
    ],
    'customer_details' => [
        'email' => 'test@test.com'
    ],
    'item_details' => []
];

echo "=== TRANSACTION PARAMS EXAMPLE ===\n";
$checkout_config = config('checkout');
echo "Callbacks configured in checkout: " . (is_array($checkout_config) ? 'yes' : 'no') . "\n";
echo "Finish URL should be: " . route('payment.success') . "\n";
echo "Unfinish URL should be: " . route('payment.pending') . "\n";
echo "Error URL should be: " . route('payment.failed') . "\n\n";

echo "⚠️  CHECK MIDTRANS DASHBOARD:\n";
echo "1. Go to: https://account.midtrans.com/\n";
echo "2. Login with your credentials\n";
echo "3. Go to: Settings → Webhooks\n";
echo "4. Webhook URL should be: " . route('midtrans.notification') . "\n";
echo "5. If not set, add it manually in the dashboard\n\n";

echo "=== CHECKING HTTP CONNECTIVITY ===\n";
$webhook_url = route('midtrans.notification');
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $webhook_url);
curl_setopt($ch, CURLOPT_NOBODY, true);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 5);
curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

echo "Webhook URL: $webhook_url\n";
echo "HTTP Response (HEAD request): $httpCode\n";
if ($error) {
    echo "cURL Error: $error\n";
}

echo "\n=== LOCALHOST ISSUE ===\n";
if (strpos($webhook_url, 'localhost') !== false || strpos($webhook_url, '127.0.0.1') !== false) {
    echo "⚠️  PROBLEM DETECTED: Webhook URL uses localhost!\n";
    echo "   Midtrans servers cannot reach http://localhost from the internet.\n";
    echo "   You need to use a public domain or tunneling service (ngrok)\n\n";
    echo "   For development, use ngrok:\n";
    echo "   1. Download ngrok from https://ngrok.com/\n";
    echo "   2. Run: ngrok http 80\n";
    echo "   3. Use the public URL in Midtrans webhook settings\n";
} else {
    echo "✅ Webhook URL is public, should be reachable\n";
}
