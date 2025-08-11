<?php
session_start();
if (!isset($_SESSION['seller_id'])) {
    header("Location: seller_login.php");
    exit();
}

$conn = new mysqli('localhost', 'root', '', 'urbanji_db');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$product_id = $_GET['id'];
$seller_id = $_SESSION['seller_id'];

// Optional: delete image file from server
$image_query = $conn->prepare("SELECT image FROM products WHERE id = ? AND seller_id = ?");
$image_query->bind_param("ii", $product_id, $seller_id);
$image_query->execute();
$image_result = $image_query->get_result();
if ($row = $image_result->fetch_assoc()) {
    $image_path = "../" . $row['image'];
    if (file_exists($image_path)) {
        unlink($image_path);
    }
}

// Delete product
$stmt = $conn->prepare("DELETE FROM products WHERE id = ? AND seller_id = ?");
$stmt->bind_param("ii", $product_id, $seller_id);
$stmt->execute();

header("Location: seller_dashboard.php?msg=deleted");
exit();
?>
