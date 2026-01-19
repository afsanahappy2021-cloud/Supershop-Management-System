<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/OrderModel.php';
require_once __DIR__ . '/../models/ProductModel.php';

class OrderController {
    private $orderModel;
    private $productModel;
    
    public function __construct() {
        $this->orderModel = new OrderModel();
        $this->productModel = new ProductModel();
    }
    
    public function createOrder($user_id, $cart_items, $shipping_address) {
        if (empty($cart_items) || !is_array($cart_items)) {
            error_log("OrderController::createOrder - Empty or invalid cart_items");
            return ['success' => false, 'errors' => ['Cart is empty or invalid']];
        }

        if (empty($shipping_address)) {
            return ['success' => false, 'errors' => ['Shipping address is required']];
        }

        // Prepare minimal item data with validation
        $items = [];
        foreach ($cart_items as $index => $item) {
            if (!is_array($item) || !isset($item['product_id']) || !isset($item['quantity'])) {
                error_log("OrderController::createOrder - Invalid item at index $index: " . print_r($item, true));
                return ['success' => false, 'errors' => ['Invalid cart item structure']];
            }
            
            $product_id = (int)$item['product_id'];
            $quantity = (int)$item['quantity'];
            
            if ($product_id <= 0 || $quantity <= 0) {
                error_log("OrderController::createOrder - Invalid product_id or quantity: product_id=$product_id, quantity=$quantity");
                return ['success' => false, 'errors' => ['Invalid product ID or quantity']];
            }
            
            $items[] = [
                'product_id' => $product_id,
                'quantity'   => $quantity
            ];
        }
        
        if (empty($items)) {
            error_log("OrderController::createOrder - No valid items after processing");
            return ['success' => false, 'errors' => ['No valid items in cart']];
        }

        // ALL validation + stock update handled atomically in OrderModel
        $result = $this->orderModel->createOrder(
            $user_id,
            sanitize($shipping_address),
            $items
        );

        if ($result['success']) {
            unset($_SESSION['cart']);
        }

        return $result;
    }

    
    public function getOrdersByUserId($user_id) {
        return $this->orderModel->getOrdersByUserId($user_id);
    }
    
    public function getAllOrders() {
        return $this->orderModel->getAllOrders();
    }
    
    public function getOrderDetails($order_id) {
        $order = $this->orderModel->getOrderById($order_id);
        if ($order) {
            $order['items'] = $this->orderModel->getOrderItems($order_id);
        }
        return $order;
    }
    
    public function updateOrderStatus($id, $status) {
        return $this->orderModel->updateOrderStatus($id, $status);
    }
}

