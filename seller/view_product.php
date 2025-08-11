<?php
// Connect to database
$conn = new mysqli('localhost', 'root', '', 'urbanji_db');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get product by item_code
$item_code = $_GET['c'] ?? '';
$stmt = $conn->prepare("SELECT * FROM products WHERE item_code = ?");
$stmt->bind_param("s", $item_code);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $product = $result->fetch_assoc();
    ?>

    <h1><?= htmlspecialchars($product['name']) ?></h1>
    <p><strong>Price:</strong> ₹<?= number_format($product['price'], 2) ?></p>
    <p><strong>Description:</strong> <?= nl2br(htmlspecialchars($product['description'])) ?></p>

    <?php if (!empty($product['image'])): ?>
        <img src="<?= $product['image'] ?>" alt="Product Image" style="max-width: 300px;">
    <?php endif; ?>

    <?php if (!empty($product['available_parts'])): ?>
        <p><strong>Available Parts:</strong> <?= nl2br(htmlspecialchars($product['available_parts'])) ?></p>
    <?php endif; ?>

    <?php if (!empty($product['available_service'])): ?>
        <p><strong>Available Service:</strong> <?= nl2br(htmlspecialchars($product['available_service'])) ?></p>
    <?php endif; ?>

    <?php
} else {
    echo "Product not found.";
}

$stmt->close();
$conn->close();
?>
