<?php
include "db.php";
header("Content-Type: application/json");

if (!isset($_GET['order_id'])) {
    echo json_encode(["success" => false, "message" => "Order ID missing"]);
    exit;
}

$orderId = $conn->real_escape_string($_GET['order_id']);

// JOIN query: fetch order + customer details
$sql = "
    SELECT 
        o.order_id,
        o.order_name,
        o.payment_status,
        o.timestamp,
        c.cus_name,
        c.phone
    FROM orders o
    JOIN customers c ON o.customer_id = c.cus_id
    WHERE o.order_id = '$orderId'
";

$res = $conn->query($sql);

if (!$res || $res->num_rows === 0) {
    echo json_encode(["success" => false, "message" => "Order not found"]);
    exit;
}

$order = $res->fetch_assoc();

// SUCCESS RESPONSE
echo json_encode([
    "success" => true,
    "order" => [
        "order_id" => $order["order_id"],
        "order_name" => $order["order_name"],
        "payment_status" => $order["payment_status"],
        "timestamp" => $order["timestamp"],
        "customer_name" => $order["cus_name"],
        "customer_phone" => $order["phone"]
    ]
]);
?>

