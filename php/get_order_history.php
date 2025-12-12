<?php
include "db.php";
header('Content-Type: application/json');

// today date (YYYY-MM-DD)
$today = date('Y-m-d');

$stmt = $conn->prepare("
    SELECT order_id, order_name, payment_status, timestamp
    FROM orders
    WHERE DATE(timestamp) = ?
    ORDER BY timestamp DESC
");
$stmt->bind_param("s", $today);
$stmt->execute();
$res = $stmt->get_result();

$orders = [];
$total_today = 0;
$done_today = 0;

while ($row = $res->fetch_assoc()) {
    $orders[] = $row;
    $total_today++;
    if ($row['payment_status'] === 'Done') {
        $done_today++;
    }
}

echo json_encode([
    "success" => true,
    "orders" => $orders,
    "total_today" => $total_today,
    "done_today" => $done_today
]);
?>
