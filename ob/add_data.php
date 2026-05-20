<?php
session_start();
if(!isset($_SESSION['username'])){
    echo "Please click here to login <a href='index.php'>Login Page</a>";
    exit();
}

include 'db_connect.php'; // mysqli connection

// Get next customer ID and account number
$max = $link->query("SELECT MAX(custid) AS max_custid, MAX(acc_number) AS max_accnum FROM customer")->fetch_assoc();
$maxcustid = $max['max_custid'] ? $max['max_custid'] + 1 : 10001;
$maxaccnum = $max['max_accnum'] ? $max['max_accnum'] + 1 : 600001;

// Get account types and min balance
$acc_result = $link->query("SELECT acc_type, minbalance FROM accounts ORDER BY acc_type");

// Handle form submission
if(isset($_POST['Submit'])){
    $custid = $link->real_escape_string($_POST['custid']);
    $first_name = $link->real_escape_string($_POST['first_name']);
    $last_name = $link->real_escape_string($_POST['last_name']);
    $age = (int)$_POST['age'];
    $address = $link->real_escape_string($_POST['address']);
    $country = $link->real_escape_string($_POST['country']);
    $email = $link->real_escape_string($_POST['email']);
    $sex = $link->real_escape_string($_POST['sex']);
    $opendate = $link->real_escape_string($_POST['opendate']);
    $contact_number = $link->real_escape_string($_POST['contact_number']);
    $acc_number = $link->real_escape_string($_POST['acc_number']);
    $acc_type = $link->real_escape_string($_POST['acc_type']);

    $bal_query = $link->query("SELECT minbalance FROM accounts WHERE acc_type='$acc_type'");
    $balance = $bal_query->fetch_assoc()['minbalance'];

    $next_year = date("Y-m-d", strtotime("+1 year"));
    $link->query("INSERT INTO interest(acc_num, date, old_bal) VALUES('$acc_number', '$next_year', '$balance')");

    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        echo "<script>alert('Invalid Email Address!');</script>";
    } else {
        $stmt = $link->prepare("INSERT INTO customer 
            (custid, first_name, last_name, age, address, country, email, sex, contact_number, acc_number, balance, acc_type, opendate)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssissssssdss", $custid, $first_name, $last_name, $age, $address, $country, $email, $sex, $contact_number, $acc_number, $balance, $acc_type, $opendate);
        if($stmt->execute()){
            echo "<script>alert('Customer added successfully!'); window.location='add_data.php?mode=admin';</script>";
            exit();
        } else {
            echo "<script>alert('Error adding customer: ".$stmt->error."');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Create Customer</title>
<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #f4f7f8;
    margin: 0;
    padding: 0;
}
.container {
    max-width: 700px;
    margin: 50px auto;
    background: #fff;
    padding: 30px;
    border-radius: 8px;
    box-shadow: 0px 0px 15px rgba(0,0,0,0.1);
}
h2 {
    text-align: center;
    color: #333;
}
form {
    display: flex;
    flex-direction: column;
}
label {
    margin-top: 10px;
    font-weight: bold;
    color: #555;
}
input[type="text"], input[type="number"], input[type="email"], input[type="date"], select, textarea {
    padding: 10px;
    margin-top: 5px;
    border-radius: 5px;
    border: 1px solid #ccc;
    width: 100%;
    box-sizing: border-box;
}
textarea { resize: vertical; }
.radio-group {
    display: flex;
    gap: 20px;
    margin-top: 5px;
}
button {
    margin-top: 20px;
    padding: 12px;
    background: #5368a6;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}
button:hover {
    background: #3f538c;
}
.min-balance {
    margin-top: 5px;
    font-weight: bold;
    color: #006400;
}
</style>
</head>
<body>
<div class="container">
<h2>Create Customer</h2>
<form method="post" action="">
<label>Customer ID:</label>
<input type="text" name="custid" value="<?php echo $maxcustid; ?>" readonly>

<label>First Name:</label>
<input type="text" name="first_name" required>

<label>Last Name:</label>
<input type="text" name="last_name" required>

<label>Age:</label>
<input type="number" name="age" required>

<label>Address:</label>
<textarea name="address" rows="3" required></textarea>

<label>Country:</label>
<select name="country">
<option>INDIA</option>
<option>CHINA</option>
<option>USA</option>
<option>UK</option>
<option>MALAYSIA</option>
</select>

<label>Email:</label>
<input type="email" name="email" required>

<label>Sex:</label>
<div class="radio-group">
    <label><input type="radio" name="sex" value="Male" required> Male</label>
    <label><input type="radio" name="sex" value="Female"> Female</label>
</div>

<label>Open Date:</label>
<input type="date" name="opendate" value="<?php echo date('Y-m-d'); ?>" required>

<label>Contact Number:</label>
<input type="text" name="contact_number" required>

<label>Account Number:</label>
<input type="text" name="acc_number" value="<?php echo $maxaccnum; ?>" readonly>

<label>Account Type:</label>
<select name="acc_type" id="acc_type" required>
<?php
$accountData = [];
while($row = $acc_result->fetch_assoc()){
    $accountData[$row['acc_type']] = $row['minbalance'];
    echo "<option value='{$row['acc_type']}'>{$row['acc_type']}</option>";
}
?>
</select>
<div class="min-balance" id="min_balance">Minimum Balance: <?php echo reset($accountData); ?></div>

<button type="submit" name="Submit">Add Customer</button>
<button type="button" onclick="window.location='customer_accounts.php'">Cancel</button>
</form>
</div>

<script>
// Auto-update minimum balance display
const accountBalances = <?php echo json_encode($accountData); ?>;
const accSelect = document.getElementById('acc_type');
const minBalanceDiv = document.getElementById('min_balance');

accSelect.addEventListener('change', function() {
    const selected = this.value;
    minBalanceDiv.textContent = "Minimum Balance: " + accountBalances[selected];
});
</script>
</body>
</html>

