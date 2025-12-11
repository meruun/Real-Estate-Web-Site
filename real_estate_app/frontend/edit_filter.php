<?php
require_once '../backend/helpers.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

if (!isset($_GET['id'])) {
    redirect('search.php');
}

$id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Check if the user owns this filter
$stmt = $pdo->prepare("SELECT * FROM search_filters WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $user_id]);
$filter = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$filter) {
    $_SESSION['error'] = 'Filter not found or you do not have permission to edit it.';
    redirect('search.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Search Filter - Real Estate App</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <?php include 'header.php'; ?>
    
    <div class="container">
        <h1>Edit Search Filter</h1>
        
        <?php if (isset($_SESSION['error'])): ?>
            <div class="error"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>
        
        <form action="../backend/search/update_filter.php?id=<?= $id ?>" method="POST" class="auth-form">
            <?= csrfField() ?>
            
            <div class="form-group">
                <label for="filter_name">Filter Name:</label>
                <input type="text" id="filter_name" name="filter_name" value="<?= htmlspecialchars($filter['filter_name']) ?>" required>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="min_price">Min Price:</label>
                    <input type="number" id="min_price" name="min_price" value="<?= $filter['min_price'] > 0 ? $filter['min_price'] : '' ?>">
                </div>
                
                <div class="form-group">
                    <label for="max_price">Max Price:</label>
                    <input type="number" id="max_price" name="max_price" value="<?= $filter['max_price'] < 999999999.99 ? $filter['max_price'] : '' ?>">
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="bedrooms">Bedrooms:</label>
                    <select id="bedrooms" name="bedrooms">
                        <option value="0">Any</option>
                        <option value="1" <?= $filter['bedrooms'] == 1 ? 'selected' : '' ?>>1+</option>
                        <option value="2" <?= $filter['bedrooms'] == 2 ? 'selected' : '' ?>>2+</option>
                        <option value="3" <?= $filter['bedrooms'] == 3 ? 'selected' : '' ?>>3+</option>
                        <option value="4" <?= $filter['bedrooms'] == 4 ? 'selected' : '' ?>>4+</option>
                        <option value="5" <?= $filter['bedrooms'] == 5 ? 'selected' : '' ?>>5+</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="bathrooms">Bathrooms:</label>
                    <select id="bathrooms" name="bathrooms">
                        <option value="0">Any</option>
                        <option value="1" <?= $filter['bathrooms'] == 1 ? 'selected' : '' ?>>1+</option>
                        <option value="2" <?= $filter['bathrooms'] == 2 ? 'selected' : '' ?>>2+</option>
                        <option value="3" <?= $filter['bathrooms'] == 3 ? 'selected' : '' ?>>3+</option>
                        <option value="4" <?= $filter['bathrooms'] == 4 ? 'selected' : '' ?>>4+</option>
                    </select>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="min_area">Min Area (sqft):</label>
                    <input type="number" id="min_area" name="min_area" value="<?= $filter['min_area'] > 0 ? $filter['min_area'] : '' ?>">
                </div>
                
                <div class="form-group">
                    <label for="max_area">Max Area (sqft):</label>
                    <input type="number" id="max_area" name="max_area" value="<?= $filter['max_area'] < 999999 ? $filter['max_area'] : '' ?>">
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="property_type">Property Type:</label>
                    <select id="property_type" name="property_type">
                        <option value="">Any</option>
                        <option value="house" <?= $filter['property_type'] == 'house' ? 'selected' : '' ?>>House</option>
                        <option value="apartment" <?= $filter['property_type'] == 'apartment' ? 'selected' : '' ?>>Apartment</option>
                        <option value="condo" <?= $filter['property_type'] == 'condo' ? 'selected' : '' ?>>Condo</option>
                        <option value="townhouse" <?= $filter['property_type'] == 'townhouse' ? 'selected' : '' ?>>Townhouse</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="location">Location:</label>
                    <input type="text" id="location" name="location" value="<?= htmlspecialchars($filter['location']) ?>">
                </div>
            </div>
            
            <button type="submit" class="btn">Update Filter</button>
            <a href="search.php" class="btn">Cancel</a>
        </form>
    </div>
    
    <?php include 'footer.php'; ?>
</body>
</html>