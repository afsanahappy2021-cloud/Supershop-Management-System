<?php
require_once '../config/config.php';
requireManager();

require_once '../models/ProductModel.php';
require_once '../models/OrderModel.php';
require_once '../models/UserModel.php';

$productModel = new ProductModel();
$orderModel = new OrderModel();
$userModel = new UserModel();

$totalProducts = count($productModel->getAllProducts('all'));
$totalOrders = count($orderModel->getAllOrders());
$totalUsers = count($userModel->getAllUsers());
$pendingOrders = count(array_filter($orderModel->getAllOrders(), function($order) {
    return $order['status'] === 'pending';
}));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manager Dashboard - Supershop Management System</title>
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
                <h1>Manager Dashboard</h1>
                <p>Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?>!</p>
            </div>

            <div class="stats">
                <div class="stat-card">
                    <h3>Total Products</h3>
                    <div class="value"><?php echo $totalProducts; ?></div>
                </div>
                <div class="stat-card">
                    <h3>Total Orders</h3>
                    <div class="value"><?php echo $totalOrders; ?></div>
                </div>
                <div class="stat-card">
                    <h3>Total Users</h3>
                    <div class="value"><?php echo $totalUsers; ?></div>
                </div>
                <div class="stat-card">
                    <h3>Pending Orders</h3>
                    <div class="value"><?php echo $pendingOrders; ?></div>
                </div>
            </div>

            <div class="table-container">
                <h2>Recent Orders</h2>
                <?php
                $recentOrders = array_slice($orderModel->getAllOrders(), 0, 5);
                if (count($recentOrders) > 0):
                ?>
                <table>
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentOrders as $order): ?>
                        <tr>
                            <td>#<?php echo $order['id']; ?></td>
                            <td><?php echo htmlspecialchars($order['full_name'] ?? $order['username'] ?? 'N/A'); ?></td>
                            <td>$<?php echo number_format($order['total_amount'], 2); ?></td>
                            <td><span class="badge badge-info"><?php echo ucfirst($order['status']); ?></span></td>
                            <td><?php echo date('Y-m-d H:i', strtotime($order['created_at'])); ?></td>
                            <td><a href="order_details.php?id=<?php echo $order['id']; ?>" class="btn btn-small btn-primary">View</a></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php else: ?>
                <p>No orders found.</p>
                <?php endif; ?>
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

