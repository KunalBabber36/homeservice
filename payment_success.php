<?php
include 'admin/db_connect.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $payment_id = $_POST['payment_id'];
    $amount = $_POST['amount'];
    $user_id = $_SESSION['user_id'];

    // Generate unique order reference
    $ref_id = strtoupper(substr(md5(time()), 0, 10));
    $delivery_address = $_SESSION['user_address'] ?? 'N/A';
    $date = date("Y-m-d H:i:s");

    // Insert order
    $insert_order = $conn->query("INSERT INTO orders (ref_id, user_id, delivery_address, status, date_created) VALUES ('$ref_id', '$user_id', '$delivery_address', 0, '$date')");
    
    if ($insert_order) {
        $order_id = $conn->insert_id;

        // Get cart items
        $cart_items = $conn->query("SELECT * FROM cart WHERE user_id = $user_id");

        while ($item = $cart_items->fetch_assoc()) {
            $product_id = $item['product_id'];
            $qty = $item['qty'];

            // Insert each product into order_items
            $conn->query("INSERT INTO order_items (order_id, product_id, qty) VALUES ($order_id, $product_id, $qty)");
        }

        // Clear cart after placing order
        $conn->query("DELETE FROM cart WHERE user_id = $user_id");

        echo "1";
    } else {
        echo "0";
    }
}
?>
