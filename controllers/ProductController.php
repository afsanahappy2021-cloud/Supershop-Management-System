<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/ProductModel.php';

class ProductController {
    private $productModel;
    
    public function __construct() {
        $this->productModel = new ProductModel();
    }
    
    public function getAllProducts($status = 'active') {
        return $this->productModel->getAllProducts($status);
    }
    
    public function getProductById($id) {
        return $this->productModel->getProductById($id);
    }
    
    public function createProduct($data) {
        $errors = [];
        
        if (empty($data['name'])) {
            $errors[] = 'Product name is required';
        }
        if (empty($data['price']) || !is_numeric($data['price']) || $data['price'] <= 0) {
            $errors[] = 'Valid price is required';
        }
        if (empty($data['stock']) || !is_numeric($data['stock']) || $data['stock'] < 0) {
            $errors[] = 'Valid stock quantity is required';
        }
        if (empty($data['category'])) {
            $errors[] = 'Category is required';
        }
        
        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }
        
        $result = $this->productModel->createProduct(
            sanitize($data['name']),
            sanitize($data['description'] ?? ''),
            $data['price'],
            $data['stock'],
            sanitize($data['category']),
            $data['image_path'] ?? null
        );
        
        return ['success' => $result, 'message' => $result ? 'Product created successfully' : 'Failed to create product'];
    }
    
    public function updateProduct($id, $data) {
        $errors = [];
        
        if (empty($data['name'])) {
            $errors[] = 'Product name is required';
        }
        if (empty($data['price']) || !is_numeric($data['price']) || $data['price'] <= 0) {
            $errors[] = 'Valid price is required';
        }
        if (empty($data['stock']) || !is_numeric($data['stock']) || $data['stock'] < 0) {
            $errors[] = 'Valid stock quantity is required';
        }
        if (empty($data['category'])) {
            $errors[] = 'Category is required';
        }
        
        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }
        
        $result = $this->productModel->updateProduct(
            $id,
            sanitize($data['name']),
            sanitize($data['description'] ?? ''),
            $data['price'],
            $data['stock'],
            sanitize($data['category']),
            $data['image_path'] ?? null
        );
        
        return ['success' => $result, 'message' => $result ? 'Product updated successfully' : 'Failed to update product'];
    }
    
    public function deleteProduct($id) {
        return $this->productModel->deleteProduct($id);
    }
}

