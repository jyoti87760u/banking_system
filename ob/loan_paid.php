<?php
session_start();

if (!isset($_SESSION['username'])) {
    echo "Please click here to login: <a href='index.php'>Login Page</a>";
    exit;
}

include 'db_connect.php'; // $link should be mysqli connection

$cust = $_SESSION['username'];

// Fetch paid loans for this customer
$stmt = $link->prepare("SELECT * FROM loan_paid WHERE cust_id = ? ORDER BY status");
$stmt->bind_param("s", $cust);
$stmt->execute();
$result = $stmt->get_result();
?>

<html>
<head>
    <title>Loan Paid</title>
    <meta charset="UTF-8">
    <style>
        body { background-color: #eeeeee; font-family: Verdana, Arial, Helvetica, sans-serif; }
        .man_auth th { background-color:#5368a6; color: #FFFFFF; }
        .man_auth td { background-color: #7699Cc; }
        .man_auth { background-color: #9DACDF; border: 2px double #000033; width: 80%; margin: 10px auto; padding: 5px; font-size: 12px; }
        input.admin_add_items { color:#055; font-family:'trebuchet ms',helvetica,sans-serif; font-size:84%; font-weight:bolder; background-color:#fed; width:10%; border:1px solid #7699Cc; }
    </style>
</head>

<body>
<table cellspacing=0 cellpadding=5 width="100%" border=0>
<tr>
    <td width=1288 background="images/top.gif" height=10>
        <a href='loan2.php'><strong><font color=#000000 size=2>Home</font></strong></a>
    </td>
</tr>
<tr>
<td style="border-bottom: #e5e5e5 5px solid" width=738 bgcolor=#e5e5e5>
<div align="center">
    <table width="75%" border="0" cellpadding="2" cellspacing="1" class="man_auth">
        <tr>
            <th>Loan Id</th>
            <th>Instalment Date</th>
            <th>Pay Date</th>
            <th>Due Amount</th>
            <th>Installment Amount</th>
            <th>Balance</th>
        </tr>

        <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row['loan_id']; ?></td>
            <td><?php echo $row['insta_date']; ?></td>
            <td><?php echo $row['pay_date']; ?></td>
            <td><?php echo $row['due_amount']; ?></td>
            <td><?php echo $row['inst_amount']; ?></td>
            <td><?php echo $row['balance']; ?></td>
        </tr>
        <?php } ?>
    </table>

    <br><br>
    <input name="Submit2" type="button" class="admin_add_items" onClick="location.replace('./loan2.php')" value="<< Back">
</div>
</td>
</tr>
</table>
</body>
</html>
