<?php
session_start();
header('Content-Type: application/json');
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'kitchen_staff') {
    echo json_encode(['success' => false, 'error' => 'Unauthorized']); exit;
}

$data = json_decode(file_get_contents("php://input"), true);
if ($data && isset($data['order_id']) && isset($data['status'])) {
    $statusFile = 'status.json';
    $statusData = file_exists($statusFile) ? json_decode(file_get_contents($statusFile), true) : [];
    $statusData[$data['order_id']] = $data['status'];
    file_put_contents($statusFile, json_encode($statusData));
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false]);
}
?>
