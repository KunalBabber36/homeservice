<!-- <?php
include 'admin/db_connect.php';
session_start();

$user_id = $_SESSION['user_id'];
$orders = $conn->query("SELECT * FROM orders WHERE user_id = $user_id ORDER BY id DESC");
?>

<h3>Your Orders</h3>
<?php while ($order = $orders->fetch_assoc()): ?>
    <div style="border:1px solid #ccc; padding:10px; margin:10px 0;">
        <strong>Order ID:</strong> <?= $order['id'] ?><br>
        <strong>Amount:</strong> ₹<?= $order['total_amount'] ?><br>
        <strong>Status:</strong> <?= $order['status'] ?><br>
        <strong>Date:</strong> <?= $order['created_at'] ?>
    </div>
<?php endwhile; ?> -->
