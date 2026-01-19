<?php
require_once '../config/config.php';
requireManager();

require_once '../controllers/ProductController.php';

$productController = new ProductController();
$products = $productController->getAllProducts('all');

// Handle delete
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    if ($productController->deleteProduct($_GET['delete'])) {
        $_SESSION['success'] = 'Product deleted successfully';
        header('Location: products.php');
        exit;
    } else {
        $_SESSION['error'] = 'Failed to delete product';
    }
}

// Handle status update
if (isset($_GET['toggle_status']) && is_numeric($_GET['toggle_status'])) {
    $product = $productController->getProductById($_GET['toggle_status']);
    if ($product) {
        $newStatus = $product['status'] === 'active' ? 'inactive' : 'active';
        $productModel = new ProductModel();
        if ($productModel->updateProductStatus($_GET['toggle_status'], $newStatus)) {
            $_SESSION['success'] = 'Product status updated';
            header('Location: products.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products - Supershop Management System</title>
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
                <h1>Manage Products</h1>
                <a href="product_form.php" class="btn btn-primary">Add New Product</a>
            </div>

            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></div>
            <?php endif; ?>
            
            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?></div>
            <?php endif; ?>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($products) > 0): ?>
                            <?php foreach ($products as $product): ?>
                            <tr>
                                <td><?php echo $product['id']; ?></td>
                                <td><?php echo htmlspecialchars($product['name']); ?></td>
                                <td><?php echo htmlspecialchars($product['category']); ?></td>
                                <td>$<?php echo number_format($product['price'], 2); ?></td>
                                <td><?php echo $product['stock']; ?></td>
                                <td>
                                    <span class="badge <?php echo $product['status'] === 'active' ? 'badge-success' : 'badge-danger'; ?>">
                                        <?php echo ucfirst($product['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="product_form.php?id=<?php echo $product['id']; ?>" class="btn btn-small btn-primary">Edit</a>
                                    <a href="?toggle_status=<?php echo $product['id']; ?>" class="btn btn-small btn-secondary">Toggle Status</a>
                                    <a href="?delete=<?php echo $product['id']; ?>" class="btn btn-small btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" style="text-align: center;">No products found.</td>
                            </tr>
                        <?php endif; ?>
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

