<?php
// frontend/index.php
require_once __DIR__ . '/../backend/init.php';



// Get featured properties
$featured_properties = [];
try {
    $stmt = $pdo->prepare("SELECT p.*, u.name as user_name 
                          FROM properties p 
                          JOIN users u ON p.user_id = u.id 
                          WHERE p.status IN ('for_sale', 'for_rent')
                          ORDER BY p.created_at DESC 
                          LIMIT 6");
    $stmt->execute();
    $featured_properties = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Error fetching featured properties: " . $e->getMessage());
}

// Get statistics
$total_properties = 0;
$total_users = 0;

try {
    $stmt = $pdo->prepare("SELECT COUNT(*) as total_properties FROM properties WHERE status IN ('for_sale', 'for_rent')");
    $stmt->execute();
    $stats = $stmt->fetch(PDO::FETCH_ASSOC);
    $total_properties = $stats['total_properties'] ?? 0;
} catch (PDOException $e) {
    error_log("Error counting properties: " . $e->getMessage());
}

try {
    $stmt = $pdo->prepare("SELECT COUNT(*) as total_users FROM users");
    $stmt->execute();
    $stats = $stmt->fetch(PDO::FETCH_ASSOC);
    $total_users = $stats['total_users'] ?? 0;
} catch (PDOException $e) {
    error_log("Error counting users: " . $e->getMessage());
}
?>

<?php
// frontend/index.php
require_once __DIR__ . '/../backend/init.php';

// Check for logout message
if (isset($_GET['message']) && $_GET['message'] === 'logout_success') {
    $logout_message = 'You have been successfully logged out.';
}
?>

<!-- Later in your HTML, display the message if it exists -->
<?php if (isset($logout_message)): ?>
    <div class="message"><?= $logout_message ?></div>
<?php endif; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Real Estate App</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <?php include 'header.php'; ?>
    
    <section class="hero">
        <div class="container">
            <h1><?= getContent('welcome_heading') ?></h1>
            <p><?= getContent('welcome_text') ?></p>
            <a href="listings.php" class="btn btn-primary">Browse Properties</a>
        </div>
    </section>
    
    <section class="stats-section">
        <div class="container">
            <div class="stats-grid">
                <div class="stat">
                    <h3><?= number_format($total_properties) ?></h3>
                    <p>Properties Available</p>
                </div>
                <div class="stat">
                    <h3><?= number_format($total_users) ?></h3>
                    <p>Registered Users</p>
                </div>
                <div class="stat">
                    <h3>24/7</h3>
                    <p>Customer Support</p>
                </div>
            </div>
        </div>
    </section>
    
    <section class="featured-properties">
        <div class="container">
            <h2>Featured Properties</h2>
            
            <?php if (empty($featured_properties)): ?>
                <p>No properties available yet.</p>
            <?php else: ?>
                <div class="properties-grid">
                    <?php foreach ($featured_properties as $property): ?>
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
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            
            <div class="view-all">
                <a href="listings.php" class="btn">View All Properties</a>
            </div>
        </div>
    </section>
    
    <section class="about-section">
        <div class="container">
            <h2>About Us</h2>
            <div class="about-content">
                <p><?= getContent('about_us') ?: 'We are a leading real estate platform dedicated to helping you find your perfect home. Our team of experienced professionals is committed to providing exceptional service and making your real estate journey smooth and successful.' ?></p>
            </div>
        </div>
    </section>
    
    <section class="cta-section">
        <div class="container">
            <h2>Ready to Find Your Dream Home?</h2>
            <p>Start browsing our extensive collection of properties or list your own today.</p>
            <div class="cta-buttons">
                <a href="listings.php" class="btn btn-primary">Browse Properties</a>
                <?php if (isLoggedIn()): ?>
                    <a href="add_listing.php" class="btn">List a Property</a>
                <?php else: ?>
                    <a href="register.php" class="btn">Get Started</a>
                <?php endif; ?>
            </div>
        </div>
    </section>
    
    <?php include 'footer.php'; ?>
</body>
</html>