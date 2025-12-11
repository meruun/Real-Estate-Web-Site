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
    $_SESSION['error'] = 'Filter not found or you do not have permission to delete it.';
    redirect('../frontend/search.php');
}

// Delete filter
$stmt = $pdo->prepare("DELETE FROM search_filters WHERE id = ? AND user_id = ?");

if ($stmt->execute([$id, $user_id])) {
    $_SESSION['message'] = 'Search filter deleted successfully!';
} else {
    $_SESSION['error'] = 'Error deleting search filter. Please try again.';
}

redirect('../frontend/search.php');
?>