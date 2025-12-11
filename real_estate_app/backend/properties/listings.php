<?php
require_once '../helpers.php';

// Get all properties or filtered properties
$whereClause = '';
$params = [];

if (isset($_GET['min_price']) && !empty($_GET['min_price'])) {
    $whereClause .= ' AND price >= ?';
    $params[] = $_GET['min_price'];
}

if (isset($_GET['max_price']) && !empty($_GET['max_price'])) {
    $whereClause .= ' AND price <= ?';
    $params[] = $_GET['max_price'];
}

if (isset($_GET['location']) && !empty($_GET['location'])) {
    $whereClause .= ' AND address LIKE ?';
    $params[] = '%' . $_GET['location'] . '%';
}

$sql = "SELECT p.*, u.name as user_name FROM properties p 
        JOIN users u ON p.user_id = u.id 
        WHERE 1=1 $whereClause 
        ORDER BY p.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$properties = $stmt->fetchAll(PDO::FETCH_ASSOC);

header('Content-Type: application/json');
echo json_encode($properties);
?>