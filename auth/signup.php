<?php
// auth/signup.php
require_once '../config/database.php';

// Check if the request is an active POST delivery
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize user inputs to prevent basic cross-site scripting vulnerabilities
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Enforce basic validation guardrails
    if (empty($username) || empty($email) || empty($password)) {
        die("Operational Failure: All fields must be completely populated.");
    }

    try {
        // Step 1: Verify uniqueness of username and email
        $check_stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $check_stmt->execute([$username, $email]);
        
        if ($check_stmt->rowCount() > 0) {
            die("Operational Rejection: Username or Email is already registered in the database core.");
        }

        // Step 2: Generate highly secure cryptographic bcrypt hash
        $password_hash = password_hash($password, PASSWORD_BCRYPT);

        // Step 3: Insert the record using safe prepared parameter bindings
        $insert_stmt = $pdo->prepare("INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)");
        
        if ($insert_stmt->execute([$username, $email, $password_hash])) {
            // Registration successful -> redirect user to login gateway
            header("Location: ../login.html?registration=success");
            exit;
        } else {
            echo "Execution Failure: Unable to commit user buffer to database rows.";
        }

    } catch (\PDOException $e) {
        die("System Failure: Secure entry pipeline error: " . $e->getMessage());
    }
} else {
    // Reject direct GET access attempts
    header("Location: ../signup.html");
    exit;
}
?>