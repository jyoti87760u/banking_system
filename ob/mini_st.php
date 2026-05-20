<?php
session_start();
include 'db_connect.php'; // defines $link

if(!isset($_SESSION['username'])) {
    echo "Please click here to login <a href='index.php'>Login Page</a>";
    exit();
}

// Fetch account numbers
$accounts = mysqli_query($link, "SELECT acc_number FROM customer ORDER BY acc_number ASC");
if(!$accounts){
    die("Query failed: " . mysqli_error($link));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Mini Statement</title>
<style>
body { font-family: Arial, sans-serif; background-color: #f5f5f5; margin:0; padding:0; }
.container { max-width: 600px; margin:50px auto; background:#fff; border-radius:10px; padding:30px; box-shadow:0 0 15px rgba(0,0,0,0.2); }
h2 { text-align:center; color:#333; }
label { display:block; margin-bottom:10px; font-weight:bold; color:#555; }
select, input[type="submit"], input[type="button"] { padding:8px 12px; font-size:14px; border-radius:5px; border:1px solid #999; margin-bottom:20px; width:100%; }
input[type="submit"] { background-color:#4CAF50; color:white; border:none; cursor:pointer; }
input[type="submit"]:hover { background-color:#45a049; }
input[type="button"] { background-color:#f44336; color:white; border:none; cursor:pointer; }
input[type="button"]:hover { background-color:#d32f2f; }
</style>
</head>
<body>

<div class="container">
    <h2>Generate Mini Statement</h2>
    <form method="post" action="mini_st_data.php?mode=<?php echo htmlspecialchars(isset($_GET['mode']) ? $_GET['mode'] : 'cust'); ?>">
        <label for="acc">Select Account Number:</label>
        <select name="acc" id="acc" required>
            <?php
            while($row = mysqli_fetch_assoc($accounts)) {
                echo "<option value='".htmlspecialchars($row['acc_number'])."'>".htmlspecialchars($row['acc_number'])."</option>";
            }
            ?>
        </select>
        <input type="submit" name="Submit" value="Generate Mini Statement">
        <input type="button" value="Cancel" onclick="window.location.href='admin_data.php'">
    </form>
</div>

</body>
</html>


