<?php
// Simple script to check withdrawals table
require_once 'vendor/autoload.php';
require_once 'bootstrap/app.php';

use Illuminate\Support\Facades\DB;

// Get all withdrawals
$withdrawals = DB::table('withdrawals')->get();

echo "Total Withdrawals: " . count($withdrawals) . "\n\n";

foreach($withdrawals as $w) {
    echo "ID: {$w->id}\n";
    echo "User ID: {$w->user_id}\n";
    echo "Amount: {$w->amount}\n";
    echo "Status: {$w->status}\n";
    echo "Bank Details: {$w->bank_details}\n";
    echo "Created At: {$w->created_at}\n";
    echo "---\n\n";
}
?>
