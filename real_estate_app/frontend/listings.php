<?php
// frontend/listings.php
require_once __DIR__ . '/../backend/init.php';

// Get all properties
$properties = [];
try {
    $stmt = $pdo->prepare("SELECT p.*, u.name as user_name FROM properties p 
                          JOIN users u ON p.user_id = u.id 
                          WHERE p.status IN ('for_sale', 'for_rent')
                          ORDER BY p.created_at DESC");
    $stmt->execute();
    $properties = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Error fetching properties: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Properties - Real Estate App</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <?php include 'header.php'; ?>
    
    <div class="container">
        <h1>All Properties</h1>
        
        <?php if (isLoggedIn()): ?>
            <div class="add-listing">
                <a href="add_listing.php" class="btn btn-primary">Add New Property</a>
            </div>
        <?php endif; ?>
        
        <div class="properties-grid">
            <?php if (empty($properties)): ?>
                <p>No properties available yet.</p>
            <?php else: ?>
                <?php foreach ($properties as $property): ?>
                    <div class="property-card">
                        <?php if (!empty($property['image_url'])): ?>
                            <div class="property-image">
                                <img src="<?= $property['image_url'] ?>" alt="<?= htmlspecialchars($property['title']) ?>">
                            </div>
                        <?php endif; ?>
                        
                        <h3><?= htmlspecialchars($property['title']) ?></h3>
                        <p class="price">$<?= number_format($property['price']) ?></p>
                        <p class="address"><?= htmlspecialchars($property['address']) ?></p>
                        
                        <div class="property-details">
                            <span><i class="fas fa-bed"></i> <?= $property['bedrooms'] ?> beds</span>
                            <span><i class="fas fa-bath"></i> <?= $property['bathrooms'] ?> baths</span>
                            <?php if ($property['area_sqft'] > 0): ?>
                                <span><i class="fas fa-ruler-combined"></i> <?= number_format($property['area_sqft']) ?> sqft</span>
                            <?php endif; ?>
                        </div>
                        
                        <p class="description"><?= htmlspecialchars(substr($property['description'], 0, 100)) ?>...</p>
                        <p class="posted-by">Posted by: <?= htmlspecialchars($property['user_name']) ?></p>
                        
                        <div class="property-actions">
                            <a href="property_details.php?id=<?= $property['id'] ?>" class="btn">View Details</a>
                            
                            <?php if (isLoggedIn() && ($_SESSION['user_id'] == $property['user_id'] || isAdmin())): ?>
                                <a href="edit_listing.php?id=<?= $property['id'] ?>" class="btn">Edit</a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
    
    <?php include 'footer.php'; ?>
</body>
</html>