<?php
require_once '../config/config.php';
requireManager();

require_once '../controllers/ProductController.php';

$productController = new ProductController();
$product = null;
$isEdit = false;

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $product = $productController->getProductById($_GET['id']);
    if ($product) {
        $isEdit = true;
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = $_POST;
    
    if ($isEdit && isset($_GET['id'])) {
        $result = $productController->updateProduct($_GET['id'], $data);
    } else {
        $result = $productController->createProduct($data);
    }
    
    if ($result['success']) {
        $_SESSION['success'] = $result['message'];
        header('Location: products.php');
        exit;
    } else {
        $_SESSION['error'] = implode(', ', $result['errors'] ?? [$result['message'] ?? 'Operation failed']);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $isEdit ? 'Edit' : 'Add'; ?> Product - Supershop Management System</title>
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
            <div class="form-container">
                <h2><?php echo $isEdit ? 'Edit' : 'Add'; ?> Product</h2>
                
                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-error"><?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></div>
                <?php endif; ?>
                
                <form method="POST" action="" onsubmit="return validateProductForm()">
                    <div class="form-group">
                        <label for="name">Product Name *</label>
                        <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($product['name'] ?? ''); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" rows="4"><?php echo htmlspecialchars($product['description'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="price">Price *</label>
                        <input type="number" id="price" name="price" step="0.01" min="0" value="<?php echo htmlspecialchars($product['price'] ?? ''); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="stock">Stock Quantity *</label>
                        <input type="number" id="stock" name="stock" min="0" value="<?php echo htmlspecialchars($product['stock'] ?? ''); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="category">Category *</label>
                        <input type="text" id="category" name="category" value="<?php echo htmlspecialchars($product['category'] ?? ''); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="image_path">Image Path (URL)</label>
                        <input type="text" id="image_path" name="image_path" value="<?php echo htmlspecialchars($product['image_path'] ?? ''); ?>">
                    </div>
                    
                    <button type="submit" class="btn btn-primary"><?php echo $isEdit ? 'Update' : 'Create'; ?> Product</button>
                    <a href="products.php" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2026 Supershop Management System. All rights reserved.</p>
        </div>
    </footer>

    <script src="../assets/js/main.js"></script>
</body>
</html>
