<?php
session_start();
include "db.php";

header('Content-Type: application/json');

if (!isset($_SESSION['customer_id'])) {
    echo json_encode(["success" => false, "message" => "Not logged in"]);
    exit;
}

$cid = $_SESSION['customer_id'];

$q = $conn->prepare("
    SELECT order_id, order_name, payment_status, timestamp 
    FROM orders 
    WHERE customer_id = ? AND payment_status = 'Pending'
    ORDER BY timestamp DESC
");
$q->bind_param("i", $cid);
$q->execute();
$res = $q->get_result();

$orders = [];
while ($row = $res->fetch_assoc()) {
    $orders[] = $row;
}

echo json_encode([
    "success" => true,
    "orders" => $orders
]);
$sql = "
SELECT o.order_id, o.order_name, o.timestamp, o.payment_status,
       c.cus_name
FROM orders o
JOIN customers c ON o.customer_id = c.cus_id
WHERE o.customer_id = $customer_id
ORDER BY o.timestamp DESC
";

?>
