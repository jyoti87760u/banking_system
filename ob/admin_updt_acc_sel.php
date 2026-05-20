<?php
session_start();
if (!isset($_SESSION['username'])) {
    echo "Please click here to login <a href='index.php'>Login Page</a>";
    exit;
}

include 'db_connect.php'; // must create $link as mysqli connection

$acc_type = $_POST['acc_type'] ?? '';

/* Adjust this if your column name is different in the accounts table */
$minCol = 'minbalance'; // <-- change this to 'min_bal' or 'min_balance' if your DB uses that

// Prepare & execute
$stmt = mysqli_prepare($link, "SELECT acc_type, $minCol FROM accounts WHERE acc_type = ?");
if (!$stmt) {
    die("Prepare failed: " . mysqli_error($link));
}
mysqli_stmt_bind_param($stmt, "s", $acc_type);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$row = $result ? mysqli_fetch_assoc($result) : null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Update Account Details | Admin Panel</title>
<style>
body { font-family: "Segoe UI", Arial, sans-serif; background:#f5f7fb; margin:0; padding:0; }
header { background:#003366; color:#fff; padding:15px 30px; font-size:20px; font-weight:bold; }
header a { color:#fff; text-decoration:none; float:right; }
.container { width:50%; background:#fff; margin:60px auto; border-radius:10px; padding:40px; box-shadow:0 4px 10px rgba(0,0,0,0.1); }
h2 { text-align:center; color:#003366; margin-bottom:20px; }
label { font-weight:bold; color:#003366; display:block; margin-bottom:6px; }
input[type="text"] { width:100%; padding:10px; border-radius:6px; border:1px solid #ccc; font-size:15px; margin-bottom:20px; }
button { background:#003366; color:#fff; border:none; padding:10px 18px; border-radius:6px; font-size:16px; cursor:pointer; }
button:hover { background:#00509e; }
.btn-secondary { background:#aaa; }
.btn-secondary:hover { background:#888; }
.notice { text-align:center; padding:12px; border-radius:6px; margin-bottom:20px; }
.notice.error { background:#fde8e8; color:#b10000; border:1px solid #f5a4a4; }
.notice.info { background:#eef6ff; color:#0b5ed7; border:1px solid #bcd9ff; }
.footer { text-align:center; color:#777; margin-top:40px; }
</style>
</head>
<body>
<header>
  🏦 Bank Admin Portal — Update Account
  <a href="admin_data.php">🏠 Home</a>
</header>

<div class="container">
  <h2>Update Account Details</h2>

<?php
if (!$row) {
    // No record found — show friendly message
    echo '<div class="notice info">No account found for the selected type: <strong>' . htmlspecialchars($acc_type) . '</strong></div>';
    echo '<div style="text-align:center"><button class="btn-secondary" onclick="window.location.href=\'admin_updt_acc.php\'">← Back</button></div>';
} else {
    // Safely extract the minimum balance key (in case different column name)
    if (isset($row[$minCol])) {
        $minbal_val = $row[$minCol];
    } else {
        // Fallback: try some common alternate names
        if (isset($row['min_bal'])) $minbal_val = $row['min_bal'];
        elseif (isset($row['min_balance'])) $minbal_val = $row['min_balance'];
        else $minbal_val = ''; // unknown column - leave blank
    }

    $acc_type_val = htmlspecialchars($row['acc_type']);
    $minbal_val_s = htmlspecialchars($minbal_val);
    ?>

  <form name="Form1" method="post" action="admin_updt_acc_data.php">
    <label for="acc_type">Account Type:</label>
    <input type="text" id="acc_type" name="acc_type" value="<?php echo $acc_type_val; ?>" readonly>

    <label for="minbal">Minimum Balance (₹):</label>
    <input type="text" id="minbal" name="minbal" value="<?php echo $minbal_val_s; ?>" required>

    <input type="hidden" name="actype" value="<?php echo htmlspecialchars($acc_type); ?>">

    <div style="text-align:center">
      <button type="submit" name="Submit">💾 Update</button>
      <button type="button" class="btn-secondary" onclick="window.location.href='admin_updt_acc.php'">⬅ Back</button>
    </div>
  </form>

<?php } // end if row exists ?>

</div>

<div class="footer">© 2025 Online Banking System | Admin Panel</div>
</body>
</html>
<?php
// always free results + close stmt
if (isset($stmt) && $stmt) mysqli_stmt_close($stmt);
?>

