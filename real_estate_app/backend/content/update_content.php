<?php
require_once '../helpers.php';

if (!isLoggedIn() || !isAdmin()) {
    $_SESSION['error'] = 'You do not have permission to access this page.';
    redirect('../frontend/index.php');
}

if (!isset($_GET['id'])) {
    redirect('../frontend/content_manager.php');
}

$id = $_GET['id'];

// Check if content exists
$stmt = $pdo->prepare("SELECT * FROM site_content WHERE id = ?");
$stmt->execute([$id]);
$content_item = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$content_item) {
    $_SESSION['error'] = 'Content not found.';
    redirect('../frontend/content_manager.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate CSRF token
    if (!validateCsrfToken($_POST['csrf_token'])) {
        $_SESSION['error'] = 'Invalid CSRF token.';
        redirect("../frontend/edit_content.php?id=$id");
    }
    
    $section = sanitize($_POST['section']);
    $content = sanitize($_POST['content']);
    
    // Validation
    if (empty($section)) {
        $_SESSION['error'] = 'Section name is required.';
        redirect("../frontend/edit_content.php?id=$id");
    }
    
    // Check if section already exists (excluding current item)
    $stmt = $pdo->prepare("SELECT id FROM site_content WHERE section = ? AND id != ?");
    $stmt->execute([$section, $id]);
    
    if ($stmt->fetch()) {
        $_SESSION['error'] = 'Section already exists.';
        redirect("../frontend/edit_content.php?id=$id");
    }
    
    // Update content
    $stmt = $pdo->prepare("UPDATE site_content SET section = ?, content = ?, updated_at = NOW() WHERE id = ?");
    
    if ($stmt->execute([$section, $content, $id])) {
        $_SESSION['message'] = 'Content updated successfully!';
        redirect('../frontend/content_manager.php');
    } else {
        $_SESSION['error'] = 'Error updating content. Please try again.';
        redirect("../frontend/edit_content.php?id=$id");
    }
}
?>