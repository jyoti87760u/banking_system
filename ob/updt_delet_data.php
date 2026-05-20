<?php
session_start();
if(!isset($_SESSION['username'])){
    echo "Please click here to login <a href='index.php'>Login Page</a>";
    exit();
}

$dmode = $_GET['mode'] ?? 'admin';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Customer Details</title>
    <style>
        body {
            font-family: Verdana, sans-serif;
            background-color: #eeeeee;
            text-align: center;
            padding-top: 50px;
        }
        .message-box {
            display: inline-block;
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            padding: 20px 40px;
            border-radius: 8px;
            font-size: 16px;
        }
        .button {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            font-weight: bold;
            font-size: 14px;
            text-decoration: none;
            background-color: #007bff;
            color: #fff;
            border-radius: 5px;
        }
        .button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>

<div class="message-box">
    Data Updated Successfully!
</div>
<br>
<a href="update_cust.php?mode=<?php echo $dmode; ?>" class="button">Update Another Customer</a>

</body>
</html>

