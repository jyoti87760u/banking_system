<?php
session_start();
if(!isset($_SESSION['username'])) {
    echo "Please click here to login <a href='index.php'>Login Page</a>";
    exit();
}

include 'db_connect.php';

$message = "";

// Fetch all users for "To" dropdown except current user
$cust_stmt = $link->prepare("SELECT user_name FROM login WHERE user_name != ?");
$cust_stmt->bind_param("s", $_SESSION['username']);
$cust_stmt->execute();
$cust_result = $cust_stmt->get_result();

// Handle form submission
if(isset($_POST['submit'])) {
    $to = $_POST['to'];
    $from = $_SESSION['username'];
    $subject = trim($_POST['subject']);
    $complaint = trim($_POST['complaint']);

    if($subject == "") {
        $message = "Subject cannot be empty.";
    } elseif($complaint == "") {
        $message = "Message cannot be empty.";
    } else {
        $slno_result = $link->query("SELECT MAX(slno) AS max_slno FROM complaint");
        $row = $slno_result->fetch_assoc();
        $slno = $row['max_slno'] ? $row['max_slno'] + 1 : 1;

        $stmt = $link->prepare("INSERT INTO complaint (slno, comp_to, comp_from, subject, complaint, comp_date) VALUES (?, ?, ?, ?, ?, NOW())");
        $stmt->bind_param("issss", $slno, $to, $from, $subject, $complaint);
        if($stmt->execute()) {
            $message = "Message sent successfully.";
        } else {
            $message = "Failed to send message.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Send Message</title>
<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #f5f5f5;
        margin: 0;
        padding: 0;
    }
    .container {
        max-width: 550px;
        margin: 50px auto;
        padding: 25px 30px;
        background: #ffffff;
        border-radius: 10px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }
    h2 {
        text-align: center;
        color: #333;
        margin-bottom: 25px;
    }
    label {
        display: block;
        font-weight: 600;
        margin-top: 15px;
        color: #555;
    }
    select, input[type="text"], textarea {
        width: 100%;
        padding: 10px 12px;
        margin-top: 5px;
        border-radius: 6px;
        border: 1px solid #ccc;
        font-size: 14px;
        outline: none;
        transition: 0.3s;
    }
    select:focus, input[type="text"]:focus, textarea:focus {
        border-color: #5368a6;
        box-shadow: 0 0 5px rgba(83,104,166,0.4);
    }
    textarea { resize: vertical; }
    .btn-group {
        text-align: center;
        margin-top: 20px;
    }
    .btn {
        padding: 10px 20px;
        margin: 0 8px;
        border: none;
        border-radius: 6px;
        font-weight: bold;
        cursor: pointer;
        transition: 0.3s;
    }
    .btn-send {
        background-color: #5368a6;
        color: #fff;
    }
    .btn-send:hover {
        background-color: #3d4f8c;
    }
    .btn-clear {
        background-color: #f0f0f0;
        color: #333;
    }
    .btn-clear:hover {
        background-color: #dcdcdc;
    }
    .message {
        text-align: center;
        margin-bottom: 15px;
        font-weight: 600;
        color: #336633;
    }
</style>
</head>
<body>
<div class="container">
    <h2>Send Message</h2>
    <?php if($message != ""): ?>
        <div class="message"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>
    <form method="post">
        <label>To:</label>
        <select name="to" required>
            <?php while($row = $cust_result->fetch_assoc()): ?>
                <option value="<?php echo $row['user_name']; ?>"><?php echo $row['user_name']; ?></option>
            <?php endwhile; ?>
        </select>

        <label>From:</label>
        <input type="text" value="<?php echo $_SESSION['username']; ?>" readonly>

        <label>Subject:</label>
        <input type="text" name="subject" required>

        <label>Message:</label>
        <textarea name="complaint" rows="6" required></textarea>

        <div class="btn-group">
            <input type="submit" name="submit" value="Send" class="btn btn-send">
            <input type="reset" value="Clear" class="btn btn-clear">
        </div>
    </form>
</div>
</body>
</html>


