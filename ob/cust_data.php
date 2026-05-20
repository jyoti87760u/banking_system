<?php
session_start();
if (!isset($_SESSION['username'])) {
    echo "Please click here to login: <a href='index.php'>Login Page</a>";
    exit;
}

include 'db_connect.php'; // Ensure $link is defined with mysqli_connect

$cust1 = $_SESSION['username'];

// Fetch customer info
$stmt = $link->prepare("SELECT first_name, last_name, email, sex, acc_number, balance FROM customer WHERE custid = ?");
$stmt->bind_param("s", $cust1);
$stmt->execute();
$result = $stmt->get_result();
$customer = $result->fetch_assoc(); // Only one row

$name = $customer['first_name'];
$lname = $customer['last_name'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Customer Dashboard</title>
<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #f0f2f5;
    margin: 0;
    padding: 0;
}

.header {
    background-color: #003366;
    color: white;
    padding: 20px 0;
    text-align: center;
    font-size: 24px;
    font-weight: bold;
}

.navbar {
    display: flex;
    justify-content: center;
    background-color: #0055a5;
}

.navbar a {
    color: white;
    text-decoration: none;
    padding: 15px 25px;
    font-weight: bold;
}

.navbar a:hover {
    background-color: #003366;
}

.dashboard {
    width: 90%;
    margin: 20px auto;
    display: flex;
    flex-wrap: wrap;
    justify-content: space-around;
    gap: 20px;
}

.card {
    background-color: white;
    padding: 20px;
    flex: 1 1 250px;
    border-radius: 10px;
    box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
    text-align: center;
}

.card h3 {
    margin: 0 0 10px 0;
    color: #003366;
}

.card p {
    font-size: 18px;
    font-weight: bold;
}

.table-container {
    width: 90%;
    margin: 20px auto;
    background: white;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    padding: 20px;
}

.man_auth {
    width: 100%;
    border-collapse: collapse;
    font-size: 14px;
}

.man_auth th, .man_auth td {
    padding: 12px;
    text-align: center;
    border: 1px solid #ccc;
}

.man_auth th {
    background-color: #003366;
    color: #fff;
}

.man_auth td {
    background-color: #f7f9fc;
}

.logout {
    text-align: center;
    margin: 20px;
}

.logout a {
    background-color: #ff3333;
    color: white;
    padding: 10px 20px;
    text-decoration: none;
    border-radius: 5px;
}

.logout a:hover {
    background-color: #cc0000;
}

</style>
</head>
<body>

<div class="header">
    Welcome, <?php echo $name . " " . $lname; ?>
</div>

<div class="navbar">
    <a href='money_tran.php?custid=<?php echo $cust1; ?>'>Money Transfer</a>
    <a href='mini_st_data_cust.php?custid=<?php echo $cust1; ?>'>Mini Statement</a>
    <a href='loan2.php'>Loan</a>
    <a href='complaint_customer.php'>Complaint</a>
    <a href='inbox_cust.php'>Inbox</a>
</div>

<div class="dashboard">
    <div class="card">
        <h3>Customer ID</h3>
        <p><?php echo $cust1; ?></p>
    </div>
    <div class="card">
        <h3>Account Number</h3>
        <p><?php echo $customer['acc_number']; ?></p>
    </div>
    <div class="card">
        <h3>Current Balance</h3>
        <p>₹ <?php echo number_format($customer['balance'], 2); ?></p>
    </div>
</div>

<div class="table-container">
    <h3 style="text-align:center; color:#003366;">Customer Details</h3>
    <table class="man_auth">
        <tr>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Email</th>
            <th>Sex</th>
        </tr>
        <tr>
            <td><?php echo $customer['first_name']; ?></td>
            <td><?php echo $customer['last_name']; ?></td>
            <td><?php echo $customer['email']; ?></td>
            <td><?php echo $customer['sex']; ?></td>
        </tr>
    </table>
</div>

<div class="logout">
    <a href="logout.php">Log Out</a>
</div>

</body>
</html>
