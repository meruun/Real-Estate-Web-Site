<?php
require_once '../helpers.php';

if (!isLoggedIn()) {
    redirect('../frontend/login.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate CSRF token
    if (!validateCsrfToken($_POST['csrf_token'])) {
        $_SESSION['error'] = 'Invalid CSRF token.';
        redirect('../frontend/search.php');
    }
    
    $filter_name = sanitize($_POST['filter_name']);
    $min_price = !empty($_POST['min_price']) ? (float)$_POST['min_price'] : 0;
    $max_price = !empty($_POST['max_price']) ? (float)$_POST['max_price'] : 999999999.99;
    $bedrooms = !empty($_POST['bedrooms']) ? (int)$_POST['bedrooms'] : 0;
    $bathrooms = !empty($_POST['bathrooms']) ? (int)$_POST['bathrooms'] : 0;
    $min_area = !empty($_POST['min_area']) ? (int)$_POST['min_area'] : 0;
    $max_area = !empty($_POST['max_area']) ? (int)$_POST['max_area'] : 999999;
    $property_type = sanitize($_POST['property_type']);
    $location = sanitize($_POST['location']);
    $user_id = $_SESSION['user_id'];
    
    // Validation
    if (empty($filter_name)) {
        $_SESSION['error'] = 'Filter name is required.';
        redirect('../frontend/search.php');
    }
    
    if ($min_price > $max_price) {
        $_SESSION['error'] = 'Minimum price cannot be greater than maximum price.';
        redirect('../frontend/search.php');
    }
    
    // Insert filter
    $stmt = $pdo->prepare("INSERT INTO search_filters (user_id, filter_name, min_price, max_price, bedrooms, bathrooms, min_area, max_area, property_type, location) 
                          VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    if ($stmt->execute([$user_id, $filter_name, $min_price, $max_price, $bedrooms, $bathrooms, $min_area, $max_area, $property_type, $location])) {
        $_SESSION['message'] = 'Search filter saved successfully!';
        redirect('../frontend/search.php');
    } else {
        $_SESSION['error'] = 'Error saving search filter. Please try again.';
        redirect('../frontend/search.php');
    }
}
?>