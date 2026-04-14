<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'store_manager') {
    header('Location: ../login.php'); exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manager Dashboard - Chakula Chap POS</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .manager-container { text-align: center; padding: 10%; color: white; }
        .manager-container h1 { color: var(--primary-color); font-size: 3rem; }
        .manager-container p { font-size: 1.2rem; color: #aaa; }
    </style>
</head>
<body class="dashboard-layout">
    <header class="main-header" style="display:flex; justify-content:space-between; align-items:center;">
        <h2>Store Manager Portal</h2>
        <a href="../logout.php" class="btn-primary" style="padding: 8px 15px; text-decoration: none;">Logout</a>
    </header>
    <div class="manager-container">
        <h1>📊 Manager Overview</h1>
        <p>Inventory and staff management module.</p>
        <p style="margin-top: 20px; font-size: 0.9rem;">(Advanced reporting dashboard module)</p>
    </div>
    <footer class="main-footer"><p>&copy; 2026 Chakula Chap Ltd.</p></footer>
</body>
</html>