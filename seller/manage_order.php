<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Order</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .manage-card {
            max-width: 500px;
            margin: auto;
            margin-top: 50px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .manage-card .card-header {
            background-color: #007bff;
            color: white;
        }
        .btn-primary {
            width: 100%;
        }
    </style>
</head>
<body>

<?php
session_start();
if (!isset($_SESSION['seller_id'])) {
    header("Location: seller_login.php");
    exit();
}

include '../admin/db_connect.php';

$order_id = intval($_GET['id'] ?? 0);
$seller_id = $_SESSION['seller_id'];

// Check if the seller has products in this order
$check = $conn->query("
    SELECT oi.id, o.status FROM order_items oi 
    JOIN products p ON oi.product_id = p.id 
    JOIN orders o ON o.id = oi.order_id
    WHERE oi.order_id = $order_id AND p.seller_id = $seller_id
    LIMIT 1
");

if ($check->num_rows === 0) {
    echo "<div class='container mt-5 alert alert-danger'>Unauthorized or Invalid Order.</div>";
    exit();
}

$order = $check->fetch_assoc();
$status = $order['status'];
?>

<div class="card manage-card">
    <div class="card-header">
        <h4 class="mb-0">Manage Order #<?php echo $order_id ?></h4>
    </div>
    <div class="card-body">
        <form action="update_order_backend.php" method="POST" id="update-order">
            <input type="hidden" name="id" value="<?php echo $order_id ?>">
            <div class="form-group">
                <label for="status">Order Status</label>
                <select name="status" id="status" class="form-control">
                    <option value="0" <?php echo $status == 0 ? 'selected' : '' ?>>Pending</option>
                    <option value="1" <?php echo $status == 1 ? 'selected' : '' ?>>Verified</option>
                    <option value="2" <?php echo $status == 2 ? 'selected' : '' ?>>Shipped</option>
                    <option value="3" <?php echo $status == 3 ? 'selected' : '' ?>>Delivered</option>
                    <option value="4" <?php echo $status == 4 ? 'selected' : '' ?>>Cancelled</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Update Order</button>
        </form>
    </div>
</div>

</body>
</html>
