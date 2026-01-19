<?php
require_once __DIR__ . '/../config/database.php';

class ProductModel {
    private $db;
    
    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }
    
    public function getAllProducts($status = 'active') {
        if ($status === 'all') {
            $result = $this->db->query("SELECT * FROM products ORDER BY created_at DESC");
        } else {
            $stmt = $this->db->prepare("SELECT * FROM products WHERE status = ? ORDER BY created_at DESC");
            $stmt->bind_param("s", $status);
            $stmt->execute();
            $result = $stmt->get_result();
        }
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    public function getProductById($id) {
        $stmt = $this->db->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    public function createProduct($name, $description, $price, $stock, $category, $image_path = null) {
        $stmt = $this->db->prepare("INSERT INTO products (name, description, price, stock, category, image_path) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssdiss", $name, $description, $price, $stock, $category, $image_path);
        return $stmt->execute();
    }
    
    public function updateProduct($id, $name, $description, $price, $stock, $category, $image_path = null) {
        if ($image_path) {
            $stmt = $this->db->prepare("UPDATE products SET name = ?, description = ?, price = ?, stock = ?, category = ?, image_path = ? WHERE id = ?");
            $stmt->bind_param("ssdissi", $name, $description, $price, $stock, $category, $image_path, $id);
        } else {
            $stmt = $this->db->prepare("UPDATE products SET name = ?, description = ?, price = ?, stock = ?, category = ? WHERE id = ?");
            $stmt->bind_param("ssdissi", $name, $description, $price, $stock, $category, $id);
        }
        return $stmt->execute();
    }
    
    public function deleteProduct($id) {
        $stmt = $this->db->prepare("DELETE FROM products WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
    
    public function updateProductStatus($id, $status) {
        $stmt = $this->db->prepare("UPDATE products SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $id);
        return $stmt->execute();
    }
    
    public function updateStock($id, $quantity) {
        $stmt = $this->db->prepare("UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?");
        $stmt->bind_param("iii", $quantity, $id, $quantity);
        if (!$stmt->execute()) {
            error_log("Failed to update stock: " . $stmt->error);
            return false;
        }
        // Check if any rows were affected
        if ($stmt->affected_rows === 0) {
            error_log("No rows affected when updating stock for product ID: $id");
            return false;
        }
        return true;
    }
}

