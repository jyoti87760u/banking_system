<?php
session_start();

if (isset($_SESSION['username'])) {
?>
<!DOCTYPE html>
<html>
<head>
<title>Add New Account | Admin Panel</title>
<?php
include 'db_connect.php'; // Database connection

if (isset($_POST['Submit'])) {
    $acc_type = ucwords($_POST['acc_type']);
    $minbalance = ucwords($_POST['minbalance']);

    if (!preg_match("/^[a-zA-Z ]+$/", trim($acc_type))) {
        echo "<div class='alert error'>Enter a valid Account Type!</div>";
        exit;
    } elseif (!preg_match("/^[0-9]+$/", trim($minbalance))) {
        echo "<div class='alert error'>Enter a valid Minimum Balance (numbers only)!</div>";
        echo "<p><a href='admin_add_acc.php'>Go Back</a></p>";
        exit;
    } else {
        $result = mysqli_query($link, "INSERT INTO accounts VALUES ('$acc_type', '$minbalance')");
        mysqli_close($link);
        if ($result) {
            echo "<div class='alert success'>✅ Added to the Database Successfully!</div>";
            echo "<p><a href='admin_add_acc.php'>Add Another</a></p>";
            exit;
        } else {
            echo "<div class='alert error'>❌ Not Added. Please Try Again!</div>";
            echo "<p><a href='admin_add_acc.php'>Go Back</a></p>";
            exit;
        }
    }
}
?>

<style>
body {
  font-family: "Segoe UI", Arial, sans-serif;
  background-color: #f4f7fb;
  margin: 0;
  padding: 0;
}

header {
  background: #003366;
  color: white;
  padding: 15px 30px;
  font-size: 20px;
  font-weight: bold;
}

.container {
  width: 50%;
  margin: 60px auto;
  background: white;
  border-radius: 12px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.1);
  padding: 40px;
}

h2 {
  text-align: center;
  color: #003366;
  margin-bottom: 20px;
}

label {
  display: block;
  font-weight: bold;
  color: #003366;
  margin-bottom: 6px;
}

select, input[type=text] {
  width: 100%;
  padding: 10px;
  border-radius: 6px;
  border: 1px solid #ccc;
  margin-bottom: 20px;
  font-size: 15px;
}

button {
  background-color: #003366;
  color: white;
  border: none;
  padding: 10px 18px;
  border-radius: 6px;
  font-size: 16px;
  cursor: pointer;
}

button:hover {
  background-color: #00509e;
}

.btn-secondary {
  background-color: #aaa;
}

.btn-secondary:hover {
  background-color: #888;
}

.alert {
  text-align: center;
  margin: 20px auto;
  width: 60%;
  padding: 12px;
  border-radius: 6px;
  font-size: 16px;
}

.alert.success {
  background-color: #e0f7e9;
  color: #0a7f2e;
  border: 1px solid #8ad19e;
}

.alert.error {
  background-color: #fde8e8;
  color: #b10000;
  border: 1px solid #f5a4a4;
}

.footer {
  text-align: center;
  margin-top: 40px;
  color: #777;
}
</style>
</head>

<body>
<header>
  🏦 Bank Admin Portal — Add New Account
  <span style="float:right;"><a href="admin_data.php" style="color:#fff; text-decoration:none;">🏠 Home</a></span>
</header>

<div class="container">
  <h2>Add New Account Type</h2>
  <form method="post" action="">
    
    <label for="acc_type">Account Type:</label>
    <select name="acc_type" required>
      <option value="">-- Select Account Type --</option>
      <option value="Savings">Savings Account</option>
      <option value="Current">Current Account</option>
      <option value="Fixed Deposit">Fixed Deposit</option>
      <option value="Recurring Deposit">Recurring Deposit</option>
      <option value="Salary">Salary Account</option>
      <option value="Student">Student Account</option>
    </select>

    <label for="minbalance">Minimum Balance (₹):</label>
    <input type="text" name="minbalance" placeholder="Enter minimum balance amount" required>

    <div style="text-align:center;">
      <button type="submit" name="Submit">➕ Add Account</button>
      <button type="button" class="btn-secondary" onclick="window.location.href='admin_acc_view_general.php'">✖ Cancel</button>
    </div>
  </form>
</div>

<div class="footer">
  © 2025 Online Banking System | Admin Panel
</div>

</body>
</html>

<?php
} else {
  echo "Please click here to login <a href='index.php'>Login Page</a>";
}
?>
