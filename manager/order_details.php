<?php
require_once '../config/config.php';
requireManager();

require_once '../controllers/OrderController.php';

$orderController = new OrderController();

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: orders.php');
    exit;
}

$order = $orderController->getOrderDetails($_GET['id']);

if (!$order) {
    $_SESSION['error'] = 'Order not found';
    header('Location: orders.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details - Supershop Management System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <div class="logo">Supershop Management System - Manager</div>
            <nav>
                <ul>
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="products.php">Products</a></li>
                    <li><a href="orders.php">Orders</a></li>
                    <li><a href="users.php">Users</a></li>
                    <li><a href="../logout.php">Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <div class="container">
            <div class="dashboard-header">
                <h1>Order Details #<?php echo $order['id']; ?></h1>
                <a href="orders.php" class="btn btn-secondary">Back to Orders</a>
            </div>

            <div class="table-container">
                <h3>Order Information</h3>
                <table>
                    <tr>
                        <th>Order ID</th>
                        <td>#<?php echo $order['id']; ?></td>
                    </tr>
                    <tr>
                        <th>Customer</th>
                        <td><?php echo htmlspecialchars($order['full_name'] ?? $order['username'] ?? 'N/A'); ?></td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td><?php echo htmlspecialchars($order['email'] ?? 'N/A'); ?></td>
                    </tr>
                    <tr>
                        <th>Total Amount</th>
                        <td>$<?php echo number_format($order['total_amount'], 2); ?></td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td><span class="badge badge-info"><?php echo ucfirst($order['status']); ?></span></td>
                    </tr>
                    <tr>
                        <th>Shipping Address</th>
                        <td><?php echo nl2br(htmlspecialchars($order['shipping_address'])); ?></td>
                    </tr>
                    <tr>
                        <th>Order Date</th>
                        <td><?php echo date('Y-m-d H:i:s', strtotime($order['created_at'])); ?></td>
                    </tr>
                </table>

                <h3 style="margin-top: 30px;">Order Items</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Quantity</th>
                            <th>Price</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($order['items'] as $item): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($item['product_name']); ?></td>
                            <td><?php echo $item['quantity']; ?></td>
                            <td>$<?php echo number_format($item['price'], 2); ?></td>
                            <td>$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <tr>
                            <td colspan="3" style="text-align: right; font-weight: bold;">Total:</td>
                            <td style="font-weight: bold;">$<?php echo number_format($order['total_amount'], 2); ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2026 Supershop Management System. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
