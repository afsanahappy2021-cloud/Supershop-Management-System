<?php
require_once '../config/config.php';
requireCustomer();

require_once '../models/ProductModel.php';

$productModel = new ProductModel();
$cart = $_SESSION['cart'] ?? [];
$cartItems = [];
$total = 0;

foreach ($cart as $productId => $quantity) {
    $product = $productModel->getProductById($productId);
    if ($product && $product['status'] === 'active') {
        $subtotal = $product['price'] * $quantity;
        $total += $subtotal;
        $cartItems[] = [
            'product' => $product,
            'quantity' => $quantity,
            'subtotal' => $subtotal
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - Supershop Management System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <div class="logo">Supershop Management System</div>
            <nav>
                <ul>
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="products.php">Products</a></li>
                    <li><a href="cart.php">Cart (<span id="cart-count"><?php echo count($cart); ?></span>)</a></li>
                    <li><a href="orders.php">My Orders</a></li>
                    <li><a href="profile.php">Profile</a></li>
                    <li><a href="../logout.php">Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <div class="container">
            <div class="dashboard-header">
                <h1>Shopping Cart</h1>
            </div>

            <?php if (count($cartItems) > 0): ?>
                <?php foreach ($cartItems as $item): ?>
                <div class="cart-item">
                    <div class="cart-item-info">
                        <h3><?php echo htmlspecialchars($item['product']['name']); ?></h3>
                        <p>$<?php echo number_format($item['product']['price'], 2); ?> each</p>
                        <p>Subtotal: $<?php echo number_format($item['subtotal'], 2); ?></p>
                    </div>
                    <div class="cart-item-actions">
                        <input type="number" class="quantity-input" value="<?php echo $item['quantity']; ?>" min="1" max="<?php echo $item['product']['stock']; ?>" onchange="updateCartQuantity(<?php echo $item['product']['id']; ?>, this.value)">
                        <button class="btn btn-danger btn-small" onclick="removeFromCart(<?php echo $item['product']['id']; ?>)">Remove</button>
                    </div>
                </div>
                <?php endforeach; ?>

                <div class="table-container" style="margin-top: 20px;">
                    <h2>Order Summary</h2>
                    <table>
                        <tr>
                            <th>Total Items</th>
                            <td><?php echo array_sum(array_column($cartItems, 'quantity')); ?></td>
                        </tr>
                        <tr>
                            <th>Total Amount</th>
                            <td style="font-size: 1.5rem; font-weight: bold; color: #667eea;">$<?php echo number_format($total, 2); ?></td>
                        </tr>
                    </table>
                    <div style="margin-top: 20px;">
                        <a href="checkout.php" class="btn btn-primary btn-success" style="width: 100%; padding: 15px; font-size: 1.2rem;">Proceed to Checkout</a>
                    </div>
                </div>
            <?php else: ?>
                <div class="table-container">
                    <p>Your cart is empty. <a href="products.php">Start shopping!</a></p>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2024 Supershop Management System. All rights reserved.</p>
        </div>
    </footer>

    <script src="../assets/js/main.js"></script>
</body>
</html>
