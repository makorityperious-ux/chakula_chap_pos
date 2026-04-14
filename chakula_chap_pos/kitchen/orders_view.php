<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'kitchen_staff') {
    header('Location: ../login.php'); exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Kitchen Display - Chakula Chap POS</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .kitchen-container { text-align: center; padding: 10%; color: white; }
        .kitchen-container h1 { color: var(--primary-color); font-size: 3rem; }
        .kitchen-container p { font-size: 1.2rem; color: #aaa; }
    </style>
</head>
<body class="dashboard-layout">
    <header class="main-header" style="display:flex; justify-content:space-between; align-items:center;">
        <h2>Kitchen Staff Portal</h2>
        <a href="../logout.php" class="btn-primary" style="padding: 8px 15px; text-decoration: none;">Logout</a>
    </header>
    <div class="kitchen-container">
        <h1>🔥 Kitchen Display System</h1>
        <p>Ready to receive incoming orders.</p>
        <p style="margin-top: 20px; font-size: 0.9rem;">(Live order integration interface module)</p>
    </div>
    <footer class="main-footer"><p>&copy; 2026 Chakula Chap Ltd.</p></footer>
</body>
</html>