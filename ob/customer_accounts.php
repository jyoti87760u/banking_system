
<?php
session_start();

if (!isset($_SESSION['username'])) {
    echo "Please click here to login " . "<a href='index.php'>Login Page</a>";
    exit();
}

include 'db_connect.php'; // Connect to MySQL database

// Query all customers
$result = $link->query("SELECT * FROM customer ORDER BY custid");
if (!$result) {
    die("Database Error: " . $link->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Create Users</title>
<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #f4f8fc;
    margin: 0;
    padding: 0;
}

nav {
    background-color: #003366;
    color: #fff;
    padding: 15px 40px;
    box-shadow: 0 3px 8px rgba(0,0,0,0.2);
}
nav h1 {
    display: inline;
    font-size: 22px;
    font-weight: 600;
}
nav a {
    float: right;
    margin-left: 20px;
    text-decoration: none;
    color: #fff;
    font-weight: 500;
}
nav a:hover {
    color: #ffdd57;
}

.container {
    margin: 40px auto;
    width: 90%;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    padding: 30px;
}

.menu {
    text-align: center;
    margin-bottom: 20px;
}

.menu a {
    display: inline-block;
    margin: 10px 15px;
    background-color: #0047ab;
    color: #fff;
    padding: 10px 18px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 500;
    box-shadow: 0 2px 5px rgba(0,0,0,0.2);
    transition: background 0.3s ease;
}

.menu a:hover {
    background-color: #005eff;
}

table.man_auth {
    width: 100%;
    border-collapse: collapse;
    font-size: 14px;
}

table.man_auth th {
    background-color: #0b3d91;
    color: #fff;
    padding: 12px;
    text-align: left;
    font-weight: 600;
}

table.man_auth td {
    background-color: #f9fbff;
    color: #333;
    padding: 10px;
    border-bottom: 1px solid #d0d9e8;
}

table.man_auth tr:hover td {
    background-color: #e8f0fe;
}

button, input.admin_add_items {
    background-color: #0b3d91;
    color: white;
    border: none;
    border-radius: 6px;
    padding: 10px 20px;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.3s ease;
}

button:hover, input.admin_add_items:hover {
    background-color: #0047ab;
}
</style>
</head>
<body>

<nav>
  <h1>Bank Admin Panel</h1>
  <a href="logout.php">Logout</a>
  <a href="admin_data.php">Dashboard</a>
</nav>

<div class="container">
    <div class="menu">
        <a href='add_data.php?mode=admin'>Create Customer</a>
        <a href='update_cust.php?mode=admin'>Update Customer</a>
        <a href='admin_cust_del.php?mode=admin'>Delete Customer</a>
    </div>

    <h2 style="color:#003366; text-align:center; margin-bottom:20px;">Customer Records</h2>

    <table class="man_auth">
        <tr>
            <th>Customer ID</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Sex</th>
            <th>Email</th>
            <th>Open Date</th>
            <th>Account Number</th>
            <th>Balance</th>
        </tr>
        <?php while($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo htmlspecialchars($row['custid']); ?></td>
            <td><?php echo htmlspecialchars($row['first_name']); ?></td>
            <td><?php echo htmlspecialchars($row['last_name']); ?></td>
            <td><?php echo htmlspecialchars($row['sex']); ?></td>
            <td><?php echo htmlspecialchars($row['email']); ?></td>
            <td><?php echo htmlspecialchars($row['opendate']); ?></td>
            <td><?php echo htmlspecialchars($row['acc_number']); ?></td>
            <td>₹<?php echo number_format($row['balance'], 2); ?></td>
        </tr>
        <?php } ?>
    </table>

    <br>
    <div style="text-align:center;">
        <input name="Submit2" type="button" class="admin_add_items" 
               onClick="location.replace('./admin_data.php')" value="&laquo; Back">
    </div>
</div>

</body>
</html>
