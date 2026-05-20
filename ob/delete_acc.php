<?php
session_start();

if(!isset($_SESSION['username'])){
    echo "Please click here to login <a href='index.php'>Login Page</a>";
    exit();
}

include 'db_connect.php'; // mysqli connection $link

$message = '';

if(isset($_POST['Submit'])){
    $custid = $_POST['custid'];
    $pass = $_POST['pass'];
    $cpass = $_POST['cpass'];
    $authtype = $_POST['authtype'];
    $qns = $_POST['questions'];
    $ans = $_POST['answer'];

    // Basic validation
    if(empty($pass) || empty($cpass) || $authtype==" " || $qns==" " || empty($ans)){
        $message = "All fields are required.";
    } elseif($pass !== $cpass){
        $message = "Passwords do not match.";
    } else {
        // Fetch user details
        $stmt = mysqli_prepare($link, "SELECT user_password, user_type, question, ans FROM login WHERE user_name=?");
        mysqli_stmt_bind_param($stmt, "s", $custid);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        mysqli_stmt_bind_result($stmt, $db_pass, $db_type, $db_question, $db_ans);

        if(mysqli_stmt_fetch($stmt)){
            // Verify password, question, and user type
            if($pass !== $db_pass){
                $message = "Wrong password.";
            } elseif($authtype != $db_type){
                $message = "Wrong user type.";
            } elseif($qns != $db_question || $ans != $db_ans){
                $message = "Secret question or answer does not match.";
            } else {
                // Delete user
                $del_stmt = mysqli_prepare($link, "DELETE FROM login WHERE user_name=?");
                mysqli_stmt_bind_param($del_stmt, "s", $custid);
                if(mysqli_stmt_execute($del_stmt)){
                    $message = "<span style='color:green;'>User deleted successfully.</span>";
                } else {
                    $message = "<span style='color:red;'>Failed to delete user.</span>";
                }
                mysqli_stmt_close($del_stmt);
            }
        } else {
            $message = "User not found.";
        }
        mysqli_stmt_close($stmt);
    }
}

// Fetch customer IDs for dropdown
$cust_result = mysqli_query($link, "SELECT custid FROM customer ORDER BY custid");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Delete User Account</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2>Delete User Account</h2>

    <?php if($message) echo "<div class='mb-3'>$message</div>"; ?>

    <form method="post" class="border p-4 bg-white shadow rounded">

        <div class="mb-3">
            <label for="custid" class="form-label">Customer ID</label>
            <select name="custid" id="custid" class="form-select" required>
                <option value="">Select Customer ID</option>
                <?php while($row = mysqli_fetch_assoc($cust_result)){ ?>
                    <option value="<?= htmlspecialchars($row['custid']) ?>"><?= htmlspecialchars($row['custid']) ?></option>
                <?php } ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="pass" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Confirm Password</label>
            <input type="password" name="cpass" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Secret Question</label>
            <select name="questions" class="form-select" required>
                <option value=" ">Please select a question</option>
                <option value="What is you meet your spouse ?">What is you meet your spouse ?</option>
                <option value="What was the name of your first school ?">What was the name of your first school ?</option>
                <option value="What was your childhood hero ?">What was your childhood hero ?</option>
                <option value="What is your fevorite pastime ?">What is your fevorite pastime ?</option>
                <option value="What is your fevorite sports team ?">What is your fevorite sports team ?</option>
                <option value="What is your fathers middle name ?">What is your fathers middle name ?</option>
                <option value="What was your high school mascot ?">What was your high school mascot ?</option>
                <option value="What make was your first Car or Bike ?">What make was your first Car or Bike ?</option>
                <option value="What is your Pets name ?">What is your Pets name ?</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Answer</label>
            <input type="text" name="answer" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">User Type</label>
            <select name="authtype" class="form-select" required>
                <option value=" ">Select</option>
                <option value="Teller">Teller</option>
                <option value="Customer">Customer</option>
            </select>
        </div>

        <button type="submit" name="Submit" class="btn btn-danger">Delete User</button>
        <a href="crt_users.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

</body>
</html>
