<?php
class Order {
    public int $order_id;
    public string $order_date;
    public float $total_amount;

    public function calculateTotal(array $items): float {
        $total = 0;
        foreach ($items as $data) {
            $orderItem = $data['item']; // must be instance of OrderItem
            $price = $data['price'];
            $total += $orderItem->subtotal($price);
        }
        return $total;
    }

    public function saveOrder(int $user_id, float $total, PDO $db): int {
        $stmt = $db->prepare("INSERT INTO orders (user_id, total_amount) VALUES (?, ?)");
        $stmt->execute([$user_id, $total]);
        $this->order_id = (int)$db->lastInsertId();
        $this->total_amount = $total;
        return $this->order_id;
    }
}
?>
