<?php
session_start();

// Check if user is logged in
if(!isset($_SESSION['username'])) {
    echo "Please click here to login " . "<a href='index.php'>Login Page</a>";
    exit();
}

// Include database connection
include 'db_connect.php'; // $link is defined here
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Users</title>
    <style>
        body {
            background-color: #eeeeee;
            font-family: Verdana, Arial, Helvetica, sans-serif;
        }
        table {
            border-collapse: collapse;
            width: 80%;
            margin: 20px auto;
            background-color: #9DACDF;
        }
        th, td {
            border: 1px solid #000033;
            padding: 8px 12px;
            text-align: left;
        }
        th {
            background-color: #5368a6;
            color: #fff;
        }
        td {
            background-color: #7699Cc;
            color: #000;
        }
        .button {
            display: block;
            width: 100px;
            margin: 20px auto;
            padding: 8px;
            background-color: #fed;
            color: #055;
            font-weight: bold;
            border: 1px solid #7699Cc;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
        }
        .header-links {
            text-align: center;
            margin: 20px 0;
        }
        .header-links a {
            margin: 0 10px;
            color: #000080;
            text-decoration: none;
            font-weight: bold;
        }
        .header-links a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="header-links">
    <a href="admin_data.php">Home</a> |
    <a href="crt_users.php?mode=admin">Create User</a> |
    <a href="update_pass.php?mode=admin">Update User</a> |
    <a href="delete_acc.php?mode=admin">Delete User</a>
</div>

<?php
// Fetch all non-admin users
$query = "SELECT * FROM login WHERE user_name <> 'Admin' AND user_password <> 'admin' AND user_type <> 'admin'";
$result = mysqli_query($link, $query);

if(!$result){
    die("Database Error: " . mysqli_error($link));
}

if(mysqli_num_rows($result) > 0){
    echo "<table>";
    echo "<tr><th>User ID</th><th>Password</th><th>User Type</th></tr>";

    while($row = mysqli_fetch_assoc($result)){
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['user_name']) . "</td>";
        echo "<td>**********</td>";
        echo "<td>" . htmlspecialchars($row['user_type']) . "</td>";
        echo "</tr>";
    }

    echo "</table>";
} else {
    echo "<p style='text-align:center;'>No users found.</p>";
}
?>

<a href="admin_data.php" class="button"><< Back</a>

</body>
</html>

