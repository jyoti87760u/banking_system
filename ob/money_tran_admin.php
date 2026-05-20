<?php
session_start();
if(!isset($_SESSION['username'])) {
    echo "Please click here to login <a href='index.php'>Login Page</a>";
    exit();
}

include 'db_connect.php'; // $link = mysqli_connect(...)

// Fetch all users except admin and current user
$cust_stmt = $link->prepare("SELECT user_name FROM login WHERE user_name != ? AND user_name != 'admin' ORDER BY user_name");
$cust_stmt->bind_param("s", $_SESSION['username']);
$cust_stmt->execute();
$cust_result = $cust_stmt->get_result();

// Fetch all users except admin (for "From" dropdown)
$cust1_stmt = $link->prepare("SELECT user_name FROM login WHERE user_name != 'admin' ORDER BY user_name");
$cust1_stmt->execute();
$cust1_result = $cust1_stmt->get_result();

// Handle form submission
$message = "";
if(isset($_POST['submit'])) {
    $from = $_POST['From'];
    $to = $_POST['to'];
    $damount = floatval($_POST['damount']);
    $tbalance = floatval($_POST['tbalance']);
    $abalance = floatval($_POST['abalance']);

    if($damount > $abalance) {
        $message = "<span style='color:red;'>Insufficient amount.</span>";
    } else {
        // Update balances
        $update_from = $link->prepare("UPDATE customer SET balance = balance - ? WHERE custid = ?");
        $update_from->bind_param("ds", $damount, $from);
        $update_from->execute();

        $update_to = $link->prepare("UPDATE customer SET balance = balance + ? WHERE custid = ?");
        $update_to->bind_param("ds", $damount, $to);
        $update_to->execute();

        // Insert transaction
        $insert_tran = $link->prepare("INSERT INTO found_tran (deb_acct_no, cre_acct_no, balance, deb_amount) VALUES (?, ?, ?, ?)");
        $insert_tran->bind_param("ssdd", $from, $to, $tbalance, $damount);
        $insert_tran->execute();

        $message = "<span style='color:green;'>Transaction completed successfully.</span>";
    }
}

// Get current user's balance and account type
$bal = $acc = $min = 0;
$bal_stmt = $link->prepare("SELECT balance, acc_type FROM customer WHERE custid = ?");
$bal_stmt->bind_param("s", $_SESSION['username']);
$bal_stmt->execute();
$bal_result = $bal_stmt->get_result();
if($row = $bal_result->fetch_assoc()) {
    $bal = $row['balance'];
    $acc = $row['acc_type'];

    $min_stmt = $link->prepare("SELECT minbalance FROM accounts WHERE acc_type = ?");
    $min_stmt->bind_param("s", $acc);
    $min_stmt->execute();
    $min_result = $min_stmt->get_result();
    if($row_min = $min_result->fetch_assoc()) {
        $min = $row_min['minbalance'];
    }
}
$available = $bal - $min;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Money Transfer</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f2f2f2; }
        .container { width: 500px; margin: 50px auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px #ccc; }
        h2 { text-align: center; color: #333; }
        select, input[type="text"], input[type="number"] { width: 100%; padding: 8px; margin: 5px 0 15px 0; border: 1px solid #ccc; border-radius: 4px; }
        input[type="submit"], button { padding: 10px 20px; border: none; border-radius: 4px; background: #5368a6; color: #fff; cursor: pointer; margin-right: 10px; }
        input[type="submit"]:hover, button:hover { background: #3d4f8c; }
        .message { text-align: center; margin-bottom: 15px; }
        label { font-weight: bold; }
    </style>
</head>
<body>
<div class="container">
    <h2>Money Transfer</h2>
    <div class="message"><?php echo $message; ?></div>
    <form method="post">
        <label>From:</label>
        <select name="From" required>
            <?php while($row = $cust1_result->fetch_assoc()): ?>
                <option value="<?php echo $row['user_name']; ?>" <?php if($row['user_name']==$_SESSION['username']) echo "selected"; ?>>
                    <?php echo $row['user_name']; ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label>To:</label>
        <select name="to" required>
            <?php while($row = $cust_result->fetch_assoc()): ?>
                <option value="<?php echo $row['user_name']; ?>"><?php echo $row['user_name']; ?></option>
            <?php endwhile; ?>
        </select>

        <label>Available Balance:</label>
        <input type="text" name="abalance" value="<?php echo $available; ?>" readonly>

        <label>Total Balance:</label>
        <input type="text" name="tbalance" value="<?php echo $bal; ?>" readonly>

        <label>Debit Amount:</label>
        <input type="number" name="damount" step="0.01" required>

        <input type="submit" name="submit" value="Send">
        <button type="button" onclick="window.location.href='admin_data.php'">Cancel</button>
    </form>
</div>
</body>
</html>

