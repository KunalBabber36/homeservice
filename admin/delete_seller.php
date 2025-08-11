
<?php
include("db_connect.php");
$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM sellers WHERE id=$id");
header("Location: index.php?page=admin_manage_sellers");
exit;
