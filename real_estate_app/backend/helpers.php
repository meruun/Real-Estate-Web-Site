<?php
// backend/helpers.php

// Include database connection
require_once __DIR__ . '/db.php';

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

/**
 * Get PDO database connection
 * @return PDO
 */
function getPDOConnection() {
    global $pdo;
    return $pdo;
}

/**
 * Check if user is logged in
 * @return bool
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

/**
 * Check if user is admin
 * @return bool
 */
function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

/**
 * Redirect to a specific page
 * @param string $url The URL to redirect to
 */
function redirect($url) {
    header("Location: $url");
    exit();
}

/**
 * Get site content by section name
 * @param string $section The content section identifier
 * @return string The content or empty string if not found
 */
function getContent($section) {
    $pdo = getPDOConnection();
    try {
        $stmt = $pdo->prepare("SELECT content FROM site_content WHERE section = ?");
        $stmt->execute([$section]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? htmlspecialchars($result['content']) : '';
    } catch (PDOException $e) {
        error_log("Error getting content for section '$section': " . $e->getMessage());
        return '';
    }
}

/**
 * Sanitize input data to prevent XSS and SQL injection
 * @param mixed $data The data to sanitize
 * @return string The sanitized data
 */
function sanitize($data) {
    if (is_array($data)) {
        return array_map('sanitize', $data);
    }
    return htmlspecialchars(strip_tags(trim($data)));
}

/**
 * Format price with commas and dollar sign
 * @param float $price The price to format
 * @return string Formatted price
 */
function formatPrice($price) {
    return '$' . number_format($price, 2);
}

/**
 * Get the current URL with query parameters
 * @return string The current URL
 */
function getCurrentUrl() {
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
    $host = $_SERVER['HTTP_HOST'];
    $uri = $_SERVER['REQUEST_URI'];
    return $protocol . "://" . $host . $uri;
}

/**
 * Generate a random token for CSRF protection
 * @return string The generated token
 */
function generateCsrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Validate CSRF token
 * @param string $token The token to validate
 * @return bool True if valid, false otherwise
 */
function validateCsrfToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Get user information by ID
 * @param int $user_id The user ID
 * @return array|bool User data or false if not found
 */
function getUserById($user_id) {
    $pdo = getPDOConnection();
    try {
        $stmt = $pdo->prepare("SELECT id, name, email, role, created_at FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error getting user by ID: " . $e->getMessage());
        return false;
    }
}

/**
 * Check if a user owns a specific property
 * @param int $user_id The user ID
 * @param int $property_id The property ID
 * @return bool True if user owns the property, false otherwise
 */
function userOwnsProperty($user_id, $property_id) {
    $pdo = getPDOConnection();
    try {
        $stmt = $pdo->prepare("SELECT id FROM properties WHERE id = ? AND user_id = ?");
        $stmt->execute([$property_id, $user_id]);
        return $stmt->fetch() !== false;
    } catch (PDOException $e) {
        error_log("Error checking property ownership: " . $e->getMessage());
        return false;
    }
}

// CSRF protection for forms
function csrfField() {
    $token = generateCsrfToken();
    return '<input type="hidden" name="csrf_token" value="' . $token . '">';
}

// Check if request is AJAX
function isAjaxRequest() {
    return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
           strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
}

// JSON response helper
function jsonResponse($data, $status = 200) {
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit();
}