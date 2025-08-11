<?php
session_start();

// Connect to database
include 'admin/db_connect.php';

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

// Basic sanitization
$email = trim($email);
$password = trim($password);

// Prepare statement to prevent SQL injection
$stmt = $conn->prepare("SELECT id, password FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    $stmt->bind_result($user_id, $hashed_password);
    $stmt->fetch();

    if (password_verify($password, $hashed_password)) {
        $_SESSION['user_id'] = $user_id;
        header("Location: index.php?page=home");
        exit();
    } else {
        // Password doesn't match
        header("Location: login.php?error=1");
        exit();
    }
} else {
    // No user found
    header("Location: login.php?error=1");
    exit();
}
?>
