<?php
// Start output buffering to catch any errors
if (!ob_get_level()) {
    ob_start();
}

require_once '../config/config.php';

// Check if user is logged in and is a customer
if (!isLoggedIn() || !isCustomer()) {
    // Clear any output
    ob_clean();
    header('Content-Type: application/json');
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Authentication required']);
    exit;
}

// Clear any output before setting headers
ob_clean();

header('Content-Type: application/json');

require_once '../models/ProductModel.php';

$productModel = new ProductModel();

// Get cart count
if (isset($_GET['action']) && $_GET['action'] === 'get_count') {
    $cart = $_SESSION['cart'] ?? [];
    jsonResponse([
        'success' => true,
        'count' => array_sum($cart)
    ]);
}

// Handle POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rawInput = file_get_contents('php://input');
    $data = json_decode($rawInput, true);
    
    // Check if JSON decode was successful
    if (json_last_error() !== JSON_ERROR_NONE) {
        jsonResponse(['success' => false, 'message' => 'Invalid JSON data: ' . json_last_error_msg()], 400);
    }
    
    $action = $data['action'] ?? '';
    $productId = isset($data['product_id']) ? intval($data['product_id']) : 0;
    
    if ($productId <= 0) {
        jsonResponse(['success' => false, 'message' => 'Invalid product ID'], 400);
    }
    
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    switch ($action) {
        case 'add':
            $quantity = isset($data['quantity']) ? intval($data['quantity']) : 1;
            $product = $productModel->getProductById($productId);
            
            if (!$product) {
                jsonResponse(['success' => false, 'message' => 'Product not found'], 400);
            }
            
            if ($product['status'] !== 'active') {
                jsonResponse(['success' => false, 'message' => 'Product is not available'], 400);
            }
            
            $currentQuantity = isset($_SESSION['cart'][$productId]) ? intval($_SESSION['cart'][$productId]) : 0;
            $newQuantity = $currentQuantity + $quantity;
            
            if ($product['stock'] < $newQuantity) {
                jsonResponse(['success' => false, 'message' => 'Insufficient stock. Available: ' . $product['stock']], 400);
            }
            
            $_SESSION['cart'][$productId] = $newQuantity;
            jsonResponse(['success' => true, 'message' => 'Product added to cart', 'cart_count' => array_sum($_SESSION['cart'])]);
            break;
            
        case 'update':
            $quantity = isset($data['quantity']) ? intval($data['quantity']) : 1;
            $product = $productModel->getProductById($productId);
            
            if (!$product || $product['status'] !== 'active') {
                jsonResponse(['success' => false, 'message' => 'Product not available'], 400);
            }
            
            if ($quantity <= 0) {
                unset($_SESSION['cart'][$productId]);
            } else {
                if ($product['stock'] < $quantity) {
                    jsonResponse(['success' => false, 'message' => 'Insufficient stock'], 400);
                }
                $_SESSION['cart'][$productId] = $quantity;
            }
            jsonResponse(['success' => true, 'message' => 'Cart updated']);
            break;
            
        case 'remove':
            unset($_SESSION['cart'][$productId]);
            jsonResponse(['success' => true, 'message' => 'Product removed from cart']);
            break;
            
        default:
            jsonResponse(['success' => false, 'message' => 'Invalid action: ' . $action], 400);
    }
}

jsonResponse(['success' => false, 'message' => 'Invalid request method'], 400);
