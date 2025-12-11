<?php
require_once '../backend/helpers.php';

if (!isLoggedIn() || !isAdmin()) {
    $_SESSION['error'] = 'You do not have permission to access this page.';
    redirect('index.php');
}

if (!isset($_GET['id'])) {
    redirect('content_manager.php');
}

$id = $_GET['id'];

// Check if content exists
$stmt = $pdo->prepare("SELECT * FROM site_content WHERE id = ?");
$stmt->execute([$id]);
$content_item = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$content_item) {
    $_SESSION['error'] = 'Content not found.';
    redirect('content_manager.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Content - Real Estate App</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <?php include 'header.php'; ?>
    
    <div class="container">
        <h1>Edit Content</h1>
        
        <?php if (isset($_SESSION['error'])): ?>
            <div class="error"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>
        
        <form action="../backend/content/update_content.php?id=<?= $id ?>" method="POST" class="content-form">
            <?= csrfField() ?>
            
            <div class="form-group">
                <label for="section">Section Name:</label>
                <input type="text" id="section" name="section" value="<?= htmlspecialchars($content_item['section']) ?>" required>
                <small>Unique identifier for this content section</small>
            </div>
            
            <div class="form-group">
                <label for="content">Content:</label>
                <textarea id="content" name="content" rows="10" required><?= htmlspecialchars($content_item['content']) ?></textarea>
            </div>
            
            <button type="submit" class="btn">Update Content</button>
            <a href="content_manager.php" class="btn">Cancel</a>
        </form>
    </div>
    
    <?php include 'footer.php'; ?>
</body>
</html>