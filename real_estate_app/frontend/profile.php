<?php
// frontend/profile.php
require_once __DIR__ . '/../backend/init.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

// Get user data
$user = [];
$properties = [];
$favorites = [];

try {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();
    
    // Get user's properties
    $stmt = $pdo->prepare("SELECT * FROM properties WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->execute([$_SESSION['user_id']]);
    $properties = $stmt->fetchAll();
    
    // Get user's favorites
    $stmt = $pdo->prepare("SELECT p.* FROM properties p 
                          JOIN favorites f ON p.id = f.property_id 
                          WHERE f.user_id = ? ORDER BY f.created_at DESC");
    $stmt->execute([$_SESSION['user_id']]);
    $favorites = $stmt->fetchAll();
    
} catch (PDOException $e) {
    error_log("Error fetching profile data: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - Real Estate App</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <?php include 'header.php'; ?>
    
    <div class="container">
        <h1>My Profile</h1>
        
        <div class="profile-info">
            <div class="profile-card">
                <h2>Personal Information</h2>
                <p><strong>Name:</strong> <?= htmlspecialchars($user['name']) ?></p>
                <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
                <p><strong>Member since:</strong> <?= date('F j, Y', strtotime($user['created_at'])) ?></p>
                <p><strong>Role:</strong> <?= ucfirst($user['role']) ?></p>
                
                <div class="profile-actions">
                    <a href="edit_profile.php" class="btn">Edit Profile</a>
                </div>
            </div>
            
            <div class="profile-stats">
                <div class="stat">
                    <h3><?= count($properties) ?></h3>
                    <p>Properties Listed</p>
                </div>
                <div class="stat">
                    <h3><?= count($favorites) ?></h3>
                    <p>Favorites</p>
                </div>
            </div>
        </div>
        
        <div class="profile-sections">
            <div class="profile-section">
                <h2>My Properties</h2>
                <?php if (empty($properties)): ?>
                    <p>You haven't listed any properties yet.</p>
                    <a href="add_listing.php" class="btn">Add Your First Property</a>
                <?php else: ?>
                    <div class="properties-grid">
                        <?php foreach ($properties as $property): ?>
                            <div class="property-card">
                                <h3><?= htmlspecialchars($property['title']) ?></h3>
                                <p class="price">$<?= number_format($property['price']) ?></p>
                                <p class="address"><?= htmlspecialchars($property['address']) ?></p>
                                
                                <div class="property-actions">
                                    <a href="property_details.php?id=<?= $property['id'] ?>" class="btn">View</a>
                                    <a href="edit_listing.php?id=<?= $property['id'] ?>" class="btn">Edit</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="profile-section">
                <h2>My Favorites</h2>
                <?php if (empty($favorites)): ?>
                    <p>You haven't saved any favorites yet.</p>
                <?php else: ?>
                    <div class="properties-grid">
                        <?php foreach ($favorites as $property): ?>
                            <div class="property-card">
                                <h3><?= htmlspecialchars($property['title']) ?></h3>
                                <p class="price">$<?= number_format($property['price']) ?></p>
                                <p class="address"><?= htmlspecialchars($property['address']) ?></p>
                                
                                <div class="property-actions">
                                    <a href="property_details.php?id=<?= $property['id'] ?>" class="btn">View</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <?php include 'footer.php'; ?>
</body>
</html>