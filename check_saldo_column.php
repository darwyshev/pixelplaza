<?php
require_once __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

echo "=== CHECKING USERS TABLE COLUMNS ===\n\n";

$columns = Schema::getColumnListing('users');
echo "Columns in 'users' table:\n";
foreach ($columns as $column) {
    echo "- " . $column . "\n";
}

echo "\n\nChecking for 'saldo' column: ";
if (in_array('saldo', $columns)) {
    echo "✅ EXISTS\n";
} else {
    echo "❌ DOES NOT EXIST\n";
    echo "\nTo calculate saldo dynamically, we should sum:\n";
    echo "SELECT SUM(total_amount) FROM orders\n";
    echo "WHERE product_id IN (SELECT id FROM penjuals WHERE user_id = ?)\n";
    echo "AND payment_status = 'paid'\n";
}
