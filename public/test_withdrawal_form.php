<!-- Test Withdrawal Form Submission -->
<!DOCTYPE html>
<html>
<head>
    <title>Test Withdrawal Form</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        form { max-width: 500px; border: 1px solid #ccc; padding: 20px; border-radius: 5px; }
        input, button { display: block; width: 100%; margin: 10px 0; padding: 10px; }
        button { background: #007bff; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <h1>Test Withdrawal Submission</h1>
    
    <!-- Check if logged in -->
    <?php
    session_start();
    if (!isset($_SESSION['user_id'])) {
        echo '<p style="color: red;">Not logged in. Login first.</p>';
        exit;
    }
    ?>
    
    <form method="POST" action="/jubelin/pembayaran/withdraw">
        @csrf
        <h3>Form Test Withdrawal</h3>
        <input type="hidden" name="_token" value="<?php echo csrf_token(); ?>">
        <input type="text" name="amount" placeholder="Nominal (e.g., 100000)" value="100000" required>
        <input type="text" name="bank_name" placeholder="Nama Bank" value="BCA" required>
        <input type="text" name="account_number" placeholder="Nomor Rekening" value="123456789" required>
        <input type="text" name="account_holder" placeholder="Nama Pemilik" value="Test User" required>
        <button type="submit">Submit Withdrawal</button>
    </form>
    
    <hr>
    
    <h3>Existing Withdrawals:</h3>
    <?php
    // Check database directly
    $config = require '/xampp/htdocs/jubelin/config/database.php';
    $db_config = $config['connections']['mysql'];
    
    $conn = mysqli_connect(
        $db_config['host'],
        $db_config['username'],
        $db_config['password'],
        $db_config['database']
    );
    
    $result = mysqli_query($conn, "SELECT * FROM withdrawals ORDER BY created_at DESC");
    echo '<table border="1" cellpadding="10">';
    echo '<tr><th>ID</th><th>User ID</th><th>Amount</th><th>Status</th><th>Created</th></tr>';
    while($row = mysqli_fetch_assoc($result)) {
        echo '<tr>';
        echo '<td>' . $row['id'] . '</td>';
        echo '<td>' . $row['user_id'] . '</td>';
        echo '<td>Rp ' . number_format($row['amount'], 0, ',', '.') . '</td>';
        echo '<td>' . $row['status'] . '</td>';
        echo '<td>' . $row['created_at'] . '</td>';
        echo '</tr>';
    }
    echo '</table>';
    
    mysqli_close($conn);
    ?>
</body>
</html>
