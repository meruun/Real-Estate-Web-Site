<?php
// frontend/test_simple.php

// Include the initialization file
require_once __DIR__ . '/../backend/init.php';

echo "<h1>Simple Connection Test</h1>";

// Test if PDO connection is working
try {
    // Test a simple query
    $stmt = $pdo->query("SELECT 1");
    $result = $stmt->fetch();
    
    echo "<p style='color: green;'>✓ Database connection successful!</p>";
    
    // Test if users table exists
    $stmt = $pdo->query("SHOW TABLES LIKE 'users'");
    if ($stmt->rowCount() > 0) {
        echo "<p style='color: green;'>✓ Users table exists!</p>";
    } else {
        echo "<p style='color: red;'>✗ Users table does not exist!</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Database connection failed: " . $e->getMessage() . "</p>";
}

// Test session
echo "<p>Session status: " . session_status() . " (2 = active)</p>";

// Test basic functions
echo "<p>Is logged in: " . (isLoggedIn() ? 'Yes' : 'No') . "</p>";
echo "<p>Welcome text: " . getContent('welcome_text') . "</p>";
?>