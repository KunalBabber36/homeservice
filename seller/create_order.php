<?php
header('Content-Type: application/json'); // 👈 Important

require 'vendor/autoload.php'; // Make sure Razorpay library is installed

use Razorpay\Api\Api;

$keyId = 'rzp_test_CnfLyuka1Uxuoo';  // Replace with your actual key ID
$keySecret = 's9OkPuUCR4huf8kMhcPPJ02h';     // Replace with your actual secret key

$api = new Api($keyId, $keySecret);

$orderData = [
    'receipt'         => 'seller_rcptid_11',
    'amount'          => 100000, // 1000 rupees in paise
    'currency'        => 'INR',
    'payment_capture' => 1 // auto capture
];

try {
    $razorpayOrder = $api->order->create($orderData);
    echo json_encode(['id' => $razorpayOrder['id']]);
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>
