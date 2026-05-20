<?php
session_start();

if (!isset($_SESSION['username'])) {
    echo "Please click here to login <a href='index.php'>Login Page</a>";
    exit;
}

include 'db_connect.php';

$customer1 = "Teller";
$cust_result = $link->query("SELECT user_name FROM login WHERE user_type='$customer1'");

// Handle form submission
if (isset($_POST['submit'])) {
    $to = ucwords($_POST['to']);
    $from = $_SESSION['username'];
    $subject = ucwords($_POST['subject']);
    $complaint = ucwords($_POST['complaint']);
    $comp_date = date("Y-m-d");

    if (empty($subject)) {
        $error = "Subject must not be empty...";
    } elseif (empty($complaint)) {
        $error = "Message must not be empty...";
    } else {
        $slno_result = $link->query("SELECT MAX(slno) AS max_sl FROM complaint");
        $row = $slno_result->fetch_assoc();
        $msgno = $row['max_sl'] ? $row['max_sl'] + 1 : 1;

        $stmt = $link->prepare("INSERT INTO complaint(slno, comp_to, comp_from, subject, complaint, comp_date) VALUES (?, ?, ?, ?, ?, NOW())");
        $stmt->bind_param("issss", $msgno, $to, $from, $subject, $complaint);

        if ($stmt->execute()) {
            $success = "Message Sent Successfully!";
        } else {
            $error = "Message Not Sent: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Send Complaint</title>
<style>
body {
    background-color: #f0f2f5;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin: 0; padding: 0;
}
.header {
    background-color: #003366;
    color: white;
    text-align: center;
    padding: 20px 0;
    font-size: 26px;
    font-weight: bold;
    letter-spacing: 1px;
}
.container {
    max-width: 700px;
    margin: 40px auto;
    background-color: white;
    padding: 30px 40px;
    border-radius: 12px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.2);
}
label {
    font-weight: bold;
    margin-bottom: 5px;
    display: block;
}
input[type=text], textarea, select {
    width: 100%;
    padding: 10px 12px;
    margin-bottom: 20px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 14px;
    font-family: inherit;
    box-sizing: border-box;
}
textarea { resize: vertical; }
button, .admin_add_items {
    padding: 12px 25px;
    background-color: #0055a5;
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-weight: bold;
    margin-right: 10px;
    transition: 0.3s;
}
button:hover, .admin_add_items:hover {
    background-color: #003366;
}
.notice {
    text-align: center;
    padding: 10px;
    margin-bottom: 20px;
    border-radius: 6px;
}
.notice.success { background-color: #d4edda; color: #155724; }
.notice.error { background-color: #f8d7da; color: #721c24; }
.back-link {
    display: inline-block;
    margin-top: 20px;
    text-decoration: none;
    font-weight: bold;
    color: #0055a5;
}
.back-link:hover { color: #003366; }
</style>
</head>
<body>

<div class="header">Send Complaint</div>

<div class="container">

<?php if(isset($error)): ?>
    <div class="notice error"><?php echo $error; ?></div>
<?php elseif(isset($success)): ?>
    <div class="notice success"><?php echo $success; ?></div>
<?php endif; ?>

<form method="post" action="">
    <label for="to">To:</label>
    <select name="to" id="to">
        <option>Administrator</option>
        <?php while ($custid = $cust_result->fetch_assoc()): ?>
            <option><?php echo htmlspecialchars($custid['user_name']); ?></option>
        <?php endwhile; ?>
    </select>

    <label>From:</label>
    <input type="text" value="<?php echo $_SESSION['username']; ?>" disabled>

    <label for="subject">Subject:</label>
    <input type="text" name="subject" id="subject">

    <label for="complaint">Message:</label>
    <textarea name="complaint" id="complaint" rows="8"></textarea>

    <div style="text-align:center;">
        <button type="submit" name="submit">Send</button>
        <button type="reset">Clear</button>
    </div>
</form>

<a href="cust_data.php" class="back-link">&laquo; Back to Home</a>
</div>

</body>
</html>
