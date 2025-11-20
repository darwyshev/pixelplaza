<?php
// Test check database via public
$config = require 'config/database.php';
$db_config = $config['connections']['mysql'];

$conn = mysqli_connect(
    $db_config['host'],
    $db_config['username'],
    $db_config['password'],
    $db_config['database']
);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Check withdrawals
$result = mysqli_query($conn, "SELECT * FROM withdrawals LIMIT 10");

echo "Total Withdrawals: " . mysqli_num_rows($result) . "\n\n";

while($row = mysqli_fetch_assoc($result)) {
    echo "ID: {$row['id']}\n";
    echo "User ID: {$row['user_id']}\n";
    echo "Amount: {$row['amount']}\n";
    echo "Status: {$row['status']}\n";
    echo "Bank Details: {$row['bank_details']}\n";
    echo "Created At: {$row['created_at']}\n";
    echo "---\n\n";
}

mysqli_close($conn);
?>
