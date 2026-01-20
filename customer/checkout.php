<?php
require_once '../config/config.php';
requireCustomer();

require_once '../models/ProductModel.php';
require_once '../controllers/OrderController.php';

$productModel = new ProductModel();

// Handle checkout
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cart = $_SESSION['cart'] ?? [];
    
    if (empty($cart)) {
        $_SESSION['error'] = 'Your cart is empty';
        header('Location: cart.php');
        exit;
    }
    
    // Rebuild cart items on POST to ensure they're current
    $cartItems = [];
    foreach ($cart as $productId => $quantity) {
        $product = $productModel->getProductById($productId);
        if ($product && $product['status'] === 'active' && $product['stock'] >= $quantity) {
            $cartItems[] = [
                'product_id' => (int)$productId,
                'quantity' => (int)$quantity
            ];
        }
    }
    
    if (empty($cartItems)) {
        $_SESSION['error'] = 'Invalid cart items or insufficient stock';
        header('Location: cart.php');
        exit;
    }
    
    $shipping_address = $_POST['shipping_address'] ?? '';
    
    if (empty($shipping_address)) {
        $_SESSION['error'] = 'Shipping address is required';
    } else {
        $orderController = new OrderController();
        $result = $orderController->createOrder($_SESSION['user_id'], $cartItems, $shipping_address);
        
        if ($result['success']) {
            $_SESSION['success'] = 'Order placed successfully! Order ID: #' . $result['order_id'];
            header('Location: order_details.php?id=' . $result['order_id']);
            exit;
        } else {
            $errorMsg = $result['message'] ?? implode(', ', $result['errors'] ?? ['Failed to place order']);
            $_SESSION['error'] = $errorMsg;
            // Log error for debugging
            error_log("Order creation failed: " . $errorMsg);
        }
    }
} else {
    // For GET request, just validate cart exists
    $cart = $_SESSION['cart'] ?? [];
    
    if (empty($cart)) {
        $_SESSION['error'] = 'Your cart is empty';
        header('Location: cart.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Supershop Management System</title>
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
                    <li><a href="cart.php">Cart</a></li>
                    <li><a href="orders.php">My Orders</a></li>
                    <li><a href="profile.php">Profile</a></li>
                    <li><a href="../logout.php">Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <div class="container">
            <div class="form-container">
                <h2>Checkout</h2>
                
                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-error"><?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="shipping_address">Shipping Address *</label>
                        <textarea id="shipping_address" name="shipping_address" rows="5" required placeholder="Enter your complete shipping address"></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-success" style="width: 100%; padding: 15px; font-size: 1.2rem;">Place Order</button>
                    <a href="cart.php" class="btn btn-secondary" style="width: 100%; margin-top: 10px; text-align: center; display: block;">Back to Cart</a>
                </form>
            </div>
        </div>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2024 Supershop Management System. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
