<?php
require_once '../helpers.php';

// Get all site content
$stmt = $pdo->prepare("SELECT * FROM site_content ORDER BY section");
$stmt->execute();
$content = $stmt->fetchAll(PDO::FETCH_ASSOC);

header('Content-Type: application/json');
echo json_encode($content);
?>