<?php
require_once '../backend/helpers.php';

if (!isset($_GET['id'])) {
    redirect('listings.php');
}

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT p.*, u.name as user_name FROM properties p 
                      JOIN users u ON p.user_id = u.id 
                      WHERE p.id = ?");
$stmt->execute([$id]);
$property = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$property) {
    $_SESSION['error'] = 'Property not found.';
    redirect('listings.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($property['title']) ?> - Real Estate App</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <?php include 'header.php'; ?>
    
    <div class="container">
        <div class="property-details">
            <h1><?= htmlspecialchars($property['title']) ?></h1>
            
            <div class="property-meta">
                <p class="price">$<?= number_format($property['price']) ?></p>
                <p class="address"><?= htmlspecialchars($property['address']) ?></p>
                <p class="posted-by">Posted by: <?= htmlspecialchars($property['user_name']) ?></p>
                <p class="posted-date">Posted on: <?= date('M j, Y', strtotime($property['created_at'])) ?></p>
            </div>
            
            <div class="property-description">
                <h2>Description</h2>
                <p><?= nl2br(htmlspecialchars($property['description'])) ?></p>
            </div>
            
            <?php if (isLoggedIn() && ($_SESSION['user_id'] == $property['user_id'] || isAdmin())): ?>
                <div class="property-actions">
                    <a href="edit_listing.php?id=<?= $property['id'] ?>" class="btn">Edit</a>
                    <a href="../backend/properties/delete_listing.php?id=<?= $property['id'] ?>" 
                       class="btn delete" 
                       onclick="return confirm('Are you sure you want to delete this property?')">Delete</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <?php include 'footer.php'; ?>
</body>
</html>