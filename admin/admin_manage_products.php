<?php
include("db_connect.php");
session_start();

// Fetch all products with seller info
$query = "SELECT p.*, s.name AS seller_name, s.email AS seller_email
          FROM products p
          JOIN sellers s ON p.seller_id = s.id";
$result = mysqli_query($conn, $query);

echo "<h2>All Sellers Products (Admin Panel)</h2>";
echo "<table border='1' cellpadding='8' cellspacing='0'>
<tr>
    <th>ID</th>
    <th>Product Name</th>
    <th>Price</th>
    <th>Image</th>
    <th>Seller Name</th>
    <th>Seller Email</th>
    <th>Actions</th>
</tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['name']}</td>
        <td>₹{$row['price']}</td>
        <td><img src='{$row['image']}' width='60'></td>
        <td>{$row['seller_name']}</td>
        <td>{$row['seller_email']}</td>
        <td>
            <a href='seller_edit_product.php?id={$row['id']}'>Edit</a> | 
            <a href='seller_delete_product.php?id={$row['id']}' onclick=\"return confirm('Are you sure you want to delete this product?');\">Delete</a>
        </td>
    </tr>";
}
echo "</table>";
?>
