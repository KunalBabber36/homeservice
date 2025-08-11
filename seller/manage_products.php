<?php
session_start();

$conn = new mysqli('localhost', 'root', '', 'urbanji_db');

// Check if connection is successful
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$seller_id = $_SESSION['seller_id'];

// Base query
$search_query = "";
$base_query = "SELECT * FROM products WHERE seller_id = $seller_id";

// Search functionality
if (isset($_POST['search'])) {
    $search_query = $_POST['search'];
    $base_query .= " AND name LIKE '%$search_query%'";
}

// Get total products for pagination
$total_result = $conn->query(str_replace("*", "COUNT(*) AS total", $base_query));
$total_row = $total_result->fetch_assoc();
$total_products = $total_row['total'];

// Pagination
$limit = 10;
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
$offset = ($page - 1) * $limit;
$query = $base_query . " LIMIT $limit OFFSET $offset";
$result = $conn->query($query);

$total_pages = ceil($total_products / $limit);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products</title>
    <!-- Bootstrap 4 CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        .product-table {
            margin-top: 20px;
        }

        .product-table th, .product-table td {
            text-align: center;
        }

        .product-table th {
            background-color: #007bff;
            color: white;
        }

        .product-table tbody tr:hover {
            background-color: #f1f1f1;
        }

        .btn-edit, .btn-delete {
            font-size: 1rem;
            padding: 5px 10px;
            border-radius: 5px;
            color: white;
            white-space: nowrap;
        }

        .btn-edit {
            background-color: #28a745;
        }

        .btn-edit:hover {
            background-color: #218838;
        }

        .btn-delete {
            background-color: #dc3545;
        }

        .btn-delete:hover {
            background-color: #c82333;
        }

        .pagination {
            margin-top: 20px;
            justify-content: center;
        }

        .pagination .page-item.active .page-link {
            background-color: #007bff;
            border-color: #007bff;
        }
    </style>
</head>
<body>

<div class="container">
    <h3 class="my-4 text-center">Manage Your Products</h3>

    <!-- Search Bar -->
    <form method="POST" class="mb-4">
        <div class="form-group row justify-content-center">
            <div class="col-12 col-md-6">
                <input type="text" name="search" class="form-control" placeholder="Search products..." value="<?= htmlspecialchars($search_query); ?>">
            </div>
        </div>
    </form>

    <!-- Product Table -->
    <div class="table-responsive">
        <table class="table table-striped product-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Product Name</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['id']; ?></td>
                            <td><?= htmlspecialchars($row['name']); ?></td>
                            <td>₹<?= $row['price']; ?></td>
                            <td><?= $row['stock']; ?></td>
                            <td>
                                <div class="d-flex flex-column flex-md-row justify-content-center align-items-center">
                                    <a href="edit_product.php?id=<?= $row['id']; ?>" class="btn btn-edit mb-2 mb-md-0 mr-md-2">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <a href="delete_product.php?id=<?= $row['id']; ?>" class="btn btn-delete" onclick="return confirm('Are you sure you want to delete this product?');">
                                        <i class="fas fa-trash-alt"></i> Delete
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5">No products found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <nav aria-label="Page navigation">
        <ul class="pagination">
            <?php if ($page > 1): ?>
                <li class="page-item"><a class="page-link" href="?page=<?= $page - 1; ?>">Previous</a></li>
            <?php endif; ?>
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <li class="page-item <?= $i == $page ? 'active' : ''; ?>"><a class="page-link" href="?page=<?= $i; ?>"><?= $i; ?></a></li>
            <?php endfor; ?>
            <?php if ($page < $total_pages): ?>
                <li class="page-item"><a class="page-link" href="?page=<?= $page + 1; ?>">Next</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</div>

<!-- Bootstrap JS & dependencies -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js"></script>

</body>
</html>
