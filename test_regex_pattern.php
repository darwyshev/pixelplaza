<?php

/**
 * Test: Verify custom URL regex pattern
 */

echo "╔══════════════════════════════════════════════════════════╗\n";
echo "║    Custom URL Regex Pattern Test                         ║\n";
echo "╚══════════════════════════════════════════════════════════╝\n\n";

// The regex pattern from the controller
$pattern = '/^[a-zA-Z0-9_-]+$/';

$testCases = [
    ['valid_slug', true, 'Valid slug with alphanumeric'],
    ['my_store', true, 'Valid slug with underscore'],
    ['my-store', true, 'Valid slug with hyphen'],
    ['store123', true, 'Valid slug with numbers'],
    ['ab', true, 'Short slug (validation will catch length separately)'],
    ['my store', false, 'Contains space'],
    ['my@store', false, 'Contains special character @'],
    ['my.store', false, 'Contains dot'],
    ['my/store', false, 'Contains forward slash'],
    ['my_store-123', true, 'Mix of underscore, hyphen, numbers'],
    ['UPPERCASE', true, 'Uppercase letters'],
    ['lowercase', true, 'Lowercase letters'],
    ['123', true, 'Only numbers'],
    ['_underscore', true, 'Starts with underscore'],
    ['-hyphen', true, 'Starts with hyphen'],
    ['', false, 'Empty string'],
    ['store!', false, 'Contains exclamation'],
    ['store@domain', false, 'Contains @ symbol'],
    ['store#tag', false, 'Contains hash'],
];

echo "Testing regex pattern: /^[a-zA-Z0-9_-]+\$/\n";
echo str_repeat("─", 60) . "\n\n";

$passed = 0;
$failed = 0;

foreach ($testCases as [$input, $shouldMatch, $description]) {
    $matches = preg_match($pattern, $input);
    $result = ($matches === ($shouldMatch ? 1 : 0)) ? "✅" : "❌";
    
    echo "$result | '$input'\n";
    echo "   Description: $description\n";
    echo "   Expected: " . ($shouldMatch ? "MATCH" : "NO MATCH") . " | Got: " . ($matches ? "MATCH" : "NO MATCH") . "\n\n";
    
    if ($matches === ($shouldMatch ? 1 : 0)) {
        $passed++;
    } else {
        $failed++;
    }
}

echo str_repeat("═", 60) . "\n";
echo "Results: $passed passed, $failed failed\n";
echo str_repeat("═", 60) . "\n\n";

echo "PATTERN EXPLANATION:\n";
echo "  ^              = Start of string\n";
echo "  [a-zA-Z0-9_-]  = Allow: a-z, A-Z, 0-9, underscore (_), hyphen (-)\n";
echo "  +              = One or more of the above characters\n";
echo "  $              = End of string\n\n";

echo "LENGTH VALIDATION (enforced separately):\n";
echo "  Minimum: 3 characters\n";
echo "  Maximum: 50 characters\n\n";

?>
