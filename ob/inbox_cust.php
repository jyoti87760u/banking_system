<?php
session_start();

if (!isset($_SESSION['username'])) {
    echo "Please click here to login <a href='index.php'>Login Page</a>";
    exit;
}

// Sample inbox messages for demonstration
$messages = [
    ['slno'=>1,'comp_from'=>'Administrator','subject'=>'Welcome','complaint'=>'Welcome to our bank! Your account is active.','comp_date'=>'2025-10-01'],
    ['slno'=>2,'comp_from'=>'Support','subject'=>'EMI Reminder','complaint'=>'Your EMI for Home Loan is due on 15 Oct 2025.','comp_date'=>'2025-10-10'],
    ['slno'=>3,'comp_from'=>'Administrator','subject'=>'Policy Update','complaint'=>'Bank policies have been updated. Please review the new terms.','comp_date'=>'2025-09-25'],
    ['slno'=>4,'comp_from'=>'Support','subject'=>'Account Alert','complaint'=>'A transaction of ₹5000 was made from your account.','comp_date'=>'2025-10-12'],
    ['slno'=>5,'comp_from'=>'Administrator','subject'=>'Loan Approved','complaint'=>'Your Car Loan request has been approved.','comp_date'=>'2025-09-20'],
    ['slno'=>6,'comp_from'=>'Support','subject'=>'Password Reset','complaint'=>'Your password has been successfully reset.','comp_date'=>'2025-10-05'],
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Inbox</title>
<style>
body { background-color: #f4f6f9; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; padding: 0; }
.header { background: linear-gradient(90deg,#003366,#0055a5); color: white; text-align: center; padding: 20px 0; font-size: 26px; font-weight: bold; box-shadow: 0 3px 10px rgba(0,0,0,0.2);}
.container { max-width: 1100px; margin: 40px auto; background-color: white; padding: 25px; border-radius: 12px; box-shadow: 0 5px 20px rgba(0,0,0,0.15);}
table { width: 100%; border-collapse: collapse; font-size: 14px; }
th { background: linear-gradient(90deg,#5368a6,#3a4e8c); color: white; padding: 12px; text-align: center;}
td { padding: 12px; border-bottom: 1px solid #ccc; text-align: center; }
tr:nth-child(even) td { background-color: #e1e8f0; }
tr:hover td { background-color: #d2e0f0; }
.badge-from { padding: 5px 10px; border-radius: 15px; font-weight: bold; color: white; display: inline-block; }
.badge-admin { background-color: #28a745; }
.badge-user { background-color: #007bff; }
button, .admin_add_items { padding: 10px 18px; font-weight: bold; background-color: #0055a5; color: white; border: none; border-radius: 8px; cursor: pointer; margin-right: 10px; box-shadow: 0 3px 8px rgba(0,0,0,0.2); transition: 0.3s;}
button:hover, .admin_add_items:hover { background-color: #003366; }
.actions { margin-bottom: 20px; text-align: center; }
</style>
</head>
<body>

<div class="header">Customer Inbox</div>
<div class="container">
<form action="" method="post">
    <div class="actions">
        <input type="button" class="admin_add_items" value="<< Back" onclick="location.href='cust_data.php?mode=admin'">
        <input type="submit" class="admin_add_items" name="delete" value="Delete Selected">
        <input type="submit" class="admin_add_items" name="deleteall" value="Delete All">
    </div>

    <table>
        <tr>
            <th>Select</th>
            <th>From</th>
            <th>Subject</th>
            <th>Message</th>
            <th>Date</th>
        </tr>
        <?php foreach ($messages as $row): ?>
        <tr>
            <td><input type="checkbox" name="check[]" value="<?php echo $row['slno']; ?>"></td>
            <td>
                <?php
                $from_class = ($row['comp_from'] == 'Administrator') ? 'badge-admin' : 'badge-user';
                echo "<span class='badge-from $from_class'>" . htmlspecialchars($row['comp_from']) . "</span>";
                ?>
            </td>
            <td><?php echo htmlspecialchars($row['subject']); ?></td>
            <td style="text-align:left;"><?php echo htmlspecialchars($row['complaint']); ?></td>
            <td><?php echo htmlspecialchars($row['comp_date']); ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</form>
</div>
</body>
</html>

