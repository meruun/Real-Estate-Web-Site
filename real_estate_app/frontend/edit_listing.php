<?php
require_once '../backend/helpers.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

if (!isset($_GET['id'])) {
    redirect('listings.php');
}

$id = $_GET['id'];

// Check if the user owns this property or is admin
$stmt = $pdo->prepare("SELECT * FROM properties WHERE id = ?");
$stmt->execute([$id]);
$property = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$property || ($property['user_id'] != $_SESSION['user_id'] && !isAdmin())) {
    $_SESSION['error'] = 'You do not have permission to edit this property.';
    redirect('listings.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Property - Real Estate App</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <?php include 'header.php'; ?>
    
    <div class="container">
        <h1>Edit Property</h1>
        
        <?php if (isset($_SESSION['error'])): ?>
            <div class="error"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>
        
        <form action="../backend/properties/edit_listing.php?id=<?= $id ?>" method="POST" class="property-form">
            <div class="form-group">
                <label for="title">Title:</label>
                <input type="text" id="title" name="title" value="<?= htmlspecialchars($property['title']) ?>" required>
            </div>
            
            <div class="form-group">
                <label for="description">Description:</label>
                <textarea id="description" name="description" required><?= htmlspecialchars($property['description']) ?></textarea>
            </div>
            
            <div class="form-group">
                <label for="price">Price ($):</label>
                <input type="number" id="price" name="price" min="0" step="0.01" value="<?= $property['price'] ?>" required>
            </div>
            
            <div class="form-group">
                <label for="address">Address:</label>
                <textarea id="address" name="address" required><?= htmlspecialchars($property['address']) ?></textarea>
            </div>
            
            <button type="submit" class="btn">Update Property</button>
        </form>
    </div>
    
    <?php include 'footer.php'; ?>
</body>
</html>