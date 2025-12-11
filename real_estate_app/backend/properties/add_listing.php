<?php
require_once '../helpers.php';

if (!isLoggedIn()) {
    redirect('../frontend/login.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize($_POST['title']);
    $description = sanitize($_POST['description']);
    $price = sanitize($_POST['price']);
    $address = sanitize($_POST['address']);
    $user_id = $_SESSION['user_id'];
    
    $stmt = $pdo->prepare("INSERT INTO properties (title, description, price, address, user_id) VALUES (?, ?, ?, ?, ?)");
    
    if ($stmt->execute([$title, $description, $price, $address, $user_id])) {
        $_SESSION['message'] = 'Property added successfully!';
        redirect('../frontend/listings.php');
    } else {
        $_SESSION['error'] = 'Error adding property. Please try again.';
        redirect('../frontend/add_listing.php');
    }
}
?>