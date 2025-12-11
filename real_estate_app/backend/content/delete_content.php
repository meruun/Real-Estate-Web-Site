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

// Don't allow deletion of essential content
$essential_sections = ['welcome_heading', 'welcome_text', 'footer_text'];
if (in_array($content_item['section'], $essential_sections)) {
    $_SESSION['error'] = 'Cannot delete essential content sections.';
    redirect('../frontend/content_manager.php');
}

// Delete content
$stmt = $pdo->prepare("DELETE FROM site_content WHERE id = ?");

if ($stmt->execute([$id])) {
    $_SESSION['message'] = 'Content deleted successfully!';
} else {
    $_SESSION['error'] = 'Error deleting content. Please try again.';
}

redirect('../frontend/content_manager.php');
?>