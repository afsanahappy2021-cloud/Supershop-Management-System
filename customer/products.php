<?php
require_once '../config/config.php';
requireCustomer();

require_once '../controllers/ProductController.php';

$productController = new ProductController();
$category = $_GET['category'] ?? '';
$products = $productController->getAllProducts('active');

// Filter by category if specified
if ($category) {
    $products = array_filter($products, function($product) use ($category) {
        return strtolower($product['category']) === strtolower($category);
    });
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products - Supershop Management System</title>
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
                    <li><a href="cart.php">Cart (<span id="cart-count">0</span>)</a></li>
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
                <h1>Products</h1>
                <div>
                    <select id="category-filter" onchange="filterByCategory()" style="padding: 10px;">
                        <option value="">All Categories</option>
                        <option value="Electronics" <?php echo $category === 'Electronics' ? 'selected' : ''; ?>>Electronics</option>
                        <option value="Clothing" <?php echo $category === 'Clothing' ? 'selected' : ''; ?>>Clothing</option>
                        <option value="Footwear" <?php echo $category === 'Footwear' ? 'selected' : ''; ?>>Footwear</option>
                        <option value="Accessories" <?php echo $category === 'Accessories' ? 'selected' : ''; ?>>Accessories</option>
                    </select>
                </div>
            </div>

            <div id="products-container" class="product-grid">
                <?php if (count($products) > 0): ?>
                    <?php foreach ($products as $product): ?>
                    <div class="product-card">
                        <div class="product-image">
                            <?php if ($product['image_path']): ?>
                                <img src="<?php echo htmlspecialchars($product['image_path']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" style="width:100%;height:100%;object-fit:cover;">
                            <?php else: ?>
                                No Image
                            <?php endif; ?>
                        </div>
                        <div class="product-info">
                            <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                            <p class="price">$<?php echo number_format($product['price'], 2); ?></p>
                            <p class="stock">Stock: <?php echo $product['stock']; ?></p>
                            <p><?php echo htmlspecialchars(substr($product['description'] ?? '', 0, 100)); ?><?php echo strlen($product['description'] ?? '') > 100 ? '...' : ''; ?></p>
                            <?php if ($product['stock'] > 0): ?>
                                <button class="btn btn-primary" onclick="addToCart(<?php echo $product['id']; ?>)">Add to Cart</button>
                            <?php else: ?>
                                <button class="btn btn-secondary" disabled>Out of Stock</button>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>No products found.</p>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2026 Supershop Management System. All rights reserved.</p>
        </div>
    </footer>

    <script src="../assets/js/main.js"></script>
    <script>
        function filterByCategory() {
            const category = document.getElementById('category-filter').value;
            window.location.href = 'products.php' + (category ? '?category=' + encodeURIComponent(category) : '');
        }
        updateCartCount();
    </script>
</body>
</html>
