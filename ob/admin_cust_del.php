<?php
session_start();
if (!isset($_SESSION['username'])) {
    echo "Please click here to login <a href='index.php'>Login Page</a>";
    exit();
}

include 'db_connect.php'; // Connect MySQL database using mysqli

// Fetch customer list
$result = $link->query("SELECT custid, first_name, last_name FROM customer ORDER BY custid");

// Handle deletion
if (isset($_POST['Submit'])) {
    $custid = $_POST['custid'];
    $delres = $link->query("DELETE FROM customer WHERE custid='$custid'");
    if ($delres) {
        echo "<script>alert('Customer Deleted Successfully'); window.location='admin_cust_del.php';</script>";
        exit();
    } else {
        echo "<script>alert('Error deleting customer');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Delete Customer</title>
<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #f4f7f8;
    margin: 0;
    padding: 0;
}
.container {
    max-width: 600px;
    margin: 50px auto;
    background: #fff;
    padding: 30px;
    border-radius: 8px;
    box-shadow: 0 0 15px rgba(0,0,0,0.1);
}
h2 {
    text-align: center;
    color: #333;
}
nav {
    text-align: center;
    margin-bottom: 20px;
}
nav a {
    margin: 0 10px;
    text-decoration: none;
    color: #3498db;
    font-weight: bold;
}
nav a:hover {
    text-decoration: underline;
}
form {
    display: flex;
    flex-direction: column;
    gap: 15px;
}
label {
    font-weight: bold;
    color: #555;
}
select {
    padding: 10px;
    border-radius: 5px;
    border: 1px solid #ccc;
    width: 100%;
    box-sizing: border-box;
}
.button-group {
    display: flex;
    justify-content: center;
    gap: 10px;
}
button {
    padding: 12px 25px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-weight: bold;
}
button.delete {
    background: #e74c3c;
    color: white;
}
button.delete:hover {
    background: #c0392b;
}
button.cancel {
    background: #3498db;
    color: white;
}
button.cancel:hover {
    background: #2980b9;
}
</style>
</head>
<body>
<div class="container">
    <nav>
        <a href='admin_data.php'>Home</a>
        <a href='add_data.php?mode=admin'>Create Customer</a>
        <a href='update_cust.php?mode=admin'>Update Customer</a>
        <a href='admin_cust_del.php?mode=admin'>Delete Customer</a>
    </nav>
    <h2>Delete Customer</h2>
    <form method="post" action="">
        <label>Select Customer:</label>
        <select name="custid" required>
            <?php while ($row = $result->fetch_assoc()): ?>
                <option value="<?php echo $row['custid']; ?>">
                    <?php echo $row['custid'] . " - " . $row['first_name'] . " " . $row['last_name']; ?>
                </option>
            <?php endwhile; ?>
        </select>
        <div class="button-group">
            <button type="submit" name="Submit" class="delete">Delete</button>
            <button type="button" class="cancel" onclick="window.location='customer_accounts.php'">Cancel</button>
        </div>
    </form>
</div>
</body>
</html>
