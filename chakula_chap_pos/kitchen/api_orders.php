<?php
session_start();
header('Content-Type: application/json');
require_once '../config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'kitchen_staff') {
    echo json_encode(['error' => 'Unauthorized']); exit;
}

$stmt = $pdo->query("SELECT o.order_id, o.order_date, oi.quantity, p.product_name 
                     FROM orders o 
                     JOIN order_items oi ON o.order_id = oi.order_id 
                     JOIN products p ON oi.product_id = p.product_id 
                     WHERE DATE(o.order_date) = CURDATE()
                     ORDER BY o.order_id ASC, p.product_name ASC");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

$orders = [];
foreach ($rows as $r) {
    if (!isset($orders[$r['order_id']])) {
        $orders[$r['order_id']] = [
            'order_id' => $r['order_id'],
            'time' => date('H:i', strtotime($r['order_date'])),
            'items' => []
        ];
    }
    $orders[$r['order_id']]['items'][] = $r['quantity'] . 'x ' . $r['product_name'];
}

$statusFile = 'status.json';
$statusData = file_exists($statusFile) ? json_decode(file_get_contents($statusFile), true) : [];

$result = [];
foreach ($orders as $oid => $o) {
    $o['status'] = isset($statusData[$oid]) ? $statusData[$oid] : 'Pending';
    if ($o['status'] !== 'Ready') {
        $result[] = $o;
    }
}

echo json_encode($result);
?>
