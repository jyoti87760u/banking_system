<?php
session_start();

if (!isset($_SESSION['username'])) {
    echo "Please login first";
    exit;
}

include 'db_connect.php';

$custid = $_SESSION['username'];

/* ===============================
   FETCH LAST 10 TRANSACTIONS
   =============================== */
$stmt = $link->prepare("
    SELECT *
    FROM transactions
    WHERE custid = ?
    ORDER BY date DESC
    LIMIT 10
");

$stmt->bind_param("s", $custid);
$stmt->execute();
$result = $stmt->get_result();
$transactions = $result->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
<title>Mini Statement</title>
<style>
body{
    font-family: Arial;
    background:#f2f2f2;
}
table{
    width:100%;
    border-collapse:collapse;
    background:#fff;
}
th,td{
    padding:10px;
    border:1px solid #ccc;
    text-align:center;
}
th{
    background:#003366;
    color:#fff;
}
</style>
</head>

<body>

<h2 align="center">Mini Statement</h2>

<table>
<tr>
    <th>Txn ID</th>
    <th>Type</th>
    <th>Method</th>
    <th>Date</th>
    <th>Cheque No</th>
    <th>Account No</th>
    <th>Amount (₹)</th>
    <th>Balance (₹)</th>
    <th>Remarks</th>
</tr>

<?php if(count($transactions) > 0): ?>
<?php foreach($transactions as $row): ?>
<tr>
    <td><?= $row['txn_id'] ?? '-' ?></td>
    <td><?= $row['type'] ?? '-' ?></td>
    <td><?= $row['method'] ?? '-' ?></td>
    <td><?= $row['date'] ?? '-' ?></td>
    <td><?= $row['cheque_no'] ?? '-' ?></td>
    <td><?= $row['account_no'] ?? '-' ?></td>
    <td><?= number_format($row['amount'] ?? 0, 2) ?></td>
    <td><?= number_format($row['balance'] ?? 0, 2) ?></td>
    <td><?= $row['remarks'] ?? '-' ?></td>
</tr>
<?php endforeach; ?>
<?php else: ?>
<tr>
    <td colspan="9">No Transactions Found</td>
</tr>
<?php endif; ?>

</table>

<br>
<center><a href="cust_data.php">&laquo; Back</a></center>

</body>
</html>

