<?php
session_start();
include "db.php";

header('Content-Type: application/json');

// Must be logged in
if (!isset($_SESSION['customer_id'])) {
    echo json_encode(["success" => false, "message" => "Customer not logged in"]);
    exit;
}

$customer_id = $_SESSION['customer_id'];

// Read incoming JSON
$data = json_decode(file_get_contents("php://input"), true);

if (!$data || !isset($data['items']) || !isset($data['summary'])) {
    echo json_encode(["success" => false, "message" => "Invalid data"]);
    exit;
}

$order_name = $conn->real_escape_string($data['summary']);

// Generate Order ID
$orderId = "TK" . rand(10000000, 99999999);
 


// INSERT (NO total column)
$stmt = $conn->prepare("
    INSERT INTO orders (order_id, customer_id, order_name, payment_status)
    VALUES (?, ?, ?, 'Pending')
");

$stmt->bind_param("sis", $orderId, $customer_id, $order_name);

// Execute query
if ($stmt->execute()) {

    // Generate QR data
    $qrData = "ORDER:" . $orderId . "|ITEMS:" . $order_name;

    echo json_encode([
        "success" => true,
        "order_id" => $orderId,
        "qr_data" => $qrData
    ]);

} else {
    echo json_encode([
        "success" => false,
        "message" => "DB Error: " . $conn->error
    ]);
}
?>
