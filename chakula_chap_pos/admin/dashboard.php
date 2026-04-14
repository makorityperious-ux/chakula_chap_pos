<?php
session_start();
require_once '../config.php';

// Block non-admins
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'administrator') {
    header('Location: ../login.php');
    exit;
}

// Fetch all products for inventory management
 $products = $pdo->query("SELECT * FROM products ORDER BY product_name ASC")->fetchAll(PDO::FETCH_ASSOC);

// Fetch recent orders for sales monitoring
 $recentOrders = $pdo->query("SELECT o.order_id, o.order_date, o.total_amount, u.username FROM orders o JOIN users u ON o.user_id = u.user_id ORDER BY o.order_date DESC LIMIT 10")->fetchAll(PDO::FETCH_ASSOC);

// Calculate total revenue today
 $todayRevenue = $pdo->query("SELECT COALESCE(SUM(total_amount), 0) as total FROM orders WHERE DATE(order_date) = CURDATE()")->fetch(PDO::FETCH_ASSOC)['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Chakula Chap POS</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .dashboard-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; padding: 1.5rem; height: calc(100vh - 140px); }
        .card { background: rgba(255,255,255,0.05); border: 1px solid var(--panel-border); border-radius: 12px; padding: 1.5rem; overflow-y: auto; }
        .card h3 { margin-top: 0; color: var(--primary-color); border-bottom: 1px solid var(--panel-border); padding-bottom: 10px; }
        .stats-box { background: var(--primary-color); color: white; padding: 1rem; border-radius: 8px; text-align: center; margin-bottom: 1rem; }
        .stats-box h2 { margin: 0; font-size: 1.5rem; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { text-align: left; padding: 10px; border-bottom: 1px solid rgba(255,255,255,0.1); color: #ddd; font-size: 0.9rem; }
        th { color: #aaa; text-transform: uppercase; font-size: 0.8rem; }
        .low-stock { color: var(--error-color); font-weight: bold; }
        .add-form { display: flex; flex-direction: column; gap: 10px; margin-top: 15px; }
        .add-form input, .add-form button { padding: 10px; border-radius: 6px; border: 1px solid var(--panel-border); background: rgba(255,255,255,0.1); color: white; }
        .add-form button { background: var(--primary-color); border: none; cursor: pointer; font-weight: 600; }
        .add-form button:hover { opacity: 0.9; }
    </style>
</head>
<body class="dashboard-layout">
    <header class="main-header" style="display:flex; justify-content:space-between; align-items:center;">
        <div>
            <h2 style="color: var(--primary-color);">Administrator Dashboard</h2>
            <p>Welcome back, <?php echo htmlspecialchars($_SESSION['username']); ?></p>
        </div>
        <a href="../logout.php" class="btn-primary" style="padding: 8px 15px; text-decoration: none; font-size: 0.9rem;">Logout</a>
    </header>
    
    <main class="dashboard-grid">
        <!-- LEFT COLUMN: Inventory & Add Product -->
        <div style="display:flex; flex-direction:column; gap:1.5rem;">
            <div class="stats-box">
                <h2>Ksh <?php echo number_format($todayRevenue, 2); ?></h2>
                <p>Total Revenue Today</p>
            </div>

            <div class="card" style="flex:1;">
                <h3>Manage Inventory</h3>
                <table>
                    <thead>
                        <tr><th>Product Name</th><th>Price</th><th>Stock</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach($products as $p): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($p['product_name']); ?></td>
                                <td>Ksh <?php echo number_format($p['price'], 2); ?></td>
                                <td class="<?php echo $p['stock_quantity'] <= 10 ? 'low-stock' : ''; ?>">
                                    <?php echo $p['stock_quantity']; ?> <?php if($p['stock_quantity'] <= 10) echo '(Low)'; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- RIGHT COLUMN: Add Product & Sales -->
        <div style="display:flex; flex-direction:column; gap:1.5rem;">
            <div class="card">
                <h3>Add New Product</h3>
                <form class="add-form" action="add_product.php" method="POST">
                    <input type="text" name="product_name" placeholder="Product Name (e.g. Chicken Wrap)" required>
                    <input type="number" step="0.01" name="price" placeholder="Price (e.g. 350.00)" required>
                    <input type="number" name="stock_quantity" placeholder="Initial Stock (e.g. 50)" required>
                    <button type="submit">Add to Inventory</button>
                </form>
            </div>

            <div class="card" style="flex:1;">
                <h3>Recent Sales</h3>
                <table>
                    <thead>
                        <tr><th>Order ID</th><th>Cashier</th><th>Time</th><th>Total</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach($recentOrders as $o): ?>
                            <tr>
                                <td>#<?php echo $o['order_id']; ?></td>
                                <td><?php echo htmlspecialchars($o['username']); ?></td>
                                <td><?php echo date('g:i A', strtotime($o['order_date'])); ?></td>
                                <td>Ksh <?php echo number_format($o['total_amount'], 2); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <footer class="main-footer">
        <p>&copy; 2026 Chakula Chap Ltd.</p>
    </footer>
</body>
</html>