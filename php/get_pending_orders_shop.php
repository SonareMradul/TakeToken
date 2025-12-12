<?php
include "db.php";
header('Content-Type: application/json');

$q = $conn->query("
    SELECT order_id, order_name, timestamp
    FROM orders
    WHERE payment_status = 'Pending'
    ORDER BY timestamp ASC
");

$orders = [];
while ($row = $q->fetch_assoc()) {
    $orders[] = $row;
}

echo json_encode([
    "success" => true,
    "orders" => $orders
]);
$sql = "
SELECT o.order_id, o.order_name, o.timestamp, c.cus_name, c.phone
FROM orders o
JOIN customers c ON o.customer_id = c.cus_id
WHERE o.payment_status = 'Pending'
ORDER BY o.timestamp DESC
";

?>

