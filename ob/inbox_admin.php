<?php
session_start();

if(!isset($_SESSION['username'])) {
    echo "Please click here to login <a href='index.php'>Login Page</a>";
    exit();
}

include 'db_connect.php'; // $link = mysqli_connect(...)

// Fetch messages for the admin inbox
$result = $link->query("SELECT slno, comp_from, subject, complaint, comp_date FROM complaint WHERE comp_from != 'Administrator' ORDER BY comp_date DESC");

// Handle Delete selected messages
if(isset($_POST['delete']) && !empty($_POST['check'])) {
    $ids = $_POST['check'];
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $link->prepare("DELETE FROM complaint WHERE slno IN ($placeholders)");
    $stmt->bind_param(str_repeat("i", count($ids)), ...$ids);
    $stmt->execute();
    header("Location: inbox_admin.php");
    exit();
}

// Handle Delete All messages
if(isset($_POST['deleteall'])) {
    $link->query("DELETE FROM complaint WHERE comp_to='Administrator'");
    header("Location: inbox_admin.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Inbox</title>
<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #f5f5f5;
    margin: 0;
    padding: 0;
}
.container {
    max-width: 950px;
    margin: 40px auto;
    background: #fff;
    padding: 25px 30px;
    border-radius: 10px;
    box-shadow: 0 6px 15px rgba(0,0,0,0.1);
}
h2 {
    text-align: center;
    color: #333;
    margin-bottom: 20px;
}
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}
th, td {
    padding: 12px;
    border-bottom: 1px solid #ccc;
    text-align: left;
    word-wrap: break-word;
}
th {
    background-color: #5368a6;
    color: #fff;
}
tr:nth-child(even) {
    background: #f2f2f2;
}
.btn-group {
    margin-bottom: 15px;
    text-align: center;
}
button {
    padding: 10px 20px;
    margin: 0 5px;
    border: none;
    border-radius: 5px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}
.btn-back { background: #aaa; color: #fff; }
.btn-back:hover { background: #888; }
.btn-reply { background: #5368a6; color: #fff; }
.btn-reply:hover { background: #3d4f8c; }
.btn-delete { background: #e74c3c; color: #fff; }
.btn-delete:hover { background: #c0392b; }
.btn-deleteall { background: #d35400; color: #fff; }
.btn-deleteall:hover { background: #b34700; }
</style>
</head>
<body>
<div class="container">
    <h2>Admin Inbox</h2>
    <form method="post">
        <div class="btn-group">
            <button type="button" class="btn-back" onclick="location.href='admin_data.php'">Back</button>
            <button type="submit" name="replay" class="btn-reply">Reply</button>
            <button type="submit" name="delete" class="btn-delete">Delete</button>
            <button type="submit" name="deleteall" class="btn-deleteall">Delete All</button>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Select</th>
                    <th>From</th>
                    <th>Subject</th>
                    <th>Message</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php if($result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><input type="checkbox" name="check[]" value="<?php echo $row['slno']; ?>"></td>
                        <td><?php echo htmlspecialchars($row['comp_from']); ?></td>
                        <td><?php echo htmlspecialchars($row['subject']); ?></td>
                        <td><?php echo htmlspecialchars($row['complaint']); ?></td>
                        <td><?php echo htmlspecialchars($row['comp_date']); ?></td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="text-align:center;">No messages found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </form>
</div>
</body>
</html>
