<?php
include 'admin/db_connect.php'; // Adjust the path if your db connection file is elsewhere

$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$comment = $_POST['comment'];

// Prepare and bind
$stmt = $conn->prepare("INSERT INTO contacts (name, email, phone, comment) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $name, $email, $phone, $comment);

if ($stmt->execute()) {
    echo "Message submitted successfully.";
} else {
    echo "Error: " . $conn->error;
}

$stmt->close();
$conn->close();
?>
