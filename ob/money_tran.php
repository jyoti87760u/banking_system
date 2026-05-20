<?php
session_start();

if (!isset($_SESSION['username'])) {
    echo "Please click here to login: <a href='index.php'>Login Page</a>";
    exit;
}

include 'db_connect.php'; // $link = mysqli_connect(...)

$username = $_SESSION['username'];

// Fetch all users except current user and admin
$cust = $link->prepare("SELECT user_name FROM login WHERE user_name != ? AND user_name != 'admin' ORDER BY user_name");
$cust->bind_param("s", $username);
$cust->execute();
$cust_result = $cust->get_result();

// Handle form submission
if (isset($_POST['submit'])) {
    $from = $username;
    $to = ucwords($_POST['to']);
    $abalance = (float)$_POST['abalance'];
    $tbalance = (float)$_POST['tbalance'];
    $damount = (float)$_POST['damount'];

    if ($damount > $abalance) {
        $error = "Insufficient amount...";
    } else {
        $link->begin_transaction();
        try {
            $stmt1 = $link->prepare("UPDATE customer SET balance = balance - ? WHERE custid = ?");
            $stmt1->bind_param("ds", $damount, $from);
            $stmt1->execute();

            $stmt2 = $link->prepare("UPDATE customer SET balance = balance + ? WHERE custid = ?");
            $stmt2->bind_param("ds", $damount, $to);
            $stmt2->execute();

            $stmt3 = $link->prepare("UPDATE interest SET old_bal = old_bal + ? WHERE acc_num = ?");
            $stmt3->bind_param("ds", $damount, $to);
            $stmt3->execute();

            $stmt4 = $link->prepare("UPDATE interest SET old_bal = old_bal - ? WHERE acc_num = ?");
            $stmt4->bind_param("ds", $damount, $from);
            $stmt4->execute();

            $curdate = date("Y-m-d");
            $stmt5 = $link->prepare("INSERT INTO found_tran(deb_acct_no, cre_acct_no, balance, deb_amount, date) VALUES (?, ?, ?, ?, ?)");
            $stmt5->bind_param("ssdds", $from, $to, $tbalance, $damount, $curdate);
            $stmt5->execute();

            $link->commit();
            $success = "Transaction Successful!";
        } catch (Exception $e) {
            $link->rollback();
            $error = "Transaction failed: " . $e->getMessage();
        }
    }
}

// Fetch sender balance and account type
$stmt_bal = $link->prepare("SELECT balance, acc_type FROM customer WHERE custid = ?");
$stmt_bal->bind_param("s", $username);
$stmt_bal->execute();
$bal_res = $stmt_bal->get_result()->fetch_assoc();
$bal = $bal_res['balance'];
$acc = $bal_res['acc_type'];

// Fetch minimum balance for account type
$stmt_min = $link->prepare("SELECT minbalance FROM accounts WHERE acc_type = ?");
$stmt_min->bind_param("s", $acc);
$stmt_min->execute();
$min = $stmt_min->get_result()->fetch_assoc()['minbalance'];

$available = $bal - $min;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Money Transfer</title>
<style>
body {
    background-color: #f0f2f5;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin: 0; padding: 0;
}
.header {
    background-color: #003366;
    color: white;
    text-align: center;
    padding: 20px 0;
    font-size: 26px;
    font-weight: bold;
    letter-spacing: 1px;
}
.container {
    max-width: 600px;
    margin: 40px auto;
    background-color: white;
    padding: 30px 35px;
    border-radius: 12px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.2);
}
label {
    font-weight: bold;
    margin-bottom: 5px;
    display: block;
}
input[type=text], select {
    width: 100%;
    padding: 10px 12px;
    margin-bottom: 20px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 14px;
}
input[readonly] {
    background-color: #e9ecef;
}
button, input[type=submit], input[type=reset] {
    padding: 12px 25px;
    background-color: #0055a5;
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-weight: bold;
    margin-right: 10px;
    transition: 0.3s;
}
button:hover, input[type=submit]:hover, input[type=reset]:hover {
    background-color: #003366;
}
.notice {
    text-align: center;
    padding: 10px;
    margin-bottom: 20px;
    border-radius: 6px;
}
.notice.success { background-color: #d4edda; color: #155724; }
.notice.error { background-color: #f8d7da; color: #721c24; }
</style>
</head>
<body>

<div class="header">Money Transfer</div>

<div class="container">
    <?php if(isset($error)): ?>
        <div class="notice error"><?php echo $error; ?></div>
    <?php elseif(isset($success)): ?>
        <div class="notice success"><?php echo $success; ?></div>
    <?php endif; ?>

    <form action="" method="post">
        <label>From:</label>
        <input type="text" value="<?php echo $username; ?>" readonly>

        <label for="to">To:</label>
        <select name="to" id="to" required>
            <option value="">-- Select User --</option>
            <?php while ($row = $cust_result->fetch_assoc()): ?>
                <option><?php echo htmlspecialchars($row['user_name']); ?></option>
            <?php endwhile; ?>
        </select>

        <label>Available Balance:</label>
        <input type="text" name="abalance" value="<?php echo number_format($available,2); ?>" readonly>

        <label>Total Balance:</label>
        <input type="text" name="tbalance" value="<?php echo number_format($bal,2); ?>" readonly>

        <label>Debit Amount:</label>
        <input type="text" name="damount" required>

        <div style="text-align:center;">
            <input type="submit" name="submit" value="Send">
            <input type="reset" value="Clear">
        </div>
    </form>
</div>

</body>
</html>
