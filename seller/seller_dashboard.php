<?php
session_start();
if (!isset($_SESSION['seller_id'])) {
    header("Location: seller_login.php");
    exit();
}

if (isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY'] > 1800)) {
    session_unset();
    session_destroy();
    header("Location: seller_login.php?timeout=1");
    exit();
}
$_SESSION['LAST_ACTIVITY'] = time();

$conn = new mysqli('localhost', 'root', '', 'urbanji_db');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$seller_id = $_SESSION['seller_id'];

$membershipSql = "SELECT duration, start_date, expiry_date FROM sellers WHERE id = ?";
$membershipStmt = $conn->prepare($membershipSql);
$membershipStmt->bind_param("i", $seller_id);
$membershipStmt->execute();
$membershipResult = $membershipStmt->get_result();
$membershipData = $membershipResult->fetch_assoc();

$sql = "SELECT * FROM products WHERE seller_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $seller_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Seller Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light px-3 py-4">

<div class="container">

    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
        <h2 class="text-primary">👋 Welcome, <?php echo htmlspecialchars($_SESSION['seller_name']); ?></h2>
        <a href="seller_login.php" class="btn btn-outline-danger btn-sm">🚪 Logout</a>
    </div>

    <!-- Buttons -->
    <div class="mb-4 d-grid gap-2 d-md-flex">
        <a href="add_product.php" class="btn btn-success">➕ Add Product</a>
        <a href="manage_products.php" class="btn btn-secondary">📦 Manage Products</a>
        <a href="view_orders.php" class="btn btn-info text-white">🧾 View Orders</a>
    </div>

    <!-- Membership Info -->
    <?php
    $duration = isset($membershipData['duration']) ? $membershipData['duration'] : 'N/A';
    $startDate = isset($membershipData['start_date']) ? date("d M Y, h:i A", strtotime($membershipData['start_date'])) : 'Not Available';
    $expiryDate = isset($membershipData['expiry_date']) ? date("d M Y, h:i A", strtotime($membershipData['expiry_date'])) : 'Not Available';
    ?>
    <div class="card border-primary shadow-sm mb-4">
        <div class="card-body">
            <h5 class="card-title text-primary">📅 Membership Details</h5>
            <p class="card-text mb-0"><strong>Duration:</strong> <?php echo $duration; ?> month(s)</p>
            <p class="card-text mb-0"><strong>Start Date:</strong> <?php echo $startDate; ?></p>
            <p class="card-text"><strong>Expiry Date:</strong> <?php echo $expiryDate; ?></p>
        </div>
    </div>

    <!-- Product Table -->
    <div class="table-responsive mb-5">
        <table class="table table-bordered table-hover shadow-sm bg-white">
            <thead class="table-primary text-center">
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Price (₹)</th>
                    <th>Description</th>
                    <th>Available Parts</th>
                    <th>Available Services</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><div class="product-images" data-id="<?php echo $row['id']; ?>">Loading...</div></td>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td>₹<?php echo number_format($row['price'], 2); ?></td>
                    <td><?php echo htmlspecialchars($row['description']); ?></td>
                    <td>
                        <?php
                        $sizesSql = "SELECT size FROM sizes WHERE product_id = ?";
                        $sizesStmt = $conn->prepare($sizesSql);
                        if ($sizesStmt === false) die("SQL Error: " . $conn->error);
                        $sizesStmt->bind_param("i", $row['id']);
                        $sizesStmt->execute();
                        $sizesResult = $sizesStmt->get_result();
                        if ($sizesResult->num_rows > 0) {
                            echo '<ul class="mb-0">';
                            while ($size = $sizesResult->fetch_assoc()) {
                                echo '<li>' . htmlspecialchars($size['size']) . '</li>';
                            }
                            echo '</ul>';
                        } else {
                            echo '<em>None</em>';
                        }
                        $sizesStmt->close();
                        ?>
                    </td>
                    <td>
                        <?php
                        $colorsSql = "SELECT color FROM colours WHERE product_id = ?";
                        $colorsStmt = $conn->prepare($colorsSql);
                        if ($colorsStmt === false) die("SQL Error: " . $conn->error);
                        $colorsStmt->bind_param("i", $row['id']);
                        $colorsStmt->execute();
                        $colorsResult = $colorsStmt->get_result();
                        if ($colorsResult->num_rows > 0) {
                            echo '<ul class="mb-0">';
                            while ($color = $colorsResult->fetch_assoc()) {
                                echo '<li>' . htmlspecialchars($color['color']) . '</li>';
                            }
                            echo '</ul>';
                        } else {
                            echo '<em>None</em>';
                        }
                        $colorsStmt->close();
                        ?>
                    </td>
                    <td>
                        <a href="edit_product.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning mb-1">✏️ Edit</a>
                        <a href="delete_product.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this product?')">🗑️ Delete</a>
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>

</div>

<script>
// Load images dynamically
fetch('get_seller_products.php')
  .then(res => res.json())
  .then(products => {
    products.forEach(product => {
      const imageContainer = document.querySelector(`.product-images[data-id='${product.id}']`);
      if (imageContainer) {
        imageContainer.innerHTML = '';
        if (Array.isArray(product.image)) {
          product.image.forEach(img => {
            const imgElement = document.createElement('img');
            imgElement.src = `../${img}`;
            imgElement.width = 100;
            imgElement.classList.add('me-1', 'mb-1', 'img-thumbnail');
            imageContainer.appendChild(imgElement);
          });
        } else {
          imageContainer.innerHTML = '<em>No image</em>';
        }
      }
    });
  })
  .catch(err => {
    console.error("Image load error:", err);
  });
</script>

</body>
</html>

<?php
$stmt->close();
$membershipStmt->close();
$conn->close();
?>
