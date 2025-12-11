<?php
require_once '../helpers.php';

if (!isLoggedIn()) {
    redirect('../frontend/login.php');
}

$user_id = $_SESSION['user_id'];

// Get password confirmation
$password = $_POST['password'] ?? '';

if (empty($password)) {
    $_SESSION['error'] = 'Password confirmation required.';
    redirect('../frontend/delete_user.php');
}

// Verify password
$stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!password_verify($password, $user['password'])) {
    $_SESSION['error'] = 'Incorrect password.';
    redirect('../frontend/delete_user.php');
}

// Delete user (cascade will delete their properties and filters)
$stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");

if ($stmt->execute([$user_id])) {
    // Destroy session
    session_destroy();
    
    $_SESSION['message'] = 'Your account has been deleted successfully.';
    redirect('../frontend/index.php');
} else {
    $_SESSION['error'] = 'Error deleting account. Please try again.';
    redirect('../frontend/delete_user.php');
}
?>