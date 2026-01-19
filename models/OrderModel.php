<?php
require_once __DIR__ . '/../config/database.php';

class OrderModel {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    public function createOrder($user_id, $shipping_address, $items) {
        // Validate inputs
        if (empty($items) || !is_array($items)) {
            error_log("OrderModel::createOrder - Invalid items. Type: " . gettype($items) . ", Value: " . print_r($items, true));
            return [
                'success' => false,
                'message' => 'Invalid items array. Items must be a non-empty array.',
                'errors' => ['Invalid items array. Items must be a non-empty array.']
            ];
        }
        
        // Validate each item has required fields
        foreach ($items as $index => $item) {
            if (!is_array($item) || !isset($item['product_id']) || !isset($item['quantity'])) {
                error_log("OrderModel::createOrder - Invalid item at index $index: " . print_r($item, true));
                return [
                    'success' => false,
                    'message' => 'Invalid item structure. Each item must have product_id and quantity.',
                    'errors' => ['Invalid item structure at index ' . $index]
                ];
            }
        }

        try {
            $this->db->begin_transaction();

            // 1. Lock products using prepared statement
            $productIds = array_column($items, 'product_id');
            
            if (empty($productIds) || !is_array($productIds)) {
                throw new Exception("No products in order or invalid product IDs");
            }
            
            // Use prepared statement to avoid SQL injection and improve reliability
            $placeholders = str_repeat('?,', count($productIds) - 1) . '?';
            $lockStmt = $this->db->prepare(
                "SELECT id, name, price, stock 
                 FROM products 
                 WHERE id IN ($placeholders) AND status = 'active'
                 FOR UPDATE"
            );
            
            if (!$lockStmt) {
                throw new Exception("Failed to prepare product lock statement: " . $this->db->error);
            }
            
            $types = str_repeat('i', count($productIds));
            $lockStmt->bind_param($types, ...$productIds);
            
            if (!$lockStmt->execute()) {
                throw new Exception("Failed to lock products: " . $lockStmt->error);
            }
            
            $result = $lockStmt->get_result();
            $products = [];
            
            while ($row = $result->fetch_assoc()) {
                $products[$row['id']] = $row;
            }
            
            if (count($products) !== count($items)) {
                throw new Exception("One or more products are unavailable");
            }

            // 2. Validate stock & calculate total
            $total_amount = 0;

            foreach ($items as $item) {
                $pid = $item['product_id'];
                $qty = $item['quantity'];

                if ($products[$pid]['stock'] < $qty) {
                    throw new Exception("Insufficient stock for " . $products[$pid]['name']);
                }

                $total_amount += $products[$pid]['price'] * $qty;
            }

            // 3. Create order
            $stmt = $this->db->prepare(
                "INSERT INTO orders (user_id, total_amount, shipping_address, status, created_at)
                 VALUES (?, ?, ?, 'pending', NOW())"
            );
            
            if (!$stmt) {
                throw new Exception("Failed to prepare order statement: " . $this->db->error);
            }
            
            $stmt->bind_param("ids", $user_id, $total_amount, $shipping_address);
            
            if (!$stmt->execute()) {
                throw new Exception("Failed to create order: " . $stmt->error);
            }

            $order_id = $this->db->insert_id;
            
            if ($order_id <= 0) {
                throw new Exception("Failed to get order ID");
            }

            // 4. Insert items + update stock
            $itemStmt = $this->db->prepare(
                "INSERT INTO order_items (order_id, product_id, quantity, price)
                 VALUES (?, ?, ?, ?)"
            );
            
            if (!$itemStmt) {
                throw new Exception("Failed to prepare order items statement: " . $this->db->error);
            }

            $stockStmt = $this->db->prepare(
                "UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?"
            );
            
            if (!$stockStmt) {
                throw new Exception("Failed to prepare stock update statement: " . $this->db->error);
            }

            foreach ($items as $item) {
                $pid = (int)$item['product_id'];
                $qty = (int)$item['quantity'];
                $price = $products[$pid]['price'];

                $itemStmt->bind_param("iiid", $order_id, $pid, $qty, $price);
                if (!$itemStmt->execute()) {
                    throw new Exception("Failed to insert order item: " . $itemStmt->error);
                }

                $stockStmt->bind_param("iii", $qty, $pid, $qty);
                if (!$stockStmt->execute()) {
                    throw new Exception("Failed to update stock for product ID $pid: " . $stockStmt->error);
                }
                
                if ($stockStmt->affected_rows === 0) {
                    throw new Exception("Stock update failed - insufficient stock for product ID $pid");
                }
            }

            // 5. Commit
            $this->db->commit();

            return [
                'success' => true,
                'order_id' => $order_id
            ];

        } catch (mysqli_sql_exception $e) {
            @$this->db->rollback();
            return [
                'success' => false,
                'message' => 'Database error: ' . $e->getMessage(),
                'errors' => ['Database error: ' . $e->getMessage()]
            ];
        } catch (Exception $e) {
            @$this->db->rollback();
            return [
                'success' => false,
                'message' => $e->getMessage(),
                'errors' => [$e->getMessage()]
            ];
        }
    }

    /* ===== Other methods unchanged ===== */

    public function getOrdersByUserId($user_id) {
        $stmt = $this->db->prepare(
            "SELECT o.*, COUNT(oi.id) item_count
             FROM orders o
             LEFT JOIN order_items oi ON o.id = oi.order_id
             WHERE o.user_id = ?
             GROUP BY o.id
             ORDER BY o.created_at DESC"
        );
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getOrderById($id) {
        $stmt = $this->db->prepare(
            "SELECT o.*, u.username, u.full_name, u.email
             FROM orders o
             JOIN users u ON o.user_id = u.id
             WHERE o.id = ?"
        );
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function getOrderItems($order_id) {
        $stmt = $this->db->prepare(
            "SELECT oi.*, p.name as product_name, p.image_path
             FROM order_items oi
             JOIN products p ON oi.product_id = p.id
             WHERE oi.order_id = ?"
        );
        $stmt->bind_param("i", $order_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    
    public function getAllOrders() {
        $result = $this->db->query(
            "SELECT o.*, u.username, u.full_name, COUNT(oi.id) as item_count 
             FROM orders o 
             LEFT JOIN users u ON o.user_id = u.id 
             LEFT JOIN order_items oi ON o.id = oi.order_id 
             GROUP BY o.id 
             ORDER BY o.created_at DESC"
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    public function updateOrderStatus($id, $status) {
        $stmt = $this->db->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $id);
        return $stmt->execute();
    }
}
