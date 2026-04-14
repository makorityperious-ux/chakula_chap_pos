<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'executive') {
    header('Location: ../login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Executive Dashboard - Chakula Chap POS</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="dashboard-layout">
    <header class="main-header" style="display:flex; justify-content:space-between; align-items:center;">
        <div>
            <h2 style="color: var(--primary-color);">Executive Management Dashboard</h2>
            <p>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></p>
        </div>
        <div>
            <span id="current-time"></span> | 
            <a href="../logout.php" class="btn-primary" style="padding: 8px 15px; text-decoration: none; font-size: 0.9rem;">Logout</a>
        </div>
    </header>
    
    <main style="padding: 2rem; display: flex; gap: 2rem;">
        <div class="glass-panel" style="padding: 2rem; flex: 1;">
            <h3>Performance Analytics</h3>
            <p>Review business performance and growth metrics.</p>
        </div>
        <div class="glass-panel" style="padding: 2rem; flex: 1;">
            <h3>Strategic Reports</h3>
            <p>Sales and efficiency high-level reporting.</p>
        </div>
    </main>

    <footer class="main-footer">
        <p>&copy; 2026 Chakula Chap Ltd.</p>
    </footer>

    <script>
        function updateTime() {
            const now = new Date();
            document.getElementById('current-time').innerText = 'Time: ' + now.toLocaleTimeString();
        }
        setInterval(updateTime, 1000);
        updateTime();
    </script>
</body>
</html>
