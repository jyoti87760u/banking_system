<?php
session_start();
if(!isset($_SESSION['username'])){
    echo "Please click here to login <a href='index.php'>Login Page</a>";
    exit();
}

include 'db_connect.php'; // Connect MySQL

$customerid = $_POST['custid'] ?? '';
if (!$customerid) {
    echo "Customer ID not selected. <a href='search_teller.php?mode=teller'>Go back</a>";
    exit();
}

// Using mysqli to fetch customer details
$query = "SELECT * FROM customer WHERE custid='$customerid'";
$result = mysqli_query($link, $query);
$customer = mysqli_fetch_assoc($result);
if (!$customer) {
    echo "No customer found with ID $customerid. <a href='search_teller.php?mode=teller'>Go back</a>";
    exit();
}

$modes = $_GET['mode'] ?? 'teller';
$backPage = $modes === 'teller' ? 'search_teller.php?mode=teller' : 'search.php?mode=' . $modes;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Customer Details</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background-color: #f5f6fa; font-family: 'Segoe UI', sans-serif; }
.card { border-radius: 12px; box-shadow: 0 8px 20px rgba(0,0,0,0.1); margin-top: 50px; }
.card h4 { color: #2c3e50; }
.table th, .table td { vertical-align: middle; }
.btn-primary { background-color: #2c3e50; border: none; }
.btn-primary:hover { background-color: #34495e; }
</style>
</head>
<body>

<div class="container">
    <!-- Card for Customer Details -->
    <div class="card p-4">
        <h4 class="text-center mb-4"><i class="fas fa-user"></i> Customer Details</h4>

        <table class="table table-bordered table-striped">
            <tbody>
                <tr>
                    <th>Customer ID</th>
                    <td><?= htmlspecialchars($customer['custid']) ?></td>
                </tr>
                <tr>
                    <th>First Name</th>
                    <td><?= htmlspecialchars($customer['first_name']) ?></td>
                </tr>
                <tr>
                    <th>Last Name</th>
                    <td><?= htmlspecialchars($customer['last_name']) ?></td>
                </tr>
                <tr>
                    <th>Address</th>
                    <td><?= htmlspecialchars($customer['address']) ?></td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td><?= htmlspecialchars($customer['email']) ?></td>
                </tr>
                <tr>
                    <th>Sex</th>
                    <td><?= htmlspecialchars($customer['sex']) ?></td>
                </tr>
                <tr>
                    <th>Contact Number</th>
                    <td><?= htmlspecialchars($customer['contact_no']) ?></td>
                </tr>
                <tr>
                    <th>Account Number</th>
                    <td><?= htmlspecialchars($customer['account_no']) ?></td>
                </tr>
            </tbody>
        </table>

        <div class="text-center mt-4">
            <a href="<?= $backPage ?>" class="btn btn-primary"><i class="fas fa-arrow-left"></i> Back</a>
        </div>
    </div>
</div>

<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
