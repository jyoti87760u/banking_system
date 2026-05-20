<?php
session_start();

if (!isset($_SESSION['username'])) {
    echo "Please click here to login <a href='index.php'>Login Page</a>";
    exit;
}

include 'db_connect.php'; // $link should be a mysqli connection

$cust1 = $_SESSION['username'];

// Fetch loan accept details
$stmt = $link->prepare("SELECT * FROM loan_accept WHERE cust_id = ?");
$stmt->bind_param("s", $cust1);
$stmt->execute();
$loanid1 = $stmt->get_result();

// Check if any loan exists
$stmt2 = $link->prepare("SELECT COUNT(*) FROM loan_accept WHERE cust_id = ?");
$stmt2->bind_param("s", $cust1);
$stmt2->execute();
$count_result = $stmt2->get_result();
$find = $count_result->fetch_row()[0];

if ($find == 0) {
    echo "Loan is not found";
    exit;
}

// Get max status from loan_paid
$stmt3 = $link->prepare("SELECT MAX(status) FROM loan_paid WHERE cust_id = ?");
$stmt3->bind_param("s", $cust1);
$stmt3->execute();
$max_status_result = $stmt3->get_result();
$max_status = $max_status_result->fetch_row()[0];

// Fetch installment date and monthly installment
$stmt4 = $link->prepare("SELECT insta_date, monthly_inst FROM loan_paid lp
                        JOIN loan_accept la ON lp.cust_id = la.cust_id
                        WHERE lp.cust_id = ? AND lp.status = ?");
$stmt4->bind_param("si", $cust1, $max_status);
$stmt4->execute();
$row = $stmt4->get_result()->fetch_assoc();

$insta_date = $row['insta_date'] ?? '';
$monthly_inst = $row['monthly_inst'] ?? '';

?>

<html>
<head>
    <title>Loan Payment</title>
    <style>
        body { background-color: #eeeeee; font-family: Verdana, Arial, Helvetica, sans-serif; }
        input.admin_add_items { color:#055; font-family:'trebuchet ms'; font-size:84%; font-weight:bolder; background-color:#fed; width:10%; border:1px solid #7699Cc; }
        table { margin: 20px; }
    </style>
</head>
<body>
<table>
<tr>
    <td><b>Loan Id:</b></td>
    <td>
        <?php
        $loanid1->data_seek(0);
        $loan_row = $loanid1->fetch_assoc();
        echo $loan_row['loan_id'] ?? '';
        ?>
    </td>
</tr>
<tr>
    <td><b>Loan Type:</b></td>
    <td><?php echo $loan_row['loan_type'] ?? ''; ?></td>
</tr>
<tr>
    <td><b>Installment Date:</b></td>
    <td><?php echo $insta_date; ?></td>
</tr>
<tr>
    <td><b>Amount:</b></td>
    <td><?php echo $monthly_inst; ?></td>
</tr>
</table>

<form method="post" action="loan_payment_process.php">
    <input type="submit" name="submit" class="admin_add_items" value="Send">
    <input type="button" class="admin_add_items" onclick="location.replace('./loan2.php')" value="Cancel">
</form>
</body>
</html>
