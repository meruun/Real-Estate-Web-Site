<?php
require_once '../helpers.php';

if (isLoggedIn()) {
    redirect('../frontend/index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    
    // Validation
    if (empty($email) || empty($password)) {
        $_SESSION['error'] = 'Email and password are required.';
        redirect('../frontend/login.php');
    }
    
    // Check if user exists
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user && password_verify($password, $user['password'])) {
        // Set session variables
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];
        
        $_SESSION['message'] = 'Login successful!';
        redirect('../frontend/index.php');
    } else {
        $_SESSION['error'] = 'Invalid email or password.';
        redirect('../frontend/login.php');
    }
}
?>