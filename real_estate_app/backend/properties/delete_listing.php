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
    $_SESSION['error'] = 'You do not have permission to delete this property.';
    redirect('../frontend/listings.php');
}

$stmt = $pdo->prepare("DELETE FROM properties WHERE id = ?");

if ($stmt->execute([$id])) {
    $_SESSION['message'] = 'Property deleted successfully!';
} else {
    $_SESSION['error'] = 'Error deleting property. Please try again.';
}

redirect('../frontend/listings.php');
?>