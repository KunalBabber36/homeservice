<?php
session_start();

$conn = new mysqli('localhost', 'root', '', 'urbanji_db');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (!isset($_SESSION['seller_id'])) {
    die("Unauthorized access. Please log in.");
}

$seller_id = (int) $_SESSION['seller_id'];

$query = "SELECT 
            o.id AS order_id,
            o.date_created,
            oi.product_id,
            oi.qty,
            p.name AS product_name,
            u.firstname,
            u.lastname,
            u.contact,
            u.address,
            u.email
          FROM orders o
          JOIN order_items oi ON o.id = oi.order_id
          JOIN products p ON oi.product_id = p.id
          JOIN users u ON o.user_id = u.id
          WHERE p.seller_id = $seller_id
          ORDER BY o.id DESC";

$result = $conn->query($query);

if (!$result) {
    die("Query failed: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seller Orders</title>
    <!-- Bootstrap 4 CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <!-- Custom Styles -->
    <style>
        body {
            background-color: #f4f7fa;
        }

        .container {
            max-width: 1200px;
            padding-top: 50px;
        }

        .list-group-item {
            background-color: #ffffff;
            border: 1px solid #dcdfe6;
            border-radius: 8px;
            margin-bottom: 10px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s ease;
        }

        .list-group-item:hover {
            transform: scale(1.02);
        }

        .list-group-item .btn {
            background-color: #007bff;
            color: #fff;
            font-weight: 500;
            border-radius: 5px;
        }

        .list-group-item .btn:hover {
            background-color: #0056b3;
        }

        .order-details {
            font-size: 14px;
            color: #555;
        }

        .order-details strong {
            color: #333;
        }

        .order-header {
            margin-bottom: 20px;
        }

        .order-header h3 {
            color: #333;
            font-weight: 600;
        }

        .btn-primary {
            font-weight: 600;
        }

        .order-header .btn {
            border-radius: 25px;
        }

        .card {
            border: none;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-top: 40px;
        }

        .card-header {
            background-color: #007bff;
            color: white;
            border-radius: 8px 8px 0 0;
        }

        .card-body {
            padding: 30px;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .order-details {
                font-size: 12px;
            }

            .order-header h3 {
                font-size: 1.5rem;
            }

            .btn-primary {
                font-size: 0.9rem;
            }

            .list-group-item {
                padding: 15px;
            }
        }

        @media (max-width: 576px) {
            .order-details {
                font-size: 11px;
            }

            .card-body {
                padding: 15px;
            }

            .list-group-item {
                font-size: 12px;
            }

            .order-header h3 {
                font-size: 1.2rem;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="order-header">
        <h3 class="mb-4">Your Product Orders</h3>
        <a href="add_product.php" class="btn btn-primary mb-3">
            <i class="fas fa-plus-circle"></i> Add New Product
        </a>
    </div>

    <div class="card">
        <div class="card-header">
            <h5>Order List</h5>
        </div>
        <div class="card-body">
            <div class="list-group">
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="list-group-item d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center">
                        <div class="order-details">
                            <strong>Order #<?= $row['order_id']; ?></strong><br>
                            <small>Date: <?= $row['date_created']; ?></small><br>
                            <strong>Product:</strong> <?= htmlspecialchars($row['product_name']); ?><br>
                            <strong>Quantity:</strong> <?= $row['qty']; ?><br><br>

                            <strong>Ordered By:</strong><br>
                            <strong>Name:</strong> <?= htmlspecialchars($row['firstname'] . ' ' . $row['lastname']); ?><br>
                            <strong>Email:</strong> <?= htmlspecialchars($row['email']); ?><br>
                            <strong>Phone:</strong> <?= htmlspecialchars($row['contact']); ?><br>
                            <strong>Address:</strong> <?= htmlspecialchars($row['address']); ?>
                        </div>

                        <a href="manage_order.php?id=<?= $row['order_id']; ?>" class="btn btn-sm btn-primary mt-2 mt-md-0">
                            <i class="fas fa-cogs"></i> Manage
                        </a>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
</div>

<!-- Optional JS and Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js"></script>
</body>
</html>
