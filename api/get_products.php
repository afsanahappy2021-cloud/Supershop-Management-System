<?php
require_once '../config/config.php';
require_once '../controllers/ProductController.php';

header('Content-Type: application/json');

$productController = new ProductController();
$category = $_GET['category'] ?? '';
$products = $productController->getAllProducts('active');

if ($category) {
    $products = array_filter($products, function($product) use ($category) {
        return strtolower($product['category']) === strtolower($category);
    });
}

jsonResponse([
    'success' => true,
    'products' => array_values($products)
]);
