<?php
$conn = new mysqli("localhost", "root", "", "urbanji_db");

if ($conn->connect_error) {
    die(json_encode(['status' => 'error', 'message' => 'DB connection failed']));
}

if (isset($_POST['email'])) {
    $email = $_POST['email'];
    $today = date('Y-m-d H:i:s');

    $sql = "SELECT expiry_date FROM sellers WHERE email = ? AND expiry_date > ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $email, $today);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        echo json_encode(['status' => 'exists', 'message' => 'You already have an active membership.']);
    } else {
        echo json_encode(['status' => 'new']);
    }

    $stmt->close();
    $conn->close();
}
?>
