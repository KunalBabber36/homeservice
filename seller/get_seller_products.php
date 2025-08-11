<?php
session_start();
include '../admin/db_connect.php';

if (!isset($_SESSION['seller_id'])) {
    echo json_encode(['error' => 'Unauthorized access.']);
    exit();
}

$seller_id = intval($_SESSION['seller_id']);

$query = "SELECT * FROM products WHERE seller_id = $seller_id";
$result = $conn->query($query);

$products = [];

while ($row = $result->fetch_assoc()) {
    $product_id = $row['id'];

    // Decode main images (stored as JSON)
    $row['image'] = json_decode($row['image'], true);

    // Fetch additional images
    $additional = [];
    $img_res = $conn->query("SELECT image_path FROM product_images WHERE product_id = $product_id");
    while ($img = $img_res->fetch_assoc()) {
        $additional[] = $img['image_path'];
    }
    $row['additional_images'] = $additional;

    // Fetch sizes
    $sizes = [];
    $size_res = $conn->query("SELECT size FROM sizes WHERE product_id = $product_id");
    while ($s = $size_res->fetch_assoc()) {
        $sizes[] = $s['size'];
    }
    $row['sizes'] = $sizes;

    // Fetch colors
    $colors = [];
    $color_res = $conn->query("SELECT color FROM colours WHERE product_id = $product_id");
    while ($c = $color_res->fetch_assoc()) {
        $colors[] = $c['color'];
    }
    $row['colors'] = $colors;

    $products[] = $row;
}

header('Content-Type: application/json');
echo json_encode($products);
