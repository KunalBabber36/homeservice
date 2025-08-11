<?php
session_start();

// Database connection
$conn = new mysqli('localhost', 'root', '', 'urbanji_db');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if login fields are set
if (!isset($_POST['email']) || !isset($_POST['password'])) {
    echo "Email or password not provided.";
    exit();
}

// Get and sanitize inputs
$email = $_POST['email'];
$password = $_POST['password'];

// Prepare the SQL statement
$query = $conn->prepare("SELECT * FROM sellers WHERE email = ? AND payment_status = 'paid'");
if (!$query) {
    die("Prepare failed: " . $conn->error);
}

$query->bind_param("s", $email);
$query->execute();
$result = $query->get_result();
$seller = $result->fetch_assoc();

if ($seller && password_verify($password, $seller['password'])) {
    // Set session variables
    $_SESSION['seller_id'] = $seller['id'];
    $_SESSION['seller_name'] = $seller['business_name'];

    // Redirect to dashboard
    header("Location: seller_dashboard.php");
    exit();
} else {
    // Optional: redirect to login with error message
    echo "Invalid credentials or payment not completed.";
    // header("Location: seller_login.php?error=1");
    exit();
}
?>
