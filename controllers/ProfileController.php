<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/UserModel.php';

class ProfileController {
    private $userModel;
    
    public function __construct() {
        $this->userModel = new UserModel();
    }
    
    public function viewProfile() {
        requireLogin();
        return $this->userModel->getUserProfile($_SESSION['user_id']);
    }
    
    public function updateProfile() {
        requireLogin();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $full_name = sanitize($_POST['full_name'] ?? '');
            
            if (empty($full_name)) {
                return ['success' => false, 'message' => 'Full name is required'];
            }
            
            $result = $this->userModel->updateProfile($_SESSION['user_id'], $full_name);
            
            if ($result['success']) {
                $_SESSION['full_name'] = $full_name;
            }
            
            return $result;
        }
    }
    
    public function changePassword() {
        requireLogin();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $current = $_POST['current_password'] ?? '';
            $new = $_POST['new_password'] ?? '';
            $confirm = $_POST['confirm_password'] ?? '';
            
            if (empty($current) || empty($new) || empty($confirm)) {
                return ['success' => false, 'message' => 'All fields required'];
            }
            
            if (strlen($new) < 6) {
                return ['success' => false, 'message' => 'Password must be 6+ characters'];
            }
            
            if ($new !== $confirm) {
                return ['success' => false, 'message' => 'Passwords do not match'];
            }
            
            return $this->userModel->changePassword($_SESSION['user_id'], $current, $new);
        }
    }
}
