<?php
// auth/logout.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Completely clear the volatile session superglobal storage array
$_SESSION = array();

// Unset the backend tracking session cookies explicitly
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Terminate the active session instance completely
session_destroy();

// Redirect back cleanly to the main public marketplace index
header("Location: ../index.html");
exit;