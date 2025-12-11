<?php
require_once '../helpers.php';

if (!isLoggedIn()) {
    redirect('../frontend/login.php');
}

if (!isset($_GET['id'])) {
    redirect('../frontend/search.php');
}

$id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Check if the user owns this filter
$stmt = $pdo->prepare("SELECT * FROM search_filters WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $user_id]);
$filter = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$filter) {
    $_SESSION['error'] = 'Filter not found or you do not have permission to edit it.';
    redirect('../frontend/search.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate CSRF token
    if (!validateCsrfToken($_POST['csrf_token'])) {
        $_SESSION['error'] = 'Invalid CSRF token.';
        redirect("../frontend/edit_filter.php?id=$id");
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
    
    // Validation
    if (empty($filter_name)) {
        $_SESSION['error'] = 'Filter name is required.';
        redirect("../frontend/edit_filter.php?id=$id");
    }
    
    if ($min_price > $max_price) {
        $_SESSION['error'] = 'Minimum price cannot be greater than maximum price.';
        redirect("../frontend/edit_filter.php?id=$id");
    }
    
    // Update filter
    $stmt = $pdo->prepare("UPDATE search_filters SET filter_name = ?, min_price = ?, max_price = ?, bedrooms = ?, bathrooms = ?, min_area = ?, max_area = ?, property_type = ?, location = ?, updated_at = NOW() 
                          WHERE id = ? AND user_id = ?");
    
    if ($stmt->execute([$filter_name, $min_price, $max_price, $bedrooms, $bathrooms, $min_area, $max_area, $property_type, $location, $id, $user_id])) {
        $_SESSION['message'] = 'Search filter updated successfully!';
        redirect('../frontend/search.php');
    } else {
        $_SESSION['error'] = 'Error updating search filter. Please try again.';
        redirect("../frontend/edit_filter.php?id=$id");
    }
}
?>