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

// Fetch product
$sql = "SELECT * FROM products WHERE id = ? AND seller_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $product_id, $seller_id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();
// Fetch sizes
$sizes_result = $conn->query("SELECT size FROM sizes WHERE product_id = $product_id");
$sizes = [];
while ($row = $sizes_result->fetch_assoc()) {
    $sizes[] = $row['size'];
}

// Fetch colours
$colours_result = $conn->query("SELECT color FROM colours WHERE product_id = $product_id");
$colours = [];
while ($row = $colours_result->fetch_assoc()) {
    $colours[] = $row['color'];
}

if (!$product) {
    echo "Product not found or unauthorized access.";
    exit();
}

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $price = floatval($_POST['price']);
    $description = $_POST['description'];
    $sizes = array_map('trim', explode(',', $_POST['available_parts']));
    $colours = array_map('trim', explode(',', $_POST['available_service']));
    
    $image_paths = json_decode($product['image'], true) ?? [];

    // Handle image deletion
    if (isset($_POST['delete_image'])) {
        $image_to_delete = $_POST['delete_image'];
        $image_paths = array_filter($image_paths, function ($img) use ($image_to_delete) {
            return $img !== $image_to_delete;
        });

        // Remove the image file from the server
        $image_to_delete_path = '../' . $image_to_delete;
        if (file_exists($image_to_delete_path)) {
            unlink($image_to_delete_path);
        }
    }

    // Handle new image uploads
    if (!empty($_FILES['image']['name'][0])) {
        foreach ($_FILES['image']['name'] as $key => $img_name) {
            $img_tmp = $_FILES['image']['tmp_name'][$key];
            $img_ext = strtolower(pathinfo($img_name, PATHINFO_EXTENSION));

            if (!in_array($img_ext, ['jpg', 'jpeg', 'png', 'gif'])) {
                echo "Invalid image type: $img_name"; exit();
            }

            if ($_FILES['image']['size'][$key] > 2 * 1024 * 1024) {
                echo "Image $img_name exceeds 2MB."; exit();
            }

            $upload_dir = '../assets/uploads/products/' . $product['item_code'];
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }

            $img_file = 'img_' . uniqid() . '.' . $img_ext;
            $relative_path = 'assets/uploads/products/' . $product['item_code'] . '/' . $img_file;

            if (move_uploaded_file($img_tmp, $upload_dir . '/' . $img_file)) {
                $image_paths[] = $relative_path;
            }
        }
    }

    // Encode to JSON
    $image_json = json_encode($image_paths);

    $stmt = $conn->prepare("UPDATE products SET name = ?, price = ?, description = ?, image = ? WHERE id = ? AND seller_id = ?");
    $stmt->bind_param("sdssii", $name, $price, $description, $image_json, $product_id, $seller_id);

    if ($stmt->execute()) {
        // Delete existing sizes and colours
        $conn->query("DELETE FROM sizes WHERE product_id = $product_id");
        $conn->query("DELETE FROM colours WHERE product_id = $product_id");

        // Insert updated sizes
        foreach ($sizes as $size) {
            if (!empty($size)) {
                $s_stmt = $conn->prepare("INSERT INTO sizes (product_id, size) VALUES (?, ?)");
                $s_stmt->bind_param("is", $product_id, $size);
                $s_stmt->execute();
            }
        }

        // Insert updated colours
        foreach ($colours as $color) {
            if (!empty($color)) {
                $c_stmt = $conn->prepare("INSERT INTO colours (product_id, color) VALUES (?, ?)");
                $c_stmt->bind_param("is", $product_id, $color);
                $c_stmt->execute();
            }
        }

        header("Location: seller_dashboard.php?msg=updated");
        exit();
    } else {
        echo "Error updating product: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2>Edit Product</h2>
    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="name" class="form-label">Name:</label>
            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" class="form-control" required>
        </div>
        
        <div class="mb-3">
            <label for="price" class="form-label">Price (₹):</label>
            <input type="number" id="price" name="price" step="0.01" value="<?php echo $product['price']; ?>" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="available_parts" class="form-label">Available Parts (comma-separated):</label>
            <input type="text" id="available_parts" name="available_parts" value="<?php echo htmlspecialchars(implode(', ', $sizes)); ?>" class="form-control">
        </div>

        <div class="mb-3">
            <label for="available_service" class="form-label">Available Services (comma-separated):</label>
            <input type="text" id="available_service" name="available_service" value="<?php echo htmlspecialchars(implode(', ', $colours)); ?>" class="form-control">
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description:</label>
            <textarea id="description" name="description" class="form-control" required><?php echo htmlspecialchars($product['description']); ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Current Images:</label><br>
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
            <label for="image" class="form-label">Change Images:</label>
            <input type="file" id="image" name="image[]" class="form-control" multiple>
        </div>

        <button type="submit" class="btn btn-primary">Update Product</button>
        <a href="seller_dashboard.php" class="btn btn-secondary">Back</a>
    </form>
</body>
</html>
