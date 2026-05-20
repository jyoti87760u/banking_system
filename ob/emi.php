<?php
session_start();

if(isset($_SESSION['username']))
{
?>
<html>
<head>
<title>Admin Home</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<style type="text/css">
body {
    font-family: Verdana, Arial, Helvetica, sans-serif;
    background-color: #f0f2f5;
    margin: 0;
    padding: 0;
}

.container {
    width: 500px;
    margin: 50px auto;
    background: #fff;
    padding: 25px 30px;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

h2 {
    text-align: center;
    color: #4a4a4a;
    margin-bottom: 25px;
}

form label {
    display: block;
    font-weight: bold;
    margin-bottom: 5px;
    margin-top: 15px;
}

form input[type="text"], form input[type="number"] {
    width: 100%;
    padding: 10px;
    border-radius: 6px;
    border: 1px solid #ccc;
    font-size: 16px;
}

form .buttons {
    margin-top: 20px;
    display: flex;
    justify-content: space-between;
}

form input[type="submit"], form input[type="reset"] {
    width: 48%;
    padding: 10px;
    font-weight: bold;
    font-size: 16px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.3s ease;
}

form input[type="submit"] {
    background-color: #4a90e2;
    color: white;
}

form input[type="submit"]:hover {
    background-color: #357ab7;
}

form input[type="reset"] {
    background-color: #f44336;
    color: white;
}

form input[type="reset"]:hover {
    background-color: #c62828;
}

.results {
    margin-top: 30px;
    width: 100%;
    border-collapse: collapse;
    font-size: 16px;
}

.results th, .results td {
    border: 1px solid #ddd;
    padding: 10px;
    text-align: center;
}

.results th {
    background-color: #4a90e2;
    color: #fff;
}

.results td {
    background-color: #f7f9fc;
}
</style>
</head>
<body>
<div class="container">
<h2>EMI Calculator</h2>
<form action="loan1.php" method="post">
<label for="loan_amount">Loan Amount</label>
<input name="loan_amount" type="number" step="0.01" required>

<label for="interst">Interest Rate (%)</label>
<input name="interst" type="number" step="0.01" required>

<label for="payment">Number Of Payments</label>
<input name="payment" type="number" min="1" required>

<div class="buttons">
<input name="compute" type="submit" value="Compute">
<input name="reset" type="reset" value="Reset">
</div>
</form>

<?php
if(isset($_POST['compute'])) {
    $amount = isset($_POST['loan_amount']) ? $_POST['loan_amount'] : 0;
    $interest = isset($_POST['interst']) ? $_POST['interst'] : 0;
    $payment = isset($_POST['payment']) ? $_POST['payment'] : 1;

    $int = $amount * $interest / 100;
    $int1 = $int * $payment;
    $total = $amount + $int1;
    $monthly = $total / $payment;
?>
<table class="results">
<tr><th>Amount</th><td><?php echo number_format($amount,2); ?></td></tr>
<tr><th>Interest (%)</th><td><?php echo number_format($interest,2); ?></td></tr>
<tr><th>Number of Payments</th><td><?php echo $payment; ?></td></tr>
<tr><th>Total Amount (Principal + Interest)</th><td><?php echo number_format($total,2); ?></td></tr>
<tr><th>Monthly Payment</th><td><?php echo number_format($monthly,2); ?></td></tr>
</table>
<?php } ?>
</div>
</body>
</html>
<?php
}
else
{
echo "Please click here to login " . "<a href=index.php>Login Page</a>";
}
?>
