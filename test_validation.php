<?php

/**
 * Quick Test: Verify custom URL validation works
 */

require 'vendor/autoload.php';
require 'bootstrap/app.php';

use App\Models\User;
use Illuminate\Support\Facades\Validator;

echo "╔══════════════════════════════════════════════════════════╗\n";
echo "║    Custom URL Validation Test                            ║\n";
echo "╚══════════════════════════════════════════════════════════╝\n\n";

// Test validation rules
$rules = [
    'custom_url' => [
        'required',
        'string',
        'min:3',
        'max:50',
        'regex:/^[a-zA-Z0-9_-]+$/',
        'unique:users,custom_url',
    ],
];

$testCases = [
    ['valid_slug', true, 'Valid slug with alphanumeric'],
    ['my_store', true, 'Valid slug with underscore'],
    ['my-store', true, 'Valid slug with hyphen'],
    ['store123', true, 'Valid slug with numbers'],
    ['ab', false, 'Too short (2 chars)'],
    ['my store', false, 'Contains space'],
    ['my@store', false, 'Contains special character'],
    ['my.store', false, 'Contains dot'],
    ['my/store', false, 'Contains forward slash'],
    [str_repeat('x', 51), false, 'Too long (51 chars)'],
    ['', false, 'Empty string'],
];

echo "Testing validation rules:\n";
echo str_repeat("─", 60) . "\n\n";

foreach ($testCases as [$input, $shouldPass, $description]) {
    $validator = Validator::make(
        ['custom_url' => $input],
        $rules
    );
    
    $passed = !$validator->fails();
    $result = ($passed === $shouldPass) ? "✅ PASS" : "❌ FAIL";
    $status = $shouldPass ? "should be valid" : "should be invalid";
    
    echo "$result | '$input' - $description ($status)\n";
    
    if ($validator->fails()) {
        $errors = $validator->errors()->get('custom_url');
        foreach ($errors as $error) {
            echo "       └─ Error: $error\n";
        }
    }
}

echo "\n" . str_repeat("═", 60) . "\n";
echo "Validation tests complete!\n";
echo str_repeat("═", 60) . "\n";

?>
