<?php 
session_start();
if(isset($_SESSION['username'])) {
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Administrator Online Panel</title>

<style>
/* ===== GLOBAL ===== */
body {
    margin: 0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #e6f0ff, #f5f9ff);
}

/* ===== BANNER ===== */
.banner img {
    width: 100%;
    height: 260px;
    object-fit: cover;
    border-bottom: 5px solid #003366;
}

/* ===== HEADER ===== */
.header {
    background: linear-gradient(90deg, #003366, #0055a5);
    color: white;
    text-align: center;
    padding: 22px;
    font-size: 26px;
    font-weight: bold;
    letter-spacing: 1px;
    box-shadow: 0 6px 12px rgba(0,0,0,0.25);
}

/* ===== DASHBOARD GRID ===== */
.dashboard {
    max-width: 1200px;
    margin: 50px auto;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 30px;
    padding: 0 25px;
}

/* ===== CARD DESIGN ===== */
.card {
    background: rgba(255,255,255,0.95);
    border-radius: 18px;
    padding: 35px 25px;
    text-align: center;
    color: #003366;
    text-decoration: none;
    font-size: 18px;
    font-weight: 600;
    box-shadow: 0 10px 25px rgba(0,0,0,0.12);
    transition: all 0.35s ease;
    position: relative;
}

/* ICON */
.card span {
    font-size: 38px;
    display: block;
    margin-bottom: 12px;
}

/* HOVER EFFECT */
.card:hover {
    transform: translateY(-10px) scale(1.03);
    background: linear-gradient(135deg, #003366, #0066cc);
    color: white;
    box-shadow: 0 18px 40px rgba(0,0,0,0.35);
}

.card::after {
    content: "→";
    position: absolute;
    right: 25px;
    top: 25px;
    font-size: 26px;
    opacity: 0.25;
}

.card:hover::after {
    opacity: 1;
}

/* ===== FOOTER ===== */
.footer {
    text-align: center;
    margin: 50px 0 40px;
}

.logout-btn {
    background: linear-gradient(135deg, #c0392b, #e74c3c);
    color: white;
    border: none;
    padding: 14px 40px;
    font-size: 16px;
    border-radius: 10px;
    cursor: pointer;
    text-decoration: none;
    font-weight: bold;
    box-shadow: 0 5px 15px rgba(0,0,0,0.25);
    transition: 0.3s;
}

.logout-btn:hover {
    background: linear-gradient(135deg, #a93226, #c0392b);
    transform: scale(1.05);
}
</style>
</head>

<body>

<!-- BANNER -->
<div class="banner">
    <img src="image/bank.jpg" alt="Bank Banner">
</div>

<!-- HEADER -->
<div class="header">
    ADMINISTRATOR ONLINE PANEL
</div>

<!-- DASHBOARD -->
<div class="dashboard">

    <a href="admin_acc_view_general.php?mode=admin" class="card">
        <span>🏦</span>Account Types
    </a>

    <a href="customer_accounts.php" class="card">
        <span>👥</span>User Accounts
    </a>

    <a href="crt.php?mode=admin" class="card">
        <span>🔐</span>Password Setting
    </a>

    <a href="search.php?mode=admin" class="card">
        <span>🔍</span>Search
    </a>

    <a href="tran.php?mode=admin" class="card">
        <span>💳</span>Transaction Manager
    </a>

    <a href="mini_st.php?mode=admin" class="card">
        <span>📄</span>Mini Statement
    </a>

    <a href="loan3.php?mode=admin" class="card">
        <span>💰</span>Loan Management
    </a>

    <a href="money_tran_admin.php?mode=admin" class="card">
        <span>💸</span>Fund Transfer
    </a>

    <a href="complaint_admin.php?mode=admin" class="card">
        <span>✉️</span>Compose Message
    </a>

    <a href="inbox_admin.php?mode=admin" class="card">
        <span>📬</span>Inbox
    </a>

</div>

<!-- FOOTER -->
<div class="footer">
    <a href="logout.php" class="logout-btn">🚪 Log Out</a>
</div>

</body>
</html>

<?php
} else {
    echo "Please click here to login <a href='index.php'>Login Page</a>";
}
?>
