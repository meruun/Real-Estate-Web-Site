<?php
require_once '../helpers.php';

if (!isLoggedIn()) {
    redirect('../frontend/login.php');
}

if (!isset($_GET['id'])) {
    redirect('../frontend/listings.php');
}

$id = $_GET['id'];

// Check if the user owns this property or is admin
$stmt = $pdo->prepare("SELECT * FROM properties WHERE id = ?");
$stmt->execute([$id]);
$property = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$property || ($property['user_id'] != $_SESSION['user_id'] && !isAdmin())) {
    $_SESSION['error'] = 'You do not have permission to edit this property.';
    redirect('../frontend/listings.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize($_POST['title']);
    $description = sanitize($_POST['description']);
    $price = sanitize($_POST['price']);
    $address = sanitize($_POST['address']);
    
    $stmt = $pdo->prepare("UPDATE properties SET title = ?, description = ?, price = ?, address = ? WHERE id = ?");
    
    if ($stmt->execute([$title, $description, $price, $address, $id])) {
        $_SESSION['message'] = 'Property updated successfully!';
        redirect('../frontend/listings.php');
    } else {
        $_SESSION['error'] = 'Error updating property. Please try again.';
        redirect("../frontend/edit_listing.php?id=$id");
    }
}
?>