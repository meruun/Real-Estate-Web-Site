<?php
require_once '../helpers.php';

if (!isLoggedIn()) {
    header('Content-Type: application/json');
    echo json_encode([]);
    exit();
}

$user_id = $_SESSION['user_id'];

// Get user's saved filters
$stmt = $pdo->prepare("SELECT * FROM search_filters WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$filters = $stmt->fetchAll(PDO::FETCH_ASSOC);

header('Content-Type: application/json');
echo json_encode($filters);
?>