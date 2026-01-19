<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/UserModel.php';

class AuthController {
    private $userModel;
    
    public function __construct() {
        $this->userModel = new UserModel();
    }
    
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = sanitize($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';
            
            // Backend validation
            $errors = [];
            if (empty($username)) {
                $errors[] = 'Username is required';
            }
            if (empty($password)) {
                $errors[] = 'Password is required';
            }
            
            if (!empty($errors)) {
                $_SESSION['error'] = implode(', ', $errors);
                header('Location: ' . BASE_URL . 'index.php');
                exit;
            }
            
            $result = $this->userModel->login($username, $password);
            
            if ($result['success']) {
                $_SESSION['user_id'] = $result['user']['id'];
                $_SESSION['username'] = $result['user']['username'];
                $_SESSION['user_type'] = $result['user']['user_type'];
                $_SESSION['full_name'] = $result['user']['full_name'];
                
                if ($result['user']['user_type'] === 'manager') {
                    header('Location: ' . BASE_URL . 'manager/dashboard.php');
                } else {
                    header('Location: ' . BASE_URL . 'customer/dashboard.php');
                }
                exit;
            } else {
                $_SESSION['error'] = $result['message'];
                header('Location: ' . BASE_URL . 'index.php');
                exit;
            }
        }
    }
    
    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = sanitize($_POST['username'] ?? '');
            $email = sanitize($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $confirm_password = $_POST['confirm_password'] ?? '';
            $full_name = sanitize($_POST['full_name'] ?? '');
            
            // Backend validation
            $errors = [];
            if (empty($username)) {
                $errors[] = 'Username is required';
            } elseif (strlen($username) < 3) {
                $errors[] = 'Username must be at least 3 characters';
            }
            if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Valid email is required';
            }
            if (empty($password)) {
                $errors[] = 'Password is required';
            } elseif (strlen($password) < 6) {
                $errors[] = 'Password must be at least 6 characters';
            }
            if ($password !== $confirm_password) {
                $errors[] = 'Passwords do not match';
            }
            if (empty($full_name)) {
                $errors[] = 'Full name is required';
            }
            
            if (!empty($errors)) {
                $_SESSION['error'] = implode(', ', $errors);
                header('Location: ' . BASE_URL . 'register.php');
                exit;
            }
            
            $result = $this->userModel->register($username, $email, $password, $full_name);
            
            if ($result['success']) {
                $_SESSION['success'] = $result['message'];
                header('Location: ' . BASE_URL . 'index.php');
                exit;
            } else {
                $_SESSION['error'] = $result['message'];
                header('Location: ' . BASE_URL . 'register.php');
                exit;
            }
        }
    }
    
    public function logout() {
        session_destroy();
        header('Location: ' . BASE_URL . 'index.php');
        exit;
    }
}

