<?php
require_once '../backend/helpers.php';

if (!isLoggedIn()) {
    redirect('login.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Account - Real Estate App</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <?php include 'header.php'; ?>
    
    <div class="container">
        <h1>Delete Account</h1>
        
        <?php if (isset($_SESSION['error'])): ?>
            <div class="error"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>
        
        <div class="warning">
            <h2>Warning!</h2>
            <p>This action cannot be undone. All your properties and saved filters will be permanently deleted.</p>
        </div>
        
        <form action="../backend/users/delete_user.php" method="POST" class="auth-form">
            <div class="form-group">
                <label for="password">Enter your password to confirm:</label>
                <input type="password" id="password" name="password" required>
            </div>
            
            <button type="submit" class="btn delete">Permanently Delete My Account</button>
            <a href="profile.php" class="btn">Cancel</a>
        </form>
    </div>
    
    <?php include 'footer.php'; ?>
</body>
</html>