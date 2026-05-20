<?php
session_start();
if(!isset($_SESSION['username'])){
    echo "Please click here to login <a href='index.php'>Login Page</a>";
    exit();
}

include 'db_connect.php'; // mysqli connection

$customerid = $_POST['custid'] ?? '';
$customer = null;

if($customerid){
    $stmt = $link->prepare("SELECT custid, first_name, last_name, address, email, sex, contact_number, acc_number FROM customer WHERE custid=?");
    $stmt->bind_param("s", $customerid);
    $stmt->execute();
    $result = $stmt->get_result();
    $customer = $result->fetch_assoc();
    $stmt->close();
}

$mode = $_GET['mode'] ?? 'admin';
$actionPage = $mode === 'admin' ? 'updt_delet_data.php?mode=admin' : 'updt_delet_data.php?mode=cust';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Update Customer Details</title>
<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #f4f7f8;
    margin: 0;
    padding: 0;
}
.container {
    max-width: 700px;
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
form {
    display: flex;
    flex-direction: column;
    gap: 15px;
}
label {
    font-weight: bold;
    color: #555;
}
input[type="text"], textarea {
    padding: 10px;
    width: 100%;
    box-sizing: border-box;
    border-radius: 5px;
    border: 1px solid #ccc;
}
textarea {
    resize: vertical;
}
.button-group {
    display: flex;
    justify-content: center;
    gap: 10px;
    margin-top: 20px;
}
button {
    padding: 12px 25px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-weight: bold;
}
button.update {
    background: #2ecc71;
    color: white;
}
button.update:hover {
    background: #27ae60;
}
button.back {
    background: #3498db;
    color: white;
}
button.back:hover {
    background: #2980b9;
}
</style>
</head>
<body>
<div class="container">
    <h2>Update Customer Details</h2>
    <?php if($customer): ?>
    <form method="post" action="<?php echo $actionPage; ?>">
        <label>Customer ID:</label>
        <input type="text" name="custid" value="<?php echo htmlspecialchars($customer['custid']); ?>" readonly>

        <label>First Name:</label>
        <input type="text" name="first_name" value="<?php echo htmlspecialchars($customer['first_name']); ?>" required>

        <label>Last Name:</label>
        <input type="text" name="last_name" value="<?php echo htmlspecialchars($customer['last_name']); ?>" required>

        <label>Address:</label>
        <textarea name="address" rows="3" required><?php echo htmlspecialchars($customer['address']); ?></textarea>

        <label>Email:</label>
        <input type="text" name="email" value="<?php echo htmlspecialchars($customer['email']); ?>" required>

        <label>Sex:</label>
        <input type="text" name="sex" value="<?php echo htmlspecialchars($customer['sex']); ?>" required>

        <label>Contact Number:</label>
        <input type="text" name="contact_number" value="<?php echo htmlspecialchars($customer['contact_number']); ?>" required>

        <label>Account Number:</label>
        <input type="text" name="acc_number" value="<?php echo htmlspecialchars($customer['acc_number']); ?>" readonly>

        <div class="button-group">
            <button type="submit" name="Submit" class="update">Update</button>
            <button type="button" class="back" onclick="location.href='update_cust.php?mode=admin'">Back</button>
        </div>
    </form>
    <?php else: ?>
        <p style="text-align:center; color:red;">Customer not found or invalid selection.</p>
    <?php endif; ?>
</div>
</body>
</html>
