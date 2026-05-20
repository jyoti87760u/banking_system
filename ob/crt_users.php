<?php
session_start();

if(!isset($_SESSION['username'])){
    echo "Please click here to login <a href='index.php'>Login Page</a>";
    exit();
}

include 'db_connect.php'; // $link should be defined here

// Handle form submission
$message = '';
if(isset($_POST['Submit'])){
    $custid = $_POST['custid'];
    $pass = $_POST['pass'];
    $cpass = $_POST['cpass'];
    $authtype = $_POST['authtype'];
    $qns = $_POST['questions'];
    $ans = $_POST['answer'];

    // Validation
    if(empty($custid) || empty($pass) || empty($cpass) || $authtype==" " || $qns==" " || empty($ans)){
        $message = "All fields are required.";
    } elseif($pass !== $cpass){
        $message = "Passwords do not match.";
    } else {
        // Hash password
        $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);

        // Prepared statement
        $stmt = mysqli_prepare($link, "INSERT INTO login (user_name, user_password, user_type, question, ans) VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sssss", $custid, $hashed_pass, $authtype, $qns, $ans);
        if(mysqli_stmt_execute($stmt)){
            $message = "<span style='color:green;'>User added successfully.</span>";
        } else {
            $message = "<span style='color:red;'>Error: Record might already exist or database error.</span>";
        }
        mysqli_stmt_close($stmt);
    }
}

// Fetch customers for dropdown
$cust = mysqli_query($link, "SELECT custid FROM customer ORDER BY custid");

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Create Users</title>
<!-- Bootstrap CDN for nice styling -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<script>
// Simple client-side validation
function validateForm(){
    let pass = document.forms["userForm"]["pass"].value;
    let cpass = document.forms["userForm"]["cpass"].value;
    if(pass !== cpass){
        alert("Passwords do not match!");
        return false;
    }
    return true;
}
</script>
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2 class="mb-4">Create New User</h2>

    <?php if($message) echo "<div class='mb-3'>$message</div>"; ?>

    <form name="userForm" method="post" action="" onsubmit="return validateForm();" class="border p-4 bg-white shadow rounded">

        <div class="mb-3">
            <label for="custid" class="form-label">Customer ID</label>
            <select name="custid" id="custid" class="form-select" required>
                <option value="">Select Customer ID</option>
                <?php while($row = mysqli_fetch_assoc($cust)){ ?>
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
            <label class="form-label">Security Question</label>
            <select name="questions" class="form-select" required>
                <option value=" ">Please select a question</option>
                <option value="What is your spouse's name?">What is your spouse's name?</option>
                <option value="Name of your first school?">Name of your first school?</option>
                <option value="Childhood hero?">Childhood hero?</option>
                <option value="Favorite pastime?">Favorite pastime?</option>
                <option value="Favorite sports team?">Favorite sports team?</option>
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

        <button type="submit" name="Submit" class="btn btn-primary">Create</button>
        <a href="crt_users.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

</body>
</html>

