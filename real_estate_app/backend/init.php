<?php
// backend/init.php

// Start session before any output
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Database configuration
$db_config = [
    'host' => 'localhost',
    'dbname' => 'real_estate_db',
    'username' => 'root',
    'password' => '',
    'charset' => 'utf8mb4'
];

// Error reporting for development
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Create PDO connection
try {
    // Create PDO instance
    $dsn = "mysql:host={$db_config['host']};dbname={$db_config['dbname']};charset={$db_config['charset']}";
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];
    
    $pdo = new PDO($dsn, $db_config['username'], $db_config['password'], $options);
    
} catch (PDOException $e) {
    // Create database if it doesn't exist
    if ($e->getCode() === 1049) {
        try {
            // Connect without database
            $pdo = new PDO(
                "mysql:host={$db_config['host']};charset={$db_config['charset']}", 
                $db_config['username'], 
                $db_config['password'],
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]
            );
            
            // Create database
            $pdo->exec("CREATE DATABASE IF NOT EXISTS {$db_config['dbname']} CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            $pdo->exec("USE {$db_config['dbname']}");
            
            // Create tables by executing SQL file
            $sql = file_get_contents(__DIR__ . '/../database/real_estate.sql');
            $pdo->exec($sql);
            
            // Log success
            error_log("Database and tables created successfully!");
            
        } catch (PDOException $ex) {
            die("Database creation failed: " . $ex->getMessage());
        }
    } else {
        // Log error and display user-friendly message
        error_log("Database connection failed: " . $e->getMessage());
        die("Database connection failed. Please check your database configuration.");
    }
}

// Helper functions
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function getContent($section) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT content FROM site_content WHERE section = ?");
        $stmt->execute([$section]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? htmlspecialchars($result['content']) : '';
    } catch (PDOException $e) {
        error_log("Error getting content for section '$section': " . $e->getMessage());
        return '';
    }
}

function sanitize($data) {
    if (is_array($data)) {
        return array_map('sanitize', $data);
    }
    return htmlspecialchars(strip_tags(trim($data)));
}



// ... rest of your helper functions