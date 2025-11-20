<?php
/**
 * Test direct database update and response handling
 */

require_once __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';

use App\Models\User;

try {
    // Get first user
    $user = User::first();
    
    if (!$user) {
        echo "No user found in database\n";
        exit(1);
    }
    
    echo "Testing user: " . $user->email . "\n";
    echo "Current custom_url: " . ($user->custom_url ?? 'NULL') . "\n";
    
    // Update custom_url
    $newUrl = 'test-' . date('Ymdhis');
    $result = $user->update(['custom_url' => $newUrl]);
    
    echo "Update result: " . ($result ? 'SUCCESS' : 'FAILED') . "\n";
    
    // Refresh and verify
    $user->refresh();
    echo "After refresh, custom_url: " . $user->custom_url . "\n";
    
    if ($user->custom_url === $newUrl) {
        echo "\n✅ Database update works perfectly!\n";
    } else {
        echo "\n❌ Database update failed - value didn't persist\n";
    }
    
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . "\n";
    echo "Line: " . $e->getLine() . "\n";
    exit(1);
}
?>
