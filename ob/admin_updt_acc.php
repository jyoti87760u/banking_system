<?php
session_start();

if (isset($_SESSION['username'])) {
?>
<!DOCTYPE html>
<html>
<head>
<title>Update Account | Admin Panel</title>
<?php
include 'db_connect.php';

// Fetch all account types
$result = mysqli_query($link, "SELECT acc_type FROM accounts ORDER BY acc_type");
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
  margin-bottom: 25px;
}

label {
  display: block;
  font-weight: bold;
  color: #003366;
  margin-bottom: 6px;
}

select {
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

.footer {
  text-align: center;
  margin-top: 40px;
  color: #777;
}
</style>
</head>

<body>
<header>
  🏦 Bank Admin Portal — Update Account Details
  <span style="float:right;">
    <a href="admin_data.php" style="color:#fff; text-decoration:none;">🏠 Home</a>
  </span>
</header>

<div class="container">
  <h2>Select Account Type to Update</h2>
  <form name="Form1" method="post" action="admin_updt_acc_sel.php">
    
    <label for="acc_type">Choose Account Type:</label>
    <select name="acc_type" required>
      <option value="">-- Select Account Type --</option>
      <?php  
      while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
        echo "<option value='{$row['acc_type']}'>{$row['acc_type']}</option>";
      }
      ?>
    </select>

    <div style="text-align:center;">
      <button type="submit" name="Submit">🔍 Fetch Details</button>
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
