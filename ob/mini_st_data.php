<?php
session_start();
if(!isset($_SESSION['username'])){
    echo "Please click here to login <a href='index.php'>Login Page</a>";
    exit();
}

include 'db_connect.php';

$acc_num = $_POST['acc'] ?? '';
if(!$acc_num){
    echo "Account number not selected. <a href='mini_st.php'>Go back</a>";
    exit();
}

/* ==========================
   FETCH ALL TRANSACTIONS
   ========================== */
$stmt = $link->prepare("SELECT * FROM transactions");
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Mini Statement</title>
<style>
body{
    font-family:'Segoe UI',Tahoma;
    background:linear-gradient(to right,#e3f2fd,#bbdefb);
}
.container{
    max-width:1000px;
    margin:50px auto;
    background:#fff;
    padding:25px;
    border-radius:12px;
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
}
h2{
    text-align:center;
    color:#0d47a1;
}
table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}
th{
    background:#1565c0;
    color:#fff;
    padding:10px;
}
td{
    padding:10px;
    border-bottom:1px solid #ddd;
    text-align:center;
}
tr:nth-child(even){ background:#e3f2fd; }
tr:hover{ background:#bbdefb; }

button{
    padding:8px 16px;
    margin:10px;
    border:none;
    border-radius:6px;
    font-weight:bold;
    cursor:pointer;
}
.print{ background:#1976d2; color:#fff; }
.print:hover{ background:#0d47a1; }
.cancel{ background:#c62828; color:#fff; }
.cancel:hover{ background:#b71c1c; }
</style>
</head>

<body>
<div class="container">
<h2>Mini Statement (Last 10 Transactions)</h2>
<h3 style="text-align:center;color:#555;">Account No: <?= htmlspecialchars($acc_num) ?></h3>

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

<?php
$count = 0;
while($row = $result->fetch_assoc()){

    /* ACCOUNT COLUMN AUTO-DETECT */
    $rowAcc = $row['acc_num'] ?? $row['account_no'] ?? '';

    if($rowAcc == $acc_num){
        $count++;

        if($count > 10) break;

        $rowDate = $row['trans_date'] ?? $row['date'] ?? $row['tran_date'] ?? '-';
?>
<tr>
    <td><?= $row['trans_id'] ?? $row['txn_id'] ?? '-' ?></td>
    <td><?= $row['trans_type'] ?? $row['type'] ?? '-' ?></td>
    <td><?= $row['trans_method'] ?? $row['method'] ?? '-' ?></td>
    <td><?= $rowDate ?></td>
    <td><?= $row['cheque_no'] ?? '-' ?></td>
    <td><?= $rowAcc ?></td>
    <td><?= number_format($row['amount'] ?? 0,2) ?></td>
    <td><?= number_format($row['balance'] ?? 0,2) ?></td>
    <td><?= $row['remarks'] ?? '-' ?></td>
</tr>
<?php
    }
}

if($count == 0){
    echo "<tr><td colspan='9'><b>No Transactions Found</b></td></tr>";
}
?>
</table>

<div style="text-align:center;">
    <button class="print" onclick="window.print()">🖨 Print</button>
    <button class="cancel" onclick="location.href='mini_st.php'">⬅ Back</button>
</div>

</div>
</body>
</html>
