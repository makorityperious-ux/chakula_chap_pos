<?php
session_start();
require_once '../config.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'cashier') {
    header('Location: ../login.php');
    exit;
}

// Fetch products from database
$stmt = $pdo->query("SELECT * FROM products");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Cashier Dashboard - Chakula Chap POS</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .pos-layout {
            display: flex;
            height: calc(100vh - 75px - 60px); /* header and footer approx height */
            gap: 1.5rem;
            padding: 1.5rem;
        }
        .left-panel {
            flex: 6;
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }
        .right-panel {
            flex: 4;
            display: flex;
            flex-direction: column;
        }
        
        .product-tabs {
            display: flex;
            gap: 1rem;
            margin-bottom: 1rem;
        }
        .tab {
            padding: 10px 20px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.3s;
        }
        .tab:hover, .tab.active {
            background: var(--primary-color);
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
            gap: 1.5rem;
            overflow-y: auto;
            flex: 1;
        }
        
        .product-card {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--panel-border);
            border-radius: 12px;
            padding: 1rem;
            text-align: center;
            cursor: pointer;
            transition: transform 0.2s, background 0.2s;
        }
        .product-card:hover {
            transform: scale(1.05);
            background: rgba(255, 255, 255, 0.1);
            border-color: var(--secondary-color);
        }
        .product-card h4 {
            font-size: 1rem;
            margin-bottom: 0.5rem;
            color: var(--light-text);
        }
        .product-card p {
            color: var(--secondary-color);
            font-weight: 600;
        }
        .product-card.out-of-stock {
            opacity: 0.5;
            cursor: not-allowed;
            pointer-events: none;
        }

        .cart-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 1rem;
        }
        .cart-table th, .cart-table td {
            padding: 12px 8px;
            text-align: left;
            border-bottom: 1px solid var(--panel-border);
        }
        .cart-table th {
            text-transform: uppercase;
            font-size: 0.8rem;
            color: #aaa;
        }
        .remove-btn {
            background: rgba(255, 71, 87, 0.2);
            color: var(--error-color);
            border: 1px solid var(--error-color);
            padding: 4px 8px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.8rem;
        }

        .cart-summary {
            background: rgba(0, 0, 0, 0.2);
            padding: 1rem;
            border-radius: 8px;
            margin-top: auto;
            border: 1px solid var(--panel-border);
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.5rem;
            color: #ddd;
        }
        .summary-row.total {
            font-size: 1.3rem;
            font-weight: 700;
            color: white;
            border-top: 1px solid var(--panel-border);
            padding-top: 0.5rem;
            margin-top: 0.5rem;
        }
        
        .payment-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 1rem;
        }
        .payment-method {
            padding: 10px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid var(--panel-border);
            border-radius: 8px;
            color: white;
            outline: none;
        }
    </style>
</head>
<body class="dashboard-layout">
    <header class="main-header" style="display:flex; justify-content:space-between; align-items:center;">
        <div>
            <h2 style="color: var(--primary-color);">Cashier Dashboard</h2>
            <p>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></p>
        </div>
        <div>
            <span id="current-time"></span> | 
            <a href="../logout.php" class="btn-primary" style="padding: 8px 15px; text-decoration: none; font-size: 0.9rem;">Logout</a>
        </div>
    </header>
    
    <main class="pos-layout">
        <!-- LEFT PANEL (60%) -->
        <div class="left-panel">
            <div class="product-tabs">
                <div class="tab active">All Items</div>
                <div class="tab">Burgers</div>
                <div class="tab">Drinks</div>
                <div class="tab">Extra</div>
            </div>
            
            <div class="product-grid" id="productGrid">
                <?php foreach($products as $prod): ?>
                    <div class="product-card <?php echo $prod['stock_quantity'] <= 0 ? 'out-of-stock' : ''; ?>" 
                         data-id="<?php echo $prod['product_id']; ?>"
                         data-name="<?php echo htmlspecialchars($prod['product_name']); ?>"
                         data-price="<?php echo $prod['price']; ?>">
                        <h4><?php echo htmlspecialchars($prod['product_name']); ?></h4>
                        <p>Ksh <?php echo number_format($prod['price'], 2); ?></p>
                        <?php if($prod['stock_quantity'] <= 0): ?>
                            <small style="color:var(--error-color);">Out of stock</small>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- RIGHT PANEL (40%) -->
        <div class="right-panel glass-panel" style="padding: 1.5rem;">
            <h3>Current Order</h3>
            
            <div style="flex: 1; overflow-y: auto; margin: 1rem 0;">
                <table class="cart-table">
                    <thead>
                        <tr>
                            <th>Item Name</th>
                            <th>Qty</th>
                            <th>Price</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="cartItems">
                        <!-- Cart items will be correctly injected here by JS -->
                        <tr><td colspan="4" style="text-align:center; color:#888;">Cart is empty</td></tr>
                    </tbody>
                </table>
            </div>

            <div class="cart-summary">
                <div class="summary-row">
                    <span>SUBTOTAL:</span>
                    <span id="subtotalAmount">Ksh 0.00</span>
                </div>
                <div class="summary-row">
                    <span>TAX (0%):</span>
                    <span>Ksh 0.00</span>
                </div>
                <div class="summary-row total">
                    <span>TOTAL AMOUNT:</span>
                    <span id="totalAmount">Ksh 0.00</span>
                </div>
                
                <div class="payment-section">
                    <label style="font-size: 0.9rem; color: #ddd;">Payment Method:</label>
                    <select class="payment-method" id="paymentMethod">
                        <option value="Cash">Cash</option>
                        <option value="M-Pesa">M-Pesa</option>
                    </select>
                </div>
                
                <button class="btn-primary" id="confirmBtn" style="margin-top: 1.5rem;">CONFIRM & PRINT</button>
            </div>
        </div>
    </main>

    <footer class="main-footer">
        <p>&copy; 2026 Chakula Chap Ltd.</p>
    </footer>

    <script>
        function updateTime() {
            const now = new Date();
            document.getElementById('current-time').innerText = 'Time: ' + now.toLocaleTimeString();
        }
        setInterval(updateTime, 1000);
        updateTime();
    </script>
    <script src="../assets/js/main.js"></script>
</body>
</html>
