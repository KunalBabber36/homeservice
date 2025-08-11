<?php
session_start();
if (!isset($_SESSION['seller_id'])) {
    header("Location: seller_login.php");
    exit();
}

include '../admin/db_connect.php';

$order_id = intval($_POST['id']);
$status = intval($_POST['status']);
$seller_id = $_SESSION['seller_id'];

// Verify seller owns a product in this order
$check = $conn->query("
    SELECT oi.id FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    WHERE oi.order_id = $order_id AND p.seller_id = $seller_id
");

if ($check->num_rows > 0) {
    $update = $conn->query("UPDATE orders SET status = $status WHERE id = $order_id");
    if ($update) {
        header("Location: view_orders.php?msg=Order updated");
        exit();
    } else {
        echo "Failed to update order.";
    }
} else {
    echo "Unauthorized action.";
}
?>
