<?php
include("db_connect.php");

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];
    $result = mysqli_query($conn, "DELETE FROM products WHERE id=$id");

    if ($result) {
        echo "<p style='color: green;'>Product deleted successfully.</p>";
    } else {
        echo "<p style='color: red;'>Error deleting product: " . mysqli_error($conn) . "</p>";
    }
} else {
    echo "<p style='color: red;'>Invalid or missing product ID.</p>";
}
?>
<a href="admin_manage_products.php">Go Back</a>
