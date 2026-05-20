<?php
session_start();
if (isset($_SESSION['username'])) {

include 'db_connect.php'; // must define $link = mysqli_connect(...)

// Fetch account types
$result = $link->query("SELECT acc_type, minbalance FROM accounts ORDER BY acc_type");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Accounts | Admin Panel</title>
<style>
/* ---------- Global ---------- */
body {
    margin: 0;
    background: linear-gradient(to right, #e0eafc, #cfdef3);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

/* ---------- Header ---------- */
.header {
    background-color: #003366;
    color: #fff;
    padding: 20px 0;
    text-align: center;
    font-size: 28px;
    font-weight: bold;
    letter-spacing: 1px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.3);
}

/* ---------- Navigation ---------- */
.navbar {
    background-color: #0055a5;
    text-align: center;
    padding: 12px 0;
}

.navbar a {
    color: white;
    text-decoration: none;
    margin: 0 15px;
    font-weight: 600;
    transition: 0.3s;
}

.navbar a:hover {
    text-decoration: underline;
}

/* ---------- Table ---------- */
.table-container {
    max-width: 800px;
    margin: 40px auto;
    background-color: white;
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0px 6px 20px rgba(0,0,0,0.15);
}

.table-container h2 {
    text-align: center;
    color: #003366;
    margin-bottom: 20px;
}

table {
    width: 100%;
    border-collapse: collapse;
    text-align: center;
    font-size: 16px;
}

th {
    background-color: #003366;
    color: white;
    padding: 12px;
}

td {
    padding: 10px;
    background-color: #f4f6f9;
}

tr:nth-child(even) td {
    background-color: #e8eff7;
}

/* ---------- Buttons ---------- */
.btn-row {
    text-align: center;
    margin-top: 25px;
}

.btn {
    display: inline-block;
    background-color: #0055a5;
    color: white;
    border: none;
    border-radius: 8px;
    padding: 10px 25px;
    margin: 8px;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
    transition: 0.3s;
}

.btn:hover {
    background-color: #003d7a;
}

.back-btn {
    background-color: #555;
}

.back-btn:hover {
    background-color: #333;
}
</style>
</head>

<body>

<div class="header">
    ACCOUNT MANAGEMENT
</div>

<div class="navbar">
    <a href="admin_add_acc.php">➕ Add New Account Type</a>
    <a href="admin_updt_acc.php">✏️ Update Account Details</a>
    <a href="admin_del_acc.php">🗑️ Delete Account Details</a>
</div>

<div class="table-container">
    <h2>Account Types & Minimum Balances</h2>
    <table border="0">
        <tr>
            <th>Account Type</th>
            <th>Minimum Balance (₹)</th>
        </tr>

        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['acc_type']); ?></td>
                <td><?php echo number_format($row['minbalance'], 2); ?></td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="2" style="color:red;">No account types found.</td>
            </tr>
        <?php endif; ?>
    </table>

    <div class="btn-row">
        <a href="admin_data.php?mode=admin" class="btn back-btn">← Back to Dashboard</a>
    </div>
</div>

</body>
</html>

<?php
} else {
    echo "Please click here to login " . "<a href='index.php'>Login Page</a>";
}
?>
