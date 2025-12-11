<?php
// frontend/edit_profile.php
require_once __DIR__ . '/../backend/init.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$error = '';
$success = '';

// Get current user data
try {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();
    
    if (!$user) {
        $error = 'User not found.';
    }
} catch (PDOException $e) {
    $error = 'Error loading user data: ' . $e->getMessage();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Basic validation
    if (empty($name) || empty($email)) {
        $error = 'Please fill in all required fields.';
    } else {
        try {
            // Check if email is already taken by another user
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
            $stmt->execute([$email, $_SESSION['user_id']]);
            
            if ($stmt->fetch()) {
                $error = 'Email is already taken by another user.';
            } else {
                // Update user data
                $update_data = [$name, $email];
                $update_sql = "UPDATE users SET name = ?, email = ?";
                
                // Handle password change if provided
                if (!empty($new_password)) {
                    if (empty($current_password)) {
                        $error = 'Current password is required to set a new password.';
                    } elseif ($new_password !== $confirm_password) {
                        $error = 'New passwords do not match.';
                    } elseif (strlen($new_password) < 6) {
                        $error = 'New password must be at least 6 characters long.';
                    } else {
                        // Verify current password
                        if (!password_verify($current_password, $user['password'])) {
                            $error = 'Current password is incorrect.';
                        } else {
                            // Hash new password and update
                            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                            $update_sql .= ", password = ?";
                            $update_data[] = $hashed_password;
                        }
                    }
                }
                
                // If no errors, update the user
                if (empty($error)) {
                    $update_sql .= " WHERE id = ?";
                    $update_data[] = $_SESSION['user_id'];
                    
                    $stmt = $pdo->prepare($update_sql);
                    if ($stmt->execute($update_data)) {
                        // Update session data
                        $_SESSION['name'] = $name;
                        $_SESSION['email'] = $email;
                        
                        $success = 'Profile updated successfully!';
                    } else {
                        $error = 'Failed to update profile. Please try again.';
                    }
                }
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
    <title>Edit Profile - Real Estate App</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <?php include 'header.php'; ?>
    
    <div class="container">
        <h1>Edit Profile</h1>
        
        <?php if ($error): ?>
            <div class="error"><?= $error ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="success"><?= $success ?></div>
        <?php endif; ?>
        
        <form method="POST" class="profile-form">
            <div class="form-group">
                <label for="name">Full Name *</label>
                <input type="text" id="name" name="name" value="<?= htmlspecialchars($user['name'] ?? '') ?>" required>
            </div>
            
            <div class="form-group">
                <label for="email">Email Address *</label>
                <input type="email" id="email" name="email" value="<?= htmlspecialchars($user['email'] ?? '') ?>" required>
            </div>
            
            <h3>Change Password (optional)</h3>
            
            <div class="form-group">
                <label for="current_password">Current Password</label>
                <input type="password" id="current_password" name="current_password">
                <small>Required if changing password</small>
            </div>
            
            <div class="form-group">
                <label for="new_password">New Password</label>
                <input type="password" id="new_password" name="new_password">
                <small>Minimum 6 characters</small>
            </div>
            
            <div class="form-group">
                <label for="confirm_password">Confirm New Password</label>
                <input type="password" id="confirm_password" name="confirm_password">
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Update Profile</button>
                <a href="profile.php" class="btn">Cancel</a>
            </div>
        </form>
    </div>
    
    <?php include 'footer.php'; ?>
</body>
</html>