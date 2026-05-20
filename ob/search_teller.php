<?php
session_start();
if(!isset($_SESSION['username'])){
    echo "Please click here to login <a href='index.php'>Login Page</a>";
    exit();
}

include 'db_connect.php'; // Connect to MySQL
$result = mysqli_query($link, "SELECT custid FROM customer ORDER BY custid");

$modes = isset($_GET['mode']) ? $_GET['mode'] : 'teller';
$actionPage = $modes === 'teller' ? 'searchres_teller.php?mode=teller' : 'searchres.php?mode=' . $modes;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Search Customer</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background-color: #f5f6fa; font-family: 'Segoe UI', sans-serif; }
.card { border-radius: 12px; box-shadow: 0 8px 20px rgba(0,0,0,0.1); margin-top: 50px; }
.card h4 { color: #2c3e50; }
.btn-primary { background-color: #2c3e50; border: none; }
.btn-primary:hover { background-color: #34495e; }
</style>
</head>
<body>

<div class="container">
    <!-- Header -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark rounded mb-4">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Banking System</a>
            <span class="navbar-text text-white">Logged in as <?= htmlspecialchars($_SESSION['username']) ?></span>
        </div>
    </nav>

    <!-- Card for Search Form -->
    <div class="card p-4">
        <h4 class="text-center mb-4"><i class="fas fa-search"></i> Search Customer</h4>
        <form method="post" action="<?= $actionPage ?>">
            <div class="mb-3">
                <label for="custid" class="form-label">Customer ID</label>
                <select name="custid" id="custid" class="form-select" required>
                    <option value="">-- Select Customer --</option>
                    <?php while($row = mysqli_fetch_assoc($result)) { ?>
                        <option value="<?= htmlspecialchars($row['custid']) ?>"><?= htmlspecialchars($row['custid']) ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="d-flex justify-content-center gap-3 mt-3">
                <button type="submit" name="Submit" class="btn btn-primary"><i class="fas fa-search"></i> Fetch Details</button>
                <a href="<?= $modes === 'teller' ? 'teller_data.php' : 'admin_data.php' ?>" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back</a>
            </div>
        </form>
    </div>
</div>

<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
