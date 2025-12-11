<?php
// frontend/add_listing.php
require_once __DIR__ . '/../backend/init.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize($_POST['title']);
    $description = sanitize($_POST['description']);
    $price = (float)$_POST['price'];
    $address = sanitize($_POST['address']);
    $bedrooms = (int)$_POST['bedrooms'];
    $bathrooms = (float)$_POST['bathrooms'];
    $area_sqft = (int)$_POST['area_sqft'];
    $property_type = sanitize($_POST['property_type']);
    
    if (empty($title) || empty($description) || empty($price) || empty($address)) {
        $error = 'Please fill in all required fields.';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO properties 
                                  (title, description, price, address, bedrooms, bathrooms, area_sqft, property_type, user_id) 
                                  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            
            if ($stmt->execute([$title, $description, $price, $address, $bedrooms, $bathrooms, $area_sqft, $property_type, $_SESSION['user_id']])) {
                $success = 'Property listed successfully!';
                // Clear form
                $title = $description = $address = '';
                $price = $bedrooms = $bathrooms = $area_sqft = 0;
            } else {
                $error = 'Failed to add property. Please try again.';
            }
        } catch (PDOException $e) {
            $error = 'Database error: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Property - Real Estate App</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <?php include 'header.php'; ?>
    
    <div class="container">
        <h1>Add New Property</h1>
        
        <?php if ($error): ?>
            <div class="error"><?= $error ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="success"><?= $success ?></div>
        <?php endif; ?>
        
        <form method="POST" class="property-form">
            <div class="form-row">
                <div class="form-group">
                    <label for="title">Property Title *</label>
                    <input type="text" id="title" name="title" value="<?= $title ?? '' ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="price">Price ($) *</label>
                    <input type="number" id="price" name="price" value="<?= $price ?? '' ?>" min="0" step="0.01" required>
                </div>
            </div>
            
            <div class="form-group">
                <label for="description">Description *</label>
                <textarea id="description" name="description" rows="4" required><?= $description ?? '' ?></textarea>
            </div>
            
            <div class="form-group">
                <label for="address">Address *</label>
                <textarea id="address" name="address" rows="2" required><?= $address ?? '' ?></textarea>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="bedrooms">Bedrooms</label>
                    <input type="number" id="bedrooms" name="bedrooms" value="<?= $bedrooms ?? 0 ?>" min="0">
                </div>
                
                <div class="form-group">
                    <label for="bathrooms">Bathrooms</label>
                    <input type="number" id="bathrooms" name="bathrooms" value="<?= $bathrooms ?? 0 ?>" min="0" step="0.5">
                </div>
                
                <div class="form-group">
                    <label for="area_sqft">Area (sqft)</label>
                    <input type="number" id="area_sqft" name="area_sqft" value="<?= $area_sqft ?? 0 ?>" min="0">
                </div>
                
                <div class="form-group">
                    <label for="property_type">Property Type</label>
                    <select id="property_type" name="property_type">
                        <option value="house" <?= ($property_type ?? '') === 'house' ? 'selected' : '' ?>>House</option>
                        <option value="apartment" <?= ($property_type ?? '') === 'apartment' ? 'selected' : '' ?>>Apartment</option>
                        <option value="condo" <?= ($property_type ?? '') === 'condo' ? 'selected' : '' ?>>Condo</option>
                        <option value="townhouse" <?= ($property_type ?? '') === 'townhouse' ? 'selected' : '' ?>>Townhouse</option>
                    </select>
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary">Add Property</button>
        </form>
    </div>
    
    <?php include 'footer.php'; ?>
</body>
</html>