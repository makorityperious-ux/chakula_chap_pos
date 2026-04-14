<?php
session_start();
require_once '../config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'cashier') {
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

 $data = json_decode(file_get_contents('php://input'), true);

if (!$data || empty($data['cart'])) {
    echo json_encode(['success' => false, 'error' => 'Empty cart']);
    exit;
}

try {
    $pdo->beginTransaction();

    $totalAmount = $data['totalAmount'];
    
    // Save the main order
    $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount) VALUES (?, ?)");
    $stmt->execute([$_SESSION['user_id'], $totalAmount]);
    $order_id = $pdo->lastInsertId();

    // Save items and deduct stock automatically
    $stmtItem = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity) VALUES (?, ?, ?)");
    $stmtStock = $pdo->prepare("UPDATE products SET stock_quantity = stock_quantity - ? WHERE product_id = ? AND stock_quantity >= ?");

    foreach ($data['cart'] as $item) {
        $stmtItem->execute([$order_id, $item['id'], $item['qty']]);
        
        // Check if stock runs out
        if ($stmtStock->execute([$item['qty'], $item['id'], $item['qty']]) == 0) {
            throw new Exception("Out of stock: " . $item['name']);
        }
    }

    $pdo->commit();
    
    // Send success message back to the JavaScript
    echo json_encode(['success' => true, 'order_id' => $order_id]);

} catch (Exception $e) {
    $pdo->rollBack();
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>