<?php
require_once '../helpers.php';

if (!isLoggedIn() || !isAdmin()) {
    $_SESSION['error'] = 'You do not have permission to access this page.';
    redirect('../frontend/index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate CSRF token
    if (!validateCsrfToken($_POST['csrf_token'])) {
        $_SESSION['error'] = 'Invalid CSRF token.';
        redirect('../frontend/content_manager.php');
    }
    
    $section = sanitize($_POST['section']);
    $content = sanitize($_POST['content']);
    
    // Validation
    if (empty($section)) {
        $_SESSION['error'] = 'Section name is required.';
        redirect('../frontend/content_manager.php');
    }
    
    // Check if section already exists
    $stmt = $pdo->prepare("SELECT id FROM site_content WHERE section = ?");
    $stmt->execute([$section]);
    
    if ($stmt->fetch()) {
        $_SESSION['error'] = 'Section already exists.';
        redirect('../frontend/content_manager.php');
    }
    
    // Insert content
    $stmt = $pdo->prepare("INSERT INTO site_content (section, content) VALUES (?, ?)");
    
    if ($stmt->execute([$section, $content])) {
        $_SESSION['message'] = 'Content added successfully!';
        redirect('../frontend/content_manager.php');
    } else {
        $_SESSION['error'] = 'Error adding content. Please try again.';
        redirect('../frontend/content_manager.php');
    }
}
?>