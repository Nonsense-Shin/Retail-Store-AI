<?php
// auth/login.php
require_once '../config/database.php';

// Force secure session startup configurations
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        die("Operational Failure: Authentication payload fields cannot be null.");
    }

    try {
        // Fetch user data via secure parameterized mapping matching username input
        $stmt = $pdo->prepare("SELECT id, username, password_hash FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        // Verify the user exists and evaluate the password against its stored bcrypt hash
        if ($user && password_verify($password, $user['password_hash'])) {
            
            // Re-generate session ID to completely mitigate Session Fixation attacks
            session_regenerate_id(true);

            // Populate system authorization variables into volatile memory
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['authenticated'] = true;

            // Route the authorized agent deep into the internal system panel
            header("Location: ../dashboard.php");
            exit;
        } else {
            die("Authentication Error: Provided operational credentials are unauthorized.");
        }

    } catch (\PDOException $e) {
        die("System Failure: Authentication network tracking error: " . $e->getMessage());
    }
} else {
    header("Location: ../login.html");
    exit;
}
?>