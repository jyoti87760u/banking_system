<?php
session_start();
if (!isset($_SESSION['username'])) {
    echo "Please click here to login: <a href='index.php'>Login Page</a>";
    exit;
}
include 'db_connect.php'; // $link = mysqli connection
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Loan Detail</title>
<style>
/* Your updated CSS */
body { font-family: 'Segoe UI', sans-serif; background: linear-gradient(to right,#e0eafc,#cfdef3); margin:0; padding:0;}
.header { background-color:#003366; color:white; text-align:center; padding:20px 0; font-size:26px; font-weight:bold; letter-spacing:1px;}
.navbar { background-color:#0055a5; text-align:center; padding:12px 0;}
.navbar a { color:white; text-decoration:none; padding:12px 25px; margin:0 5px; font-weight:bold; border-radius:5px;}
.navbar a:hover { background-color:#003366;}
.card { max-width:600px; margin:60px auto; padding:35px; background-color:#fff; border-radius:12px; text-align:center; box-shadow:0px 6px 20px rgba(0,0,0,0.25);}
.card h2 { color:#c0392b; font-size:22px; margin-bottom:25px; display:flex; align-items:center; justify-content:center; gap:10px;}
.card h2::before { content:"⚠️";}
.card a { display:inline-block; margin-top:20px; padding:12px 30px; background-color:#0055a5; color:white; text-decoration:none; border-radius:8px; font-weight:bold;}
.card a:hover { background-color:#003366; transform:scale(1.05);}
</style>
</head>
<body>

<div class="header">Loan Detail</div>

<div class="navbar">
    <a href="cust_data.php">Home</a>
    <a href="emi.php?mode=admin">EMI</a>
    <a href="loan.php?mode=admin">Loan Request</a>
    <a href="loan_detail.php">Loan Detail</a>
    <a href="loan_paid.php">Loan Paid</a>
</div>

<?php
$stmt = $link->prepare("SELECT * FROM rejected_information WHERE cust_id = ?");
$stmt->bind_param("s", $_SESSION['username']);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    $custid1 = $row['cust_id'];
    $dis = $row['description'] ?? 'Rejected';
    echo '<div class="card">';
    echo "<h2>$dis</h2>";
    echo "<a href='loan2.php?del=$custid1'>Acknowledge</a>";
    echo '</div>';
} else {
    echo '<div class="card">';
    echo "<h2>No Rejected Loans</h2>";
    echo "<a href='loan2.php'>Back to Dashboard</a>";
    echo '</div>';
}
?>

</body>
</html>
