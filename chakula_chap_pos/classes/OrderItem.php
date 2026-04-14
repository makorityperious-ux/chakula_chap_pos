<?php
class OrderItem {
    public int $quantity;

    public function __construct(int $quantity) {
        $this->quantity = $quantity;
    }

    public function subtotal(float $price): float {
        return $this->quantity * $price;
    }
}
?>
