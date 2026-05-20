<?php
session_start();
if(!isset($_SESSION['username'])) {
    echo "Please click here to login: <a href='index.php'>Login Page</a>";
    exit;
}

// Sample loans for demonstration
$loans = [
    [
        'loan_id' => 'L001',
        'loan_type' => 'Home Loan',
        'duration' => 120,
        'start_date' => '2025-01-01',
        'amount' => 5000000,
        'interest_rate' => 7.5,
        'monthly_inst' => 60000,
        'status' => 'Active',
        'next_payment_date' => '2025-10-15'
    ],
    [
        'loan_id' => 'L002',
        'loan_type' => 'Car Loan',
        'duration' => 60,
        'start_date' => '2024-06-01',
        'amount' => 800000,
        'interest_rate' => 8.0,
        'monthly_inst' => 16500,
        'status' => 'Active',
        'next_payment_date' => '2025-10-20'
    ]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Bank Loan Details</title>
<style>
body {
    background-color: #f4f6f9;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin: 0; padding: 0;
}
.header {
    background: linear-gradient(90deg, #003366, #0055a5);
    color: white;
    text-align: center;
    padding: 25px 0;
    font-size: 28px;
    font-weight: bold;
    box-shadow: 0px 3px 10px rgba(0,0,0,0.2);
}
.navbar {
    background-color: #0055a5;
    text-align: center;
    padding: 12px 0;
    box-shadow: 0px 2px 5px rgba(0,0,0,0.1);
}
.navbar a {
    color: white;
    text-decoration: none;
    margin: 0 18px;
    font-weight: bold;
    font-size: 15px;
    padding: 6px 12px;
    border-radius: 4px;
}
.navbar a:hover {
    background-color: #003366;
    transition: 0.3s;
}
.container {
    max-width: 1100px;
    margin: 40px auto;
    background-color: white;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0px 5px 20px rgba(0,0,0,0.15);
}
.man_auth {
    width: 100%;
    border-collapse: collapse;
    font-size: 14px;
}
.man_auth th {
    background: linear-gradient(90deg, #5368a6, #3a4e8c);
    color: #ffffff;
    padding: 12px;
    text-align: center;
    border: 1px solid #3a4e8c;
}
.man_auth td {
    padding: 12px;
    text-align: center;
    border: 1px solid #7699Cc;
    transition: background 0.3s;
}
.man_auth tr:nth-child(even) td {
    background-color: #a0b4d1;
}
.man_auth tr:hover td {
    background-color: #d2e0f0;
}
.status-active {
    background-color: #28a745;
    color: white;
    padding: 5px 10px;
    border-radius: 15px;
    font-weight: bold;
}
.status-closed {
    background-color: #dc3545;
    color: white;
    padding: 5px 10px;
    border-radius: 15px;
    font-weight: bold;
}
.back-button {
    margin-top: 25px;
    display: inline-block;
    padding: 12px 25px;
    background-color: #0055a5;
    color: white;
    text-decoration: none;
    border-radius: 8px;
    font-weight: bold;
    box-shadow: 0px 3px 8px rgba(0,0,0,0.2);
    transition: 0.3s;
}
.back-button:hover {
    background-color: #003366;
}
</style>
</head>
<body>

<div class="header">Bank Loan Details</div>
<div class="navbar">
    <a href="loan2.php">Home</a>
    <a href="emi.php?mode=admin">EMI</a>
    <a href="loan.php?mode=admin">Loan Request</a>
    <a href="loan_detail.php">Loan Detail</a>
</div>

<div class="container">
    <table class="man_auth">
        <tr>
            <th>Loan Id</th>
            <th>Loan Type</th>
            <th>Duration (Months)</th>
            <th>Start Date</th>
            <th>Amount</th>
            <th>Interest (%)</th>
            <th>Total Amount</th>
            <th>Monthly Payment</th>
            <th>Status</th>
            <th>Next Payment</th>
        </tr>
        <?php foreach($loans as $row): ?>
        <tr>
            <td><?php echo $row['loan_id']; ?></td>
            <td><?php echo $row['loan_type']; ?></td>
            <td><?php echo $row['duration']; ?></td>
            <td><?php echo $row['start_date']; ?></td>
            <td>₹<?php echo number_format($row['amount'],2); ?></td>
            <td><?php echo $row['interest_rate']; ?></td>
            <td>₹<?php echo number_format($row['amount'] + ($row['amount']*$row['interest_rate']/100),2); ?></td>
            <td>₹<?php echo number_format($row['monthly_inst'],2); ?></td>
            <td>
                <span class="status-<?php echo strtolower($row['status']); ?>">
                    <?php echo $row['status']; ?>
                </span>
            </td>
            <td><?php echo $row['next_payment_date']; ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <a href="loan2.php" class="back-button"><< Back</a>
</div>

</body>
</html>
