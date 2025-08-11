<?php
session_start();
include '../admin/db_connect.php';

if (!isset($_SESSION['seller_id'])) {
    echo "Unauthorized access.";
    exit();
}

$seller_id = intval($_SESSION['seller_id']);
$id = isset($_POST['id']) ? intval($_POST['id']) : 0;
$name = trim($_POST['name'] ?? '');
$price = floatval($_POST['price'] ?? 0);
$description = trim($_POST['description'] ?? '');
$category_id = intval($_POST['category_id'] ?? 0);
$parts = $_POST['size'] ?? [];
$services = $_POST['color'] ?? [];

// Validation
if (empty($name) || $price <= 0 || $category_id <= 0) {
    echo "All required fields must be filled and price must be > 0.";
    exit();
}

// Generate or reuse item_code
$item_code = $id == 0 ? 'item_' . uniqid() : $conn->query("SELECT item_code FROM products WHERE id = $id")->fetch_assoc()['item_code'] ?? 'item_' . uniqid();

$image_paths = [];

if (isset($_FILES['image']) && is_array($_FILES['image']['tmp_name'])) {
    foreach ($_FILES['image']['tmp_name'] as $key => $tmp_name) {
        if ($_FILES['image']['error'][$key] !== 0) continue;

        $img_name = $_FILES['image']['name'][$key];
        $img_ext = strtolower(pathinfo($img_name, PATHINFO_EXTENSION));

        if (!in_array($img_ext, ['jpg', 'jpeg', 'png', 'gif'])) continue;
        if ($_FILES['image']['size'][$key] > 2 * 1024 * 1024) continue;

        $upload_dir = '../assets/uploads/products/' . $item_code;
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);

        $img_file = 'img_' . uniqid() . '.' . $img_ext;
        $final_path = $upload_dir . '/' . $img_file;
        $image_url = 'assets/uploads/products/' . $item_code . '/' . $img_file;

        if (move_uploaded_file($tmp_name, $final_path)) {
            $image_paths[] = $image_url;
        }
    }
}

// Convert uploaded image paths to JSON string
$image_json = json_encode($image_paths);

// Insert or update product
if ($id == 0) {
    $stmt = $conn->prepare("INSERT INTO products (seller_id, category_id, name, price, description, item_code, image) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iisdsss", $seller_id, $category_id, $name, $price, $description, $item_code, $image_json);
    if ($stmt->execute()) {
        $product_id = $stmt->insert_id;
    } else {
        echo "Insert failed: " . $conn->error;
        exit();
    }
} else {
    $update_sql = "UPDATE products SET category_id = ?, name = ?, price = ?, description = ?";
    $params = [$category_id, $name, $price, $description];
    $types = "iisd";

    if (!empty($image_paths)) {
        $update_sql .= ", image = ?";
        $params[] = $image_json;
        $types .= "s";
    }

    $update_sql .= " WHERE id = ?";
    $params[] = $id;
    $types .= "i";

    $stmt = $conn->prepare($update_sql);
    $stmt->bind_param($types, ...$params);
    if (!$stmt->execute()) {
        echo "Update failed: " . $conn->error;
        exit();
    }
    $product_id = $id;
}

// Delete old parts and services if updating
if ($id > 0) {
    $conn->query("DELETE FROM sizes WHERE product_id = $product_id");
    $conn->query("DELETE FROM colours WHERE product_id = $product_id");
}

// Insert new sizes
foreach ($parts as $part) {
    $part = trim($part);
    if (!empty($part)) {
        $stmt = $conn->prepare("INSERT INTO sizes (product_id, size) VALUES (?, ?)");
        $stmt->bind_param("is", $product_id, $part);
        $stmt->execute();
    }
}

// Insert new colors
foreach ($services as $service) {
    $service = trim($service);
    if (!empty($service)) {
        $stmt = $conn->prepare("INSERT INTO colours (product_id, color) VALUES (?, ?)");
        $stmt->bind_param("is", $product_id, $service);
        $stmt->execute();
    }
}

// ✅ Handle additional image uploads
if (!empty($_FILES['additional_images']['name'][0])) {
    $upload_dir = '../assets/uploads/products/' . $item_code;
    foreach ($_FILES['additional_images']['tmp_name'] as $index => $tmp_name) {
        $img_name = $_FILES['additional_images']['name'][$index];
        $img_tmp = $_FILES['additional_images']['tmp_name'][$index];
        $img_ext = strtolower(pathinfo($img_name, PATHINFO_EXTENSION));

        if (!in_array($img_ext, ['jpg', 'jpeg', 'png', 'gif'])) {
            continue; // skip invalid file
        }

        if ($_FILES['additional_images']['size'][$index] > 2 * 1024 * 1024) {
            continue; // skip too large file
        }

        $img_file = 'add_' . uniqid() . '.' . $img_ext;
        $add_image_path = 'assets/uploads/products/' . $item_code . '/' . $img_file;

        if (move_uploaded_file($img_tmp, $upload_dir . '/' . $img_file)) {
            $stmt = $conn->prepare("INSERT INTO product_images (product_id, image_path) VALUES (?, ?)");
            $stmt->bind_param("is", $product_id, $add_image_path);
            $stmt->execute();
        }
    }
}

echo "success";
?>
