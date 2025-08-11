<?php
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}
?>

<?php
include("db_connect.php");
?>

<!DOCTYPE html>

<html>
<head>
    <title>All Seller Products</title>
    <link rel="stylesheet" href="path/to/your/adminlte/css/styles.css"> <!-- Adjust the path -->
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 10px;
            text-align: center;
        }
        img {
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>All Sellers' Products</h2>
        <table border="1">
            <tr>
                <th>ID</th>
                <th>Product Name</th>
                <th>Price</th>
                <th>Image</th>
                <th>Seller Name</th>
                <th>Seller Email</th>
                <th>Actions</th>
            </tr>

        <?php
        $query = "SELECT p.*, s.name AS seller_name, s.email AS seller_email
                  FROM products p
                  JOIN sellers s ON p.seller_id = s.id";
        $result = mysqli_query($conn, $query);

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
        ?>
    </table>
</div>

</body>
</html> 
