<?php
class Product {
    public int $product_id;
    public string $name;
    public float $price;
    public int $stock_quantity;
    private ?PDO $db = null;

    public function __construct(int $id = 0, string $name = "", float $price = 0.0, int $stock = 0) {
        $this->product_id = $id;
        $this->name = $name;
        $this->price = $price;
        $this->stock_quantity = $stock;
    }

    public function setDb(PDO $db) {
        $this->db = $db;
    }

    public function updateStock(int $quantity) {
        $this->stock_quantity -= $quantity;
        if ($this->db) {
            $stmt = $this->db->prepare("UPDATE products SET stock_quantity = stock_quantity - ? WHERE product_id = ?");
            $stmt->execute([$quantity, $this->product_id]);
        }
    }
}
?>
