<?php
session_start();
if (!isset($_SESSION['username'])) {
    echo "Please click here to login <a href='index.php'>Login Page</a>";
    exit;
}

include 'db_connect.php'; // should define $link = mysqli_connect(...);

// If delete form was submitted
if (isset($_POST['Submit'])) {
    $acc_type = $_POST['acc_type'] ?? '';

    if (!empty($acc_type)) {
        $stmt = $link->prepare("DELETE FROM accounts WHERE acc_type = ?");
        $stmt->bind_param("s", $acc_type);
        $stmt->execute();

        if ($stmt->affected_rows > 0) {
            echo "<div style='text-align:center; margin-top:50px; font-family:Segoe UI;'>
                    <h2 style='color:green;'>✅ Account Deleted Successfully!</h2>
                    <p>Click <a href='admin_del_acc.php'>here</a> to delete another.</p>
                  </div>";
            exit;
        } else {
            echo "<div style='text-align:center; margin-top:50px; font-family:Segoe UI;'>
                    <h2 style='color:red;'>⚠ No account found or already deleted!</h2>
                    <p><a href='admin_del_acc.php'>Try again</a></p>
                  </div>";
            exit;
        }
    }
}

// Fetch account types
$acc_types = [];
$res = mysqli_query($link, "SELECT acc_type FROM accounts ORDER BY acc_type");
while ($row = mysqli_fetch_assoc($res)) {
    $acc_types[] = $row['acc_type'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Delete Account Details</title>
<style>
body {
    font-family: 'Segoe UI', Tahoma, sans-serif;
    background-color: #f5f7fb;
    margin: 0;
    padding: 0;
}
header {
    background-color: #003366;
    color: white;
    padding: 15px 30px;
    font-size: 22px;
    font-weight: bold;
}
header a {
    float: right;
    color: white;
    text-decoration: none;
    font-size: 16px;
}
.container {
    width: 45%;
    margin: 70px auto;
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    padding: 40px;
}
h2 {
    text-align: center;
    color: #003366;
    margin-bottom: 20px;
}
label {
    font-weight: bold;
    color: #003366;
    display: block;
    margin-bottom: 8px;
}
select {
    width: 100%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 6px;
    margin-bottom: 25px;
}
button {
    padding: 10px 25px;
    border: none;
    border-radius: 6px;
    font-size: 16px;
    cursor: pointer;
}
.btn-delete {
    background-color: #c82333;
    color: white;
}
.btn-delete:hover {
    background-color: #a71d2a;
}
.btn-cancel {
    background-color: #6c757d;
    color: white;
}
.btn-cancel:hover {
    background-color: #5a6268;
}
.footer {
    text-align: center;
    color: #777;
    margin-top: 40px;
}
</style>
</head>
<body>
<header>
    🏦 Bank Admin Portal — Delete Account
    <a href="admin_data.php">🏠 Home</a>
</header>

<div class="container">
    <h2>Select Account Type to Delete</h2>
    <form method="POST" action="">
        <label for="acc_type">Account Type:</label>
        <select name="acc_type" id="acc_type" required>
            <option value="">-- Select Account Type --</option>
            <?php foreach ($acc_types as $type): ?>
                <option value="<?= htmlspecialchars($type) ?>"><?= htmlspecialchars($type) ?></option>
            <?php endforeach; ?>
        </select>

        <div style="text-align:center;">
            <button type="submit" name="Submit" class="btn-delete">🗑 Delete Account</button>
            &nbsp;&nbsp;
            <button type="button" class="btn-cancel" onclick="window.location.href='admin_acc_view_general.php'">Cancel</button>
        </div>
    </form>
</div>

<div class="footer">
    © 2025 Online Banking System | Admin Panel
</div>
</body>
</html>
