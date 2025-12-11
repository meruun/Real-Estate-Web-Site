<?php
require_once '../backend/helpers.php';

// Get search parameters
$min_price = isset($_GET['min_price']) ? (float)$_GET['min_price'] : '';
$max_price = isset($_GET['max_price']) ? (float)$_GET['max_price'] : '';
$bedrooms = isset($_GET['bedrooms']) ? (int)$_GET['bedrooms'] : '';
$bathrooms = isset($_GET['bathrooms']) ? (int)$_GET['bathrooms'] : '';
$min_area = isset($_GET['min_area']) ? (int)$_GET['min_area'] : '';
$max_area = isset($_GET['max_area']) ? (int)$_GET['max_area'] : '';
$property_type = isset($_GET['property_type']) ? sanitize($_GET['property_type']) : '';
$location = isset($_GET['location']) ? sanitize($_GET['location']) : '';

// Build WHERE clause for property search
$whereClause = 'WHERE 1=1';
$params = [];

if (!empty($min_price)) {
    $whereClause .= ' AND price >= ?';
    $params[] = $min_price;
}

if (!empty($max_price)) {
    $whereClause .= ' AND price <= ?';
    $params[] = $max_price;
}

if (!empty($bedrooms)) {
    $whereClause .= ' AND bedrooms >= ?';
    $params[] = $bedrooms;
}

if (!empty($bathrooms)) {
    $whereClause .= ' AND bathrooms >= ?';
    $params[] = $bathrooms;
}

if (!empty($min_area)) {
    $whereClause .= ' AND area_sqft >= ?';
    $params[] = $min_area;
}

if (!empty($max_area)) {
    $whereClause .= ' AND area_sqft <= ?';
    $params[] = $max_area;
}

if (!empty($property_type)) {
    $whereClause .= ' AND property_type = ?';
    $params[] = $property_type;
}

if (!empty($location)) {
    $whereClause .= ' AND address LIKE ?';
    $params[] = '%' . $location . '%';
}

// Get filtered properties
$sql = "SELECT p.*, u.name as user_name FROM properties p 
        JOIN users u ON p.user_id = u.id 
        $whereClause 
        ORDER BY p.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$properties = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get user's saved filters if logged in
$saved_filters = [];
if (isLoggedIn()) {
    $saved_filters = json_decode(file_get_contents('../backend/search/get_filters.php'), true);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Properties - Real Estate App</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <?php include 'header.php'; ?>
    
    <div class="container">
        <h1>Search Properties</h1>
        
        <?php if (isset($_SESSION['message'])): ?>
            <div class="message"><?= $_SESSION['message']; unset($_SESSION['message']); ?></div>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['error'])): ?>
            <div class="error"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>
        
        <div class="search-section">
            <div class="search-filters">
                <h2>Search Filters</h2>
                <form method="GET" action="">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="min_price">Min Price:</label>
                            <input type="number" id="min_price" name="min_price" value="<?= $min_price ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="max_price">Max Price:</label>
                            <input type="number" id="max_price" name="max_price" value="<?= $max_price ?>">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="bedrooms">Bedrooms:</label>
                            <select id="bedrooms" name="bedrooms">
                                <option value="">Any</option>
                                <option value="1" <?= $bedrooms == 1 ? 'selected' : '' ?>>1+</option>
                                <option value="2" <?= $bedrooms == 2 ? 'selected' : '' ?>>2+</option>
                                <option value="3" <?= $bedrooms == 3 ? 'selected' : '' ?>>3+</option>
                                <option value="4" <?= $bedrooms == 4 ? 'selected' : '' ?>>4+</option>
                                <option value="5" <?= $bedrooms == 5 ? 'selected' : '' ?>>5+</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="bathrooms">Bathrooms:</label>
                            <select id="bathrooms" name="bathrooms">
                                <option value="">Any</option>
                                <option value="1" <?= $bathrooms == 1 ? 'selected' : '' ?>>1+</option>
                                <option value="2" <?= $bathrooms == 2 ? 'selected' : '' ?>>2+</option>
                                <option value="3" <?= $bathrooms == 3 ? 'selected' : '' ?>>3+</option>
                                <option value="4" <?= $bathrooms == 4 ? 'selected' : '' ?>>4+</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="min_area">Min Area (sqft):</label>
                            <input type="number" id="min_area" name="min_area" value="<?= $min_area ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="max_area">Max Area (sqft):</label>
                            <input type="number" id="max_area" name="max_area" value="<?= $max_area ?>">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="property_type">Property Type:</label>
                            <select id="property_type" name="property_type">
                                <option value="">Any</option>
                                <option value="house" <?= $property_type == 'house' ? 'selected' : '' ?>>House</option>
                                <option value="apartment" <?= $property_type == 'apartment' ? 'selected' : '' ?>>Apartment</option>
                                <option value="condo" <?= $property_type == 'condo' ? 'selected' : '' ?>>Condo</option>
                                <option value="townhouse" <?= $property_type == 'townhouse' ? 'selected' : '' ?>>Townhouse</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="location">Location:</label>
                            <input type="text" id="location" name="location" value="<?= $location ?>">
                        </div>
                    </div>
                    
                    <button type="submit" class="btn">Search</button>
                    <button type="reset" class="btn">Clear</button>
                    
                    <?php if (isLoggedIn()): ?>
                        <button type="button" id="save-filter-btn" class="btn">Save This Filter</button>
                    <?php endif; ?>
                </form>
                
                <?php if (isLoggedIn() && !empty($saved_filters)): ?>
                    <div class="saved-filters">
                        <h3>Your Saved Filters</h3>
                        <div class="filters-list">
                            <?php foreach ($saved_filters as $filter): ?>
                                <div class="filter-item">
                                    <h4><?= htmlspecialchars($filter['filter_name']) ?></h4>
                                    <p>
                                        <?php 
                                        $criteria = [];
                                        if ($filter['min_price'] > 0) $criteria[] = 'Min: $' . number_format($filter['min_price']);
                                        if ($filter['max_price'] < 999999999.99) $criteria[] = 'Max: $' . number_format($filter['max_price']);
                                        if ($filter['bedrooms'] > 0) $criteria[] = $filter['bedrooms'] . '+ beds';
                                        if ($filter['bathrooms'] > 0) $criteria[] = $filter['bathrooms'] . '+ baths';
                                        if ($filter['min_area'] > 0) $criteria[] = 'Min area: ' . number_format($filter['min_area']) . ' sqft';
                                        if ($filter['max_area'] < 999999) $criteria[] = 'Max area: ' . number_format($filter['max_area']) . ' sqft';
                                        if (!empty($filter['property_type'])) $criteria[] = ucfirst($filter['property_type']);
                                        if (!empty($filter['location'])) $criteria[] = 'Location: ' . $filter['location'];
                                        
                                        echo implode(' • ', $criteria);
                                        ?>
                                    </p>
                                    <div class="filter-actions">
                                        <a href="search.php?<?php
                                            $params = [];
                                            if ($filter['min_price'] > 0) $params['min_price'] = $filter['min_price'];
                                            if ($filter['max_price'] < 999999999.99) $params['max_price'] = $filter['max_price'];
                                            if ($filter['bedrooms'] > 0) $params['bedrooms'] = $filter['bedrooms'];
                                            if ($filter['bathrooms'] > 0) $params['bathrooms'] = $filter['bathrooms'];
                                            if ($filter['min_area'] > 0) $params['min_area'] = $filter['min_area'];
                                            if ($filter['max_area'] < 999999) $params['max_area'] = $filter['max_area'];
                                            if (!empty($filter['property_type'])) $params['property_type'] = $filter['property_type'];
                                            if (!empty($filter['location'])) $params['location'] = $filter['location'];
                                            
                                            echo http_build_query($params);
                                        ?>" class="btn">Apply</a>
                                        <a href="edit_filter.php?id=<?= $filter['id'] ?>" class="btn">Edit</a>
                                        <a href="../backend/search/delete_filter.php?id=<?= $filter['id'] ?>" 
                                           class="btn delete" 
                                           onclick="return confirm('Are you sure you want to delete this filter?')">Delete</a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="search-results">
                <h2>Search Results (<?= count($properties) ?> properties found)</h2>
                
                <?php if (empty($properties)): ?>
                    <p>No properties found matching your criteria.</p>
                <?php else: ?>
                    <div class="properties-grid">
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
                                    <span><i class="fas fa-ruler-combined"></i> <?= number_format($property['area_sqft']) ?> sqft</span>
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
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Save Filter Modal -->
    <?php if (isLoggedIn()): ?>
        <div id="save-filter-modal" class="modal">
            <div class="modal-content">
                <span class="close">&times;</span>
                <h2>Save Search Filter</h2>
                <form action="../backend/search/create_filter.php" method="POST">
                    <?= csrfField() ?>
                    <input type="hidden" name="min_price" value="<?= $min_price ?>">
                    <input type="hidden" name="max_price" value="<?= $max_price ?>">
                    <input type="hidden" name="bedrooms" value="<?= $bedrooms ?>">
                    <input type="hidden" name="bathrooms" value="<?= $bathrooms ?>">
                    <input type="hidden" name="min_area" value="<?= $min_area ?>">
                    <input type="hidden" name="max_area" value="<?= $max_area ?>">
                    <input type="hidden" name="property_type" value="<?= $property_type ?>">
                    <input type="hidden" name="location" value="<?= $location ?>">
                    
                    <div class="form-group">
                        <label for="filter_name">Filter Name:</label>
                        <input type="text" id="filter_name" name="filter_name" required>
                    </div>
                    
                    <button type="submit" class="btn">Save Filter</button>
                </form>
            </div>
        </div>
    <?php endif; ?>
    
    <?php include 'footer.php'; ?>
    
    <script>
        // Save Filter Modal
        <?php if (isLoggedIn()): ?>
            const modal = document.getElementById('save-filter-modal');
            const saveBtn = document.getElementById('save-filter-btn');
            const closeBtn = document.querySelector('.close');
            
            saveBtn.addEventListener('click', () => {
                modal.style.display = 'block';
            });
            
            closeBtn.addEventListener('click', () => {
                modal.style.display = 'none';
            });
            
            window.addEventListener('click', (e) => {
                if (e.target === modal) {
                    modal.style.display = 'none';
                }
            });
        <?php endif; ?>
    </script>
</body>
</html>