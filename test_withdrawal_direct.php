<?php
// Direct test withdrawal creation

require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';

// Get the kernel
$kernel = $app->make(\Illuminate\Contracts\Http\Kernel::class);

// Create request
$request = \Illuminate\Http\Request::create(
    '/pembayaran/withdraw',
    'POST',
    [
        'amount' => '100000',
        'bank_name' => 'BCA',
        'account_number' => '123456789',
        'account_holder' => 'Test User',
    ]
);

// Set auth
$request->setUserResolver(function () {
    return App\Models\User::find(3); // User 3 = eval@gmail.com
});

// Create response
$response = $kernel->handle($request);

echo "Response Status: " . $response->getStatusCode() . "\n";
echo "Response Headers:\n";
foreach($response->headers->all() as $key => $values) {
    if (in_array($key, ['location', 'content-type'])) {
        echo "  $key: " . implode(', ', $values) . "\n";
    }
}

// Check if withdrawal was created
$lastWithdrawal = App\Models\Withdrawal::latest('id')->first();
echo "\nLast Withdrawal ID: " . ($lastWithdrawal ? $lastWithdrawal->id : 'None') . "\n";
if ($lastWithdrawal) {
    echo "  User ID: " . $lastWithdrawal->user_id . "\n";
    echo "  Amount: " . $lastWithdrawal->amount . "\n";
    echo "  Status: " . $lastWithdrawal->status . "\n";
}
?>
