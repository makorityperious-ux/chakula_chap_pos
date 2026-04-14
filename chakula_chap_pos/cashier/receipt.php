<?php
session_start();
require_once '../config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'cashier') {
    header('Location: ../login.php');
    exit;
}

 $order_id = $_GET['order_id'] ?? null;

if (!$order_id) {
    die("Error: No order ID provided.");
}

// Fetch order details
 $stmt = $pdo->prepare("SELECT * FROM orders WHERE order_id = ?");
 $stmt->execute([$order_id]);
 $order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    die("Error: Order not found.");
}

// Fetch items for this order
 $stmtItems = $pdo->prepare("SELECT oi.quantity, p.product_name, p.price FROM order_items oi JOIN products p ON oi.product_id = p.product_id WHERE oi.order_id = ?");
 $stmtItems->execute([$order_id]);
 $items = $stmtItems->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Receipt - Chakula Chap POS</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f4f4f4; display: flex; justify-content: center; padding: 20px; }
        .receipt-container { background: white; width: 350px; padding: 20px; border: 2px dashed #333; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h2, h3 { text-align: center; margin-bottom: 5px; color: #333; }
        .info { display: flex; justify-content: space-between; font-size: 0.9rem; margin-bottom: 10px; color: #555; border-bottom: 1px solid #ddd; padding-bottom: 5px; }
        table { width: 100%; border-collapse: collapse; margin: 15px 0; }
        th, td { text-align: left; padding: 8px 0; font-size: 0.9rem; }
        th { color: #777; border-bottom: 1px solid #eee; }
        .total-row { font-size: 1.2rem; font-weight: 700; border-top: 2px solid #333; }
        .buttons { display: flex; justify-content: center; gap: 10px; margin-top: 20px; }
        button { padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-weight: 600; }
        .btn-print { background: #28a745; color: white; }
        .btn-new { background: #007bff; color: white; text-decoration: none; }
        @media print {
            body { background: white; }
            .buttons { display: none; }
            .receipt-container { border: none; box-shadow: none; }
        }
    </style>
</head>
<body>

<div class="receipt-container">
    <h2>CHAKULA CHAP</h2>
    <h3>FAST FOOD OUTLET</h3>
    
    <div class="info">
        <span>Order #<?php echo $order_id; ?></span>
        <span><?php echo date('M d, Y g:i A', strtotime($order['order_date'])); ?></span>
    </div>
    <div class="info">
        <span>Cashier: <?php echo htmlspecialchars($_SESSION['username']); ?></span>
    </div>

    <table>
        <thead>
            <tr>
                <th>Item</th>
                <th>Qty</th>
                <th>Price</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($items as $item): ?>
                <tr>
                    <td><?php echo $item['product_name']; ?></td>
                    <td><?php echo $item['quantity']; ?></td>
                    <td>Ksh <?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <table>
        <tr class="total-row">
            <td>TOTAL</td>
            <td></td>
            <td>Ksh <?php echo number_format($order['total_amount'], 2); ?></td>
        </tr>
    </table>

    <p style="text-align:center; color:#777; font-size:0.8rem; margin-top:20px;">Thank you for choosing Chakula Chap!</p>

    <div class="buttons">
        <button class="btn-print" onclick="window.print()">Print Receipt</button>
        <a href="order_entry.php" class="btn-new">New Order</a>
    </div>
</div>

</body>
</html>