<?php
include("db_connect.php");
$id = $_GET['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $expiry = $_POST['expiry_date'];
    mysqli_query($conn, "UPDATE sellers SET expiry_date='$expiry' WHERE id=$id");
    echo "Expiry updated. <a href='admin_manage_sellers.php'>Back</a>";
    exit;
}

$result = mysqli_query($conn, "SELECT * FROM sellers WHERE id=$id");
$row = mysqli_fetch_assoc($result);
?>

<form method="post">
    <label>Expiry Date: </label>
    <input type="date" name="expiry_date" value="<?= $row['expiry_date'] ?>" required>
    <button type="submit">Update</button>
</form>
