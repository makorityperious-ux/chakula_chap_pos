<?php
session_start();
require_once '../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['product_name'];
    $price = $_POST['price'];
    $stock = $_POST['stock_quantity'];

    $stmt = $pdo->prepare("INSERT INTO products (product_name, price, stock_quantity) VALUES (?, ?, ?)");
    
    if ($stmt->execute([$name, $price, $stock])) {
        $_SESSION['success'] = "$name added successfully!";
    } else {
        $_SESSION['error'] = "Failed to add product.";
    }
}

// Send them back to the dashboard
header('Location: dashboard.php');
exit;
?>