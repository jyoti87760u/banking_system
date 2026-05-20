<?php
session_start();

if(!isset($_SESSION['username'])){
    echo "Please click here to login <a href='index.php'>Login Page</a>";
    exit();
}

include 'db_connect.php'; // mysqli connection

$customerid = trim($_POST['custid'] ?? '');
if (!$customerid) {
    echo "Customer ID not selected. <a href='search.php?mode=admin'>Go back</a>";
    exit();
}

// Fetch customer details
$query = "SELECT * FROM customer WHERE custid=?";
$stmt = $link->prepare($query);
$stmt->bind_param("s", $customerid);
$stmt->execute();
$result = $stmt->get_result();
$customer = $result->fetch_assoc();

if(!$customer){
    echo "No customer found with ID $customerid. <a href='search.php?mode=admin'>Go back</a>";
    exit();
}

$mode = $_GET['mode'] ?? 'admin';
$backPage = ($mode == 'admin') ? 'search.php?mode=admin' : 'search.php?mode=' . $mode;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Customer Details</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background-color: #f5f6fa; font-family: 'Segoe UI', sans-serif; }
.card { margin-top: 50px; border-radius: 12px; box-shadow: 0 8px 20px rgba(0,0,0,0.1); }
.card h4 { color: #2c3e50; }
.table th, .table td { vertical-align: middle; }
.btn-primary { background-color: #2c3e50; border: none; }
.btn-primary:hover { background-color: #34495e; }
</style>
</head>
<body>

<div class="container">
    <div class="card p-4">
        <h4 class="text-center mb-4"><i class="fas fa-user"></i> Customer Details</h4>

        <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <tbody>
                <tr>
                    <th>Customer ID</th>
                    <td><?= htmlspecialchars($customer['custid'] ?? '-') ?></td>
                </tr>
                <tr>
                    <th>First Name</th>
                    <td><?= htmlspecialchars($customer['first_name'] ?? '-') ?></td>
                </tr>
                <tr>
                    <th>Last Name</th>
                    <td><?= htmlspecialchars($customer['last_name'] ?? '-') ?></td>
                </tr>
                <tr>
                    <th>Address</th>
                    <td><?= htmlspecialchars($customer['address'] ?? '-') ?></td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td><?= htmlspecialchars($customer['email'] ?? '-') ?></td>
                </tr>
                <tr>
                    <th>Sex</th>
                    <td><?= htmlspecialchars($customer['sex'] ?? '-') ?></td>
                </tr>
                <tr>
                    <th>Contact Number</th>
                    <td><?= htmlspecialchars($customer['contact_no'] ?? '-') ?></td>
                </tr>
                <tr>
                    <th>Account Number</th>
                    <td><?= htmlspecialchars($customer['account_no'] ?? '-') ?></td>
                </tr>
                <tr>
                    <th>Balance</th>
                    <td><?= htmlspecialchars($customer['balance'] ?? '-') ?></td>
                </tr>
                <tr>
                    <th>Account Type</th>
                    <td><?= htmlspecialchars($customer['acc_type'] ?? '-') ?></td>
                </tr>
            </tbody>
        </table>
        </div>

        <div class="text-center mt-4">
            <a href="<?= $backPage ?>" class="btn btn-primary"><i class="fas fa-arrow-left"></i> Back</a>
        </div>
    </div>
</div>

<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
