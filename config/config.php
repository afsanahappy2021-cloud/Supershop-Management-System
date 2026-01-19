<?php
// Application Configuration
session_start();

// Error reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Base URL
define('BASE_URL', 'http://localhost/supershop/');
define('BASE_PATH', __DIR__ . '/../');

// Include database
require_once __DIR__ . '/database.php';

// Helper functions
function isLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['user_type']);
}

function isManager() {
    return isLoggedIn() && $_SESSION['user_type'] === 'manager';
}

function isCustomer() {
    return isLoggedIn() && $_SESSION['user_type'] === 'customer';
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ' . BASE_URL . 'index.php');
        exit;
    }
}

function requireManager() {
    if (!isLoggedIn()) {
        header('Location: ' . BASE_URL . 'index.php');
        exit;
    }
    if (!isManager()) {
        // Clear invalid session and redirect
        session_destroy();
        header('Location: ' . BASE_URL . 'index.php');
        exit;
    }
}

function requireCustomer() {
    if (!isLoggedIn()) {
        header('Location: ' . BASE_URL . 'index.php');
        exit;
    }
    if (!isCustomer()) {
        // Clear invalid session and redirect
        session_destroy();
        header('Location: ' . BASE_URL . 'index.php');
        exit;
    }
}

function sanitize($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

function jsonResponse($data, $status = 200) {
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

