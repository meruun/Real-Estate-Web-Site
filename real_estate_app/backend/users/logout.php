<?php
// backend/users/logout.php

// Start session first
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Destroy all session data
$_SESSION = [];

// If it's desired to kill the session, also delete the session cookie
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Finally, destroy the session
session_destroy();

// Redirect to homepage with a success message
header('Location: ../../frontend/index.php?message=logout_success');
exit();
?>