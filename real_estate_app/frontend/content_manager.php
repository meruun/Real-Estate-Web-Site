<?php
require_once '../backend/helpers.php';

if (!isLoggedIn() || !isAdmin()) {
    $_SESSION['error'] = 'You do not have permission to access this page.';
    redirect('index.php');
}

// Get all site content
$content = json_decode(file_get_contents('../backend/content/get_content.php'), true);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Content Manager - Real Estate App</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <?php include 'header.php'; ?>
    
    <div class="container">
        <h1>Content Manager</h1>
        
        <?php if (isset($_SESSION['message'])): ?>
            <div class="message"><?= $_SESSION['message']; unset($_SESSION['message']); ?></div>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['error'])): ?>
            <div class="error"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>
        
        <div class="content-manager">
            <div class="add-content-section">
                <h2>Add New Content</h2>
                <form action="../backend/content/add_content.php" method="POST" class="content-form">
                    <?= csrfField() ?>
                    
                    <div class="form-group">
                        <label for="section">Section Name:</label>
                        <input type="text" id="section" name="section" required>
                        <small>Unique identifier for this content section (e.g., about_us, contact_info)</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="content">Content:</label>
                        <textarea id="content" name="content" rows="5" required></textarea>
                    </div>
                    
                    <button type="submit" class="btn">Add Content</button>
                </form>
            </div>
            
            <div class="content-list">
                <h2>Existing Content</h2>
                
                <?php if (empty($content)): ?>
                    <p>No content found.</p>
                <?php else: ?>
                    <div class="content-items">
                        <?php foreach ($content as $item): ?>
                            <div class="content-item">
                                <h3><?= htmlspecialchars($item['section']) ?></h3>
                                <div class="content-preview">
                                    <?= nl2br(htmlspecialchars(substr($item['content'], 0, 150))) ?>
                                    <?= strlen($item['content']) > 150 ? '...' : '' ?>
                                </div>
                                <div class="content-meta">
                                    <span>Last updated: <?= date('M j, Y g:i A', strtotime($item['updated_at'])) ?></span>
                                </div>
                                <div class="content-actions">
                                    <a href="edit_content.php?id=<?= $item['id'] ?>" class="btn">Edit</a>
                                    
                                    <?php if (!in_array($item['section'], ['welcome_heading', 'welcome_text', 'footer_text'])): ?>
                                        <a href="../backend/content/delete_content.php?id=<?= $item['id'] ?>" 
                                           class="btn delete" 
                                           onclick="return confirm('Are you sure you want to delete this content?')">Delete</a>
                                    <?php else: ?>
                                        <span class="btn disabled">Essential Content</span>
                                    <?php endif; ?>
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