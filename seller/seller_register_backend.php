<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn = new mysqli("localhost", "root", "", "urbanji_db");

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Sanitize and receive POST data
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $mobile = $_POST['mobile'];
    $business_name = $_POST['business_name'];
    $payment_id = $_POST['razorpay_payment_id'];
    $payment_status = "paid";
    $duration = $_POST['duration']; // 1, 3, 6, or 12

    // Date settings
    date_default_timezone_set('Asia/Kolkata'); // Jharkhand time zone
    $start_date = date('Y-m-d H:i:s');
    $expiry_date = date('Y-m-d H:i:s', strtotime("+$duration months"));

    // Step 1: Check if email already exists
    $check_sql = "SELECT id FROM sellers WHERE email = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("s", $email);
    $check_stmt->execute();
    $check_stmt->store_result();

    if ($check_stmt->num_rows > 0) {
        echo "This email is already registered.";
    } else {
        // Step 2: Proceed to register
        $sql = "INSERT INTO sellers 
            (name, email, password, mobile, business_name, razorpay_payment_id, payment_status, duration, start_date, expiry_date) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            die("Prepare failed: " . $conn->error);
        }

        $stmt->bind_param("ssssssssss", $name, $email, $password, $mobile, $business_name, $payment_id, $payment_status, $duration, $start_date, $expiry_date);

        if ($stmt->execute()) {
            echo "Seller registered successfully!";
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
    }

    $check_stmt->close();
    $conn->close();
}
?>
