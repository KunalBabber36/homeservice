<?php
include 'db_connect.php';

// Sanitize inputs
$firstname = $conn->real_escape_string($_POST['firstname']);
$middlename = $conn->real_escape_string($_POST['middlename']);
$lastname = $conn->real_escape_string($_POST['lastname']);
$contact = $conn->real_escape_string($_POST['contact']);
$address = $conn->real_escape_string($_POST['address']);
$email = $conn->real_escape_string($_POST['email']);
$password = $_POST['password'];
$cpass = $_POST['cpass'];

// Optional: Check if passwords match
if ($password !== $cpass) {
    echo "<script>alert('Passwords do not match.'); window.history.back();</script>";
    exit;
}

// Encrypt password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Insert user
$sql = "INSERT INTO users (firstname, middlename, lastname, contact, address, email, password)
        VALUES ('$firstname', '$middlename', '$lastname', '$contact', '$address', '$email', '$hashed_password')";

if ($conn->query($sql)) {
    echo "<script>alert('Data stored successfully'); window.location.href='./login.php';</script>";
} else {
    echo "<script>alert('Error: " . $conn->error . "'); window.history.back();</script>";
}
?>
