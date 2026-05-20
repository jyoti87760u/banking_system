<?php
session_start();

// Check login
if(!isset($_SESSION['username'])) {
    echo "Please click here to login <a href='index.php'>Login Page</a>";
    exit();
}

include 'db_connect.php'; // Connect to MySQL database

// Fetch customer IDs
$query = "SELECT custid FROM customer ORDER BY custid";
$result = $link->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Search Customers & Loans</title>
    <style>
        body {
            font-family: Verdana, Arial, Helvetica, sans-serif;
            background-color: #f0f2f5;
            margin: 0;
            padding: 0;
        }
        .header {
            background-color: #5368a6;
            color: #fff;
            padding: 15px 20px;
        }
        .header a {
            color: #fff;
            text-decoration: none;
            margin-right: 15px;
            font-weight: bold;
        }
        .header a:hover {
            text-decoration: underline;
        }
        .container {
            width: 80%;
            margin: 30px auto;
            background-color: #ffffff;
            padding: 20px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            border-radius: 8px;
        }
        table {
            border-collapse: collapse;
            width: 100%;
        }
        th, td {
            border: 1px solid #d6dbde;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #5368a6;
            color: #fff;
        }
        input.admin_add_items {
            padding: 8px 15px;
            font-weight: bold;
            background-color: #fed;
            border: 1px solid #7699Cc;
            cursor: pointer;
            border-radius: 4px;
        }
        input.admin_add_items:hover {
            background-color: #ffeaa7;
        }
        select {
            padding: 5px;
            border-radius: 4px;
            border: 1px solid #ccc;
        }
    </style>
</head>
<body>

<div class="header">
    <a href="admin_data.php">Home</a>
    <a href="loan_type.php">Loan Type</a>
    <a href="loan_request.php">Loan Request</a>
    <a href="loan_detail_admin.php">Loan Detail</a>
</div>

<div class="container">
    <h2>Search Customer</h2>
    <form method="post" action="mini_st.php">
        <label for="custid">Select Customer ID:</label>
        <select name="custid" id="custid" required>
            <option value="">--Select Customer--</option>
            <?php
            if($result && $result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<option value='".htmlspecialchars($row['custid'])."'>".htmlspecialchars($row['custid'])."</option>";
                }
            }
            ?>
        </select>
        <input type="submit" class="admin_add_items" value="Search">
    </form>
</div>

</body>
</html>
