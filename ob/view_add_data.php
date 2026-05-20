<?php
session_start();
if(!isset($_SESSION['username'])){
    echo "Please click here to login <a href='index.php'>Login Page</a>";
    exit();
}

include 'db_connect.php'; // mysqli connection

$today = date("Y-m-d H:i:s");

// Get next customer ID and account number
$max = $link->query("SELECT MAX(custid) AS max_custid, MAX(acc_number) AS max_accnum FROM customer")->fetch_assoc();
$maxcustid = $max['max_custid'] ? $max['max_custid'] + 1 : 10001;
$maxaccnum = $max['max_accnum'] ? $max['max_accnum'] + 1 : 600001;

// Get account types
$acc_result = $link->query("SELECT acc_type FROM accounts ORDER BY acc_type");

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

    // Get minimum balance for selected account type
    $bal_query = $link->query("SELECT minbalance FROM accounts WHERE acc_type='$acc_type'");
    $balance = $bal_query->fetch_assoc()['minbalance'];

    // Insert into interest table
    $next_year = date("Y-m-d", strtotime("+1 year"));
    $link->query("INSERT INTO interest(acc_num, date, old_bal) VALUES('$acc_number', '$next_year', '$balance')");

    // Validate email
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        echo "Invalid Email Address!";
        exit();
    }

    // Insert into customer table
    $stmt = $link->prepare("INSERT INTO customer 
        (custid, first_name, last_name, age, address, country, email, sex, contact_number, acc_number, balance, acc_type, opendate)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssissssssdss", $custid, $first_name, $last_name, $age, $address, $country, $email, $sex, $contact_number, $acc_number, $balance, $acc_type, $opendate);
    
    if($stmt->execute()){
        echo "Customer added successfully. <a href='add_data.php?mode=admin'>Add another</a>";
        exit();
    } else {
        echo "Error adding customer: ".$stmt->error;
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Customer Details Entry Form</title>
<style>
body { background-color: #eeeeee; font-family: Verdana, sans-serif; }
.firstalt { background-color:#e7ebef; padding:8px; }
.secondalt { background-color:#d6dbde; padding:8px; }
.sectionhead { background-color:#858fbf; color:#fff; font-weight:bold; padding:8px; text-align:center; }
input.admin_add_items { padding:8px 16px; background:#fed; font-weight:bold; border:1px solid #7699Cc; cursor:pointer; }
</style>
</head>
<body>
<form name="Form1" method="post" action="">
<table align="center" border="0" cellpadding="5" cellspacing="0">
<tr><td class="sectionhead" colspan="2">Enter Customer Details</td></tr>
<tr><td class="firstalt">Customer Id:</td>
<td class="firstalt"><input name="custid" type="text" value="<?php echo $maxcustid; ?>" readonly></td></tr>

<tr><td class="secondalt">First Name:</td>
<td class="secondalt"><input name="first_name" type="text" required></td></tr>

<tr><td class="firstalt">Last Name:</td>
<td class="firstalt"><input name="last_name" type="text" required></td></tr>

<tr><td class="secondalt">Age:</td>
<td class="secondalt"><input name="age" type="number" required></td></tr>

<tr><td class="firstalt">Address:</td>
<td class="firstalt"><textarea name="address" rows="3" cols="30" required></textarea></td></tr>

<tr><td class="secondalt">Country:</td>
<td class="secondalt">
<select name="country">
<option>INDIA</option>
<option>CHINA</option>
<option>USA</option>
<option>UK</option>
<option>MALAYSIA</option>
</select></td></tr>

<tr><td class="firstalt">Email:</td>
<td class="firstalt"><input name="email" type="email" required></td></tr>

<tr><td class="secondalt">Sex:</td>
<td class="secondalt">
<input type="radio" name="sex" value="Male" required> Male
<input type="radio" name="sex" value="Female"> Female
</td></tr>

<tr><td class="firstalt">Open Date:</td>
<td class="firstalt"><input name="opendate" type="date" value="<?php echo date('Y-m-d'); ?>" required></td></tr>

<tr><td class="secondalt">Contact Number:</td>
<td class="secondalt"><input name="contact_number" type="text" required></td></tr>

<tr><td class="firstalt">Account Number:</td>
<td class="firstalt"><input name="acc_number" type="text" value="<?php echo $maxaccnum; ?>" readonly></td></tr>

<tr><td class="secondalt">Account Type:</td>
<td class="secondalt">
<select name="acc_type" required>
<?php while($row = $acc_result->fetch_assoc()){ ?>
<option><?php echo $row['acc_type']; ?></option>
<?php } ?>
</select>
</td></tr>

<tr><td colspan="2" align="center">
<input type="submit" name="Submit" class="admin_add_items" value="Add">
<input type="button" class="admin_add_items" value="Cancel" onclick="window.location.href='customer_accounts.php'">
</td></tr>
</table>
</form>
</body>
</html>
