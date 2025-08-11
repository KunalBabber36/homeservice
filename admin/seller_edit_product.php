<?php
session_start();
include("db_connect.php");

if (!isset($_GET['id'])) {
    echo "Product ID missing.";
    exit;
}

$product_id = intval($_GET['id']);

// Fetch product details
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

if (!$product) {
    echo "Product not found.";
    exit;
}

// Fetch sizes and colours
$sizes_result = $conn->query("SELECT size FROM sizes WHERE product_id = $product_id");
$sizes = [];
while ($row = $sizes_result->fetch_assoc()) {
    $sizes[] = $row['size'];
}

$colours_result = $conn->query("SELECT color FROM colours WHERE product_id = $product_id");
$colours = [];
while ($row = $colours_result->fetch_assoc()) {
    $colours[] = $row['color'];
}

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $price = floatval($_POST['price']);
    $description = $_POST['description'];
    $sizes = array_map('trim', explode(',', $_POST['available_parts']));
    $colours = array_map('trim', explode(',', $_POST['available_service']));
    
    $image_paths = json_decode($product['image'], true) ?? [];

    // Delete selected image
    if (isset($_POST['delete_image'])) {
        $img_to_delete = $_POST['delete_image'];
        $image_paths = array_filter($image_paths, fn($img) => $img !== $img_to_delete);
        $img_path_on_server = '../' . $img_to_delete;
        if (file_exists($img_path_on_server)) {
            unlink($img_path_on_server);
        }
    }

    // Upload new images
    if (!empty($_FILES['image']['name'][0])) {
        foreach ($_FILES['image']['name'] as $key => $img_name) {
            $tmp = $_FILES['image']['tmp_name'][$key];
            $ext = strtolower(pathinfo($img_name, PATHINFO_EXTENSION));
            if (!in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])) continue;

            $upload_dir = '../assets/uploads/products/' . $product['item_code'];
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);

            $img_file = 'img_' . uniqid() . '.' . $ext;
            $relative_path = 'assets/uploads/products/' . $product['item_code'] . '/' . $img_file;

            if (move_uploaded_file($tmp, $upload_dir . '/' . $img_file)) {
                $image_paths[] = $relative_path;
            }
        }
    }

    $image_json = json_encode($image_paths);

    // Update main product data
    $update_stmt = $conn->prepare("UPDATE products SET name=?, price=?, description=?, image=? WHERE id=?");
    $update_stmt->bind_param("sdssi", $name, $price, $description, $image_json, $product_id);
    $update_stmt->execute();

    // Update sizes and colors
    $conn->query("DELETE FROM sizes WHERE product_id = $product_id");
    foreach ($sizes as $size) {
        if (!empty($size)) {
            $s_stmt = $conn->prepare("INSERT INTO sizes (product_id, size) VALUES (?, ?)");
            $s_stmt->bind_param("is", $product_id, $size);
            $s_stmt->execute();
        }
    }

    $conn->query("DELETE FROM colours WHERE product_id = $product_id");
    foreach ($colours as $color) {
        if (!empty($color)) {
            $c_stmt = $conn->prepare("INSERT INTO colours (product_id, color) VALUES (?, ?)");
            $c_stmt->bind_param("is", $product_id, $color);
            $c_stmt->execute();
        }
    }

    header("Location: admin_manage_products.php?msg=updated");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Seller Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2>Edit Seller Product</h2>
    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label>Name:</label>
            <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Price (₹):</label>
            <input type="number" name="price" value="<?= $product['price'] ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Description:</label>
            <textarea name="description" class="form-control" required><?= htmlspecialchars($product['description']) ?></textarea>
        </div>
        <div class="mb-3">
            <label>Available Sizes (comma-separated):</label>
            <input type="text" name="available_parts" value="<?= htmlspecialchars(implode(', ', $sizes)) ?>" class="form-control">
        </div>
        <div class="mb-3">
            <label>Available Colors (comma-separated):</label>
            <input type="text" name="available_service" value="<?= htmlspecialchars(implode(', ', $colours)) ?>" class="form-control">
        </div>
        <div class="mb-3">
            <label>Current Images:</label><br>
            <?php
            $img_array = json_decode($product['image'], true);
            if ($img_array) {
                foreach ($img_array as $img_path) {
                    echo '<div class="d-inline-block me-2 mb-2">';
                    echo '<img src="../' . htmlspecialchars($img_path) . '" width="120" class="img-thumbnail">';
                    echo '<br><button type="submit" name="delete_image" value="' . $img_path . '" class="btn btn-danger btn-sm mt-2">Delete</button>';
                    echo '</div>';
                }
            }
            ?>
        </div>
        <div class="mb-3">
            <label>Upload New Images:</label>
            <input type="file" name="image[]" class="form-control" multiple>
        </div>
        <button type="submit" class="btn btn-primary">Update Product</button>
        <a href="admin_manage_products.php" class="btn btn-secondary">Cancel</a>
    </form>
</body>
</html>
