<?php
session_start();
if(!isset($_SESSION['username'])) {
    echo "Please click here to login <a href='index.php'>Login Page</a>";
    exit();
}

include 'db_connect.php';

$curdate = date("Y-m-d");
if(isset($_POST['Submit'])) {
    $curdate = $_POST['date'];
}

/* ======================
   FETCH ALL TRANSACTIONS
   ====================== */
$stmt = $link->prepare("SELECT * FROM transactions");
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
<title>Transaction Report</title>
<style>
body{
    margin:0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(to right, #e3f2fd, #bbdefb);
}
.header{
    background: linear-gradient(90deg,#0d47a1,#1976d2);
    color:#fff;
    padding:18px;
    text-align:center;
    font-size:24px;
    font-weight:bold;
}
.container{
    width:95%;
    max-width:1200px;
    margin:30px auto;
    background:#ffffff;
    padding:25px;
    border-radius:15px;
    box-shadow:0 10px 30px rgba(0,0,0,0.15);
}
.form-box{
    text-align:center;
    margin-bottom:25px;
}
.form-box input[type="date"]{
    padding:8px;
    border-radius:6px;
    border:1px solid #1976d2;
}
.btn{
    padding:8px 16px;
    background:#1976d2;
    color:#fff;
    border:none;
    border-radius:6px;
    font-weight:bold;
    cursor:pointer;
}
.btn:hover{ background:#0d47a1; }

table{
    width:100%;
    border-collapse:collapse;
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

.actions{
    text-align:center;
    margin-top:20px;
}
</style>
</head>

<body>

<div class="header">
    DAILY TRANSACTION REPORT
</div>

<div class="container">

<div class="form-box">
<form method="post">
    <b>Select Date:</b>
    <input type="date" name="date" value="<?php echo $curdate; ?>">
    <input type="submit" name="Submit" value="Fetch" class="btn">
</form>
</div>

<table>
<tr>
    <th>Txn ID</th>
    <th>Type</th>
    <th>Method</th>
    <th>Date</th>
    <th>Cheque No</th>
    <th>Account No</th>
    <th>Amount (₹)</th>
    <th>Remarks</th>
</tr>

<?php
$found = false;
while($row = $result->fetch_assoc()){

    /* DATE FIELD DETECTION */
    $rowDate = $row['trans_date'] ?? $row['date'] ?? $row['tran_date'] ?? '';

    if($rowDate == $curdate){
        $found = true;
?>
<tr>
    <td><?= $row['trans_id'] ?? $row['txn_id'] ?? '-' ?></td>
    <td><?= $row['trans_type'] ?? $row['type'] ?? '-' ?></td>
    <td><?= $row['trans_method'] ?? $row['method'] ?? '-' ?></td>
    <td><?= $rowDate ?></td>
    <td><?= $row['cheque_no'] ?? '-' ?></td>
    <td><?= $row['account_no'] ?? '-' ?></td>
    <td><?= number_format($row['amount'] ?? 0,2) ?></td>
    <td><?= $row['remarks'] ?? '-' ?></td>
</tr>
<?php
    }
}

if(!$found){
    echo "<tr><td colspan='8'><b>No Transactions Found</b></td></tr>";
}
?>

</table>

<div class="actions">
    <button onclick="window.print()" class="btn">🖨 Print</button>
    <button onclick="location.href='admin_data.php'" class="btn">❌ Cancel</button>
</div>

</div>
</body>
</html>

