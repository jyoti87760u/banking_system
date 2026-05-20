<?php
session_start();

if(!isset($_SESSION['username'])) {
    echo "Please click here to login <a href='index.php'>Login Page</a>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Loan EMI Calculator</title>
<style>
    /* Reset & basic styling */
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { 
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
        background: #f4f6f8; 
        color: #333;
    }

    /* Container */
    .container {
        max-width: 600px;
        margin: 40px auto;
        background: #fff;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 6px 18px rgba(0,0,0,0.1);
    }

    h2 {
        text-align: center;
        margin-bottom: 25px;
        color: #4a4a4a;
    }

    /* Form styling */
    form { display: flex; flex-direction: column; gap: 15px; }
    label { font-weight: bold; margin-bottom: 5px; display: block; }
    input[type="number"] {
        padding: 10px;
        border-radius: 6px;
        border: 1px solid #ccc;
        width: 100%;
        font-size: 16px;
    }
    input[type="submit"] {
        background-color: #4a90e2;
        color: #fff;
        border: none;
        padding: 12px;
        border-radius: 6px;
        font-size: 16px;
        cursor: pointer;
        transition: 0.3s;
    }
    input[type="submit"]:hover {
        background-color: #357ab7;
    }

    /* Results table */
    .results {
        margin-top: 30px;
        width: 100%;
        border-collapse: collapse;
    }
    .results th, .results td {
        padding: 12px;
        border: 1px solid #ddd;
        text-align: center;
    }
    .results th {
        background-color: #4a90e2;
        color: #fff;
        font-weight: bold;
    }
    .results td {
        background-color: #f7f9fc;
    }

    /* Responsive */
    @media(max-width: 640px){
        .container { margin: 20px; padding: 20px; }
        input[type="submit"] { width: 100%; }
    }
</style>
</head>
<body>

<div class="container">
    <h2>Loan EMI Calculator</h2>
    <form method="post" action="">
        <div>
            <label for="loan_amount">Loan Amount</label>
            <input type="number" name="loan_amount" id="loan_amount" step="0.01" required>
        </div>
        <div>
            <label for="interest">Interest Rate (%)</label>
            <input type="number" name="interest" id="interest" step="0.01" required>
        </div>
        <div>
            <label for="payment">Number of Payments</label>
            <input type="number" name="payment" id="payment" min="1" required>
        </div>
        <input type="submit" name="compute" value="Compute EMI">
    </form>

<?php
if(isset($_POST['compute'])) {
    $amount   = isset($_POST['loan_amount']) ? floatval($_POST['loan_amount']) : 0;
    $interest = isset($_POST['interest']) ? floatval($_POST['interest']) : 0;
    $payment  = isset($_POST['payment']) ? intval($_POST['payment']) : 1;

    $int      = $amount * $interest / 100;
    $int1     = $int * $payment;
    $total    = $amount + $int1;
    $monthly  = $total / $payment;
?>
    <table class="results">
        <tr>
            <th>Amount</th>
            <td><?php echo number_format($amount, 2); ?></td>
        </tr>
        <tr>
            <th>Interest (%)</th>
            <td><?php echo number_format($interest, 2); ?></td>
        </tr>
        <tr>
            <th>Number of Payments</th>
            <td><?php echo $payment; ?></td>
        </tr>
        <tr>
            <th>Total Amount (Principal + Interest)</th>
            <td><?php echo number_format($total, 2); ?></td>
        </tr>
        <tr>
            <th>Monthly Payment</th>
            <td><?php echo number_format($monthly, 2); ?></td>
        </tr>
    </table>
<?php
}
?>
</div>

</body>
</html>

