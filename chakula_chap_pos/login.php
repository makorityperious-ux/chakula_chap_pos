<?php
// login.php
session_start();
require_once 'config.php';
require_once 'classes/User.php';

// If already logged in, redirect to respective dashboard
if (isset($_SESSION['user_id'])) {
    $role = $_SESSION['role'];
    if ($role === 'cashier') header('Location: cashier/order_entry.php');
    elseif ($role === 'kitchen_staff') header('Location: kitchen/orders_view.php');
    elseif ($role === 'store_manager') header('Location: manager/dashboard.php');
    elseif ($role === 'administrator') header('Location: admin/dashboard.php');
    elseif ($role === 'executive') header('Location: executive/dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $user = new User($pdo);
    if ($user->login($username, $password)) {
        // Redirection handled by getting to the top of login.php and redirecting
        header('Location: login.php');
        exit;
    } else {
        $error = 'Invalid username or password';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Chakula Chap POS System</title>
    <!-- Use Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="login-body">
    <header class="main-header">
        <h1>CHAKULA CHAP POS SYSTEM</h1>
    </header>

    <main class="login-container">
        <div class="login-panel glass-panel">
            <h2>LOGIN PANEL</h2>
            
            <?php if ($error): ?>
                <div class="error-msg"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <form method="POST" action="login.php" class="login-form">
                <div class="form-group">
                    <label for="username">Username:</label>
                    <input type="text" id="username" name="username" required autocomplete="off" placeholder="Enter your username">
                </div>
                
                <div class="form-group">
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" required placeholder="Enter your password">
                </div>
                
                <button type="submit" class="btn-primary">LOGIN BUTTON</button>
            </form>
        </div>
    </main>

    <footer class="main-footer">
        <p>&copy; 2026 Chakula Chap Ltd.</p>
    </footer>
</body>
</html>
