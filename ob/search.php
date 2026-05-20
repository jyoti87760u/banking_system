<?php
session_start();

if(!isset($_SESSION['username'])){
    echo "Please click here to login <a href='index.php'>Login Page</a>";
    exit();
}

include 'db_connect.php'; // mysqli connection $link

// Fetch all customer IDs for dropdown
$cust_result = mysqli_query($link, "SELECT custid FROM customer ORDER BY custid");

// Get mode for navigation
$modes = isset($_GET['mode']) ? $_GET['mode'] : '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Search Customer</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
body { background-color: #f5f6fa; font-family: 'Segoe UI', sans-serif; }
.card { border-radius: 12px; box-shadow: 0 8px 20px rgba(0,0,0,0.1); }
.card h4 { color: #2c3e50; }
.btn-primary { background-color: #2c3e50; border: none; }
.btn-primary:hover { background-color: #34495e; }
.btn-success { background-color: #27ae60; border: none; }
.btn-success:hover { background-color: #2ecc71; }
</style>
</head>
<body>

<div class="container mt-5">
    <!-- Navigation -->
    <div class="d-flex justify-content-start mb-4">
        <a href="<?= ($modes=='admin') ? 'admin_data.php' : (($modes=='teller') ? 'teller_data.php' : 'cust_data.php') ?>" class="btn btn-primary me-2">
            <i class="fas fa-home"></i> Home
        </a>
    </div>

    <!-- Card Form -->
    <div class="card p-4">
        <h4 class="text-center mb-4"><i class="fas fa-search"></i> Search Customer</h4>

        <form method="post" action="searchres.php?mode=<?= htmlspecialchars($modes) ?>">
            <div class="mb-3">
                <label for="custid" class="form-label">Select Customer ID</label>
                <select name="custid" id="custid" class="form-select" required>
                    <option value="">-- Choose Customer --</option>
                    <?php while($row = mysqli_fetch_assoc($cust_result)) { ?>
                        <option value="<?= htmlspecialchars($row['custid']) ?>"><?= htmlspecialchars($row['custid']) ?></option>
                    <?php } ?>
                </select>
            </div>

            <div class="d-flex justify-content-center gap-3 mt-4">
                <button type="submit" name="Submit" class="btn btn-success"><i class="fas fa-paper-plane"></i> Fetch Details</button>
                <a href="<?= ($modes=='admin') ? 'admin_data.php' : (($modes=='teller') ? 'teller_data.php' : 'cust_data.php') ?>" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>
