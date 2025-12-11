<?php
require_once '../helpers.php';

if (!isLoggedIn()) {
    redirect('../frontend/login.php');
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Get current user data
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Validate current password if changing password
    if (!empty($new_password)) {
        if (!password_verify($current_password, $user['password'])) {
            $_SESSION['error'] = 'Current password is incorrect.';
            redirect('../frontend/edit_user.php');
        }
        
        if ($new_password !== $confirm_password) {
            $_SESSION['error'] = 'New passwords do not match.';
            redirect('../frontend/edit_user.php');
        }
        
        if (strlen($new_password) < 6) {
            $_SESSION['error'] = 'New password must be at least 6 characters long.';
            redirect('../frontend/edit_user.php');
        }
        
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
    }
    
    // Check if email is already taken by another user
    if ($email !== $user['email']) {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $stmt->execute([$email, $user_id]);
        
        if ($stmt->fetch()) {
            $_SESSION['error'] = 'Email already taken by another user.';
            redirect('../frontend/edit_user.php');
        }
    }
    
    // Update user
    if (!empty($new_password)) {
        $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ?, password = ? WHERE id = ?");
        $params = [$name, $email, $hashed_password, $user_id];
    } else {
        $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ? WHERE id = ?");
        $params = [$name, $email, $user_id];
    }
    
    if ($stmt->execute($params)) {
        // Update session variables
        $_SESSION['name'] = $name;
        $_SESSION['email'] = $email;
        
        $_SESSION['message'] = 'Profile updated successfully!';
        redirect('../frontend/profile.php');
    } else {
        $_SESSION['error'] = 'Error updating profile. Please try again.';
        redirect('../frontend/edit_user.php');
    }
}
?>