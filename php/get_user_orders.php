<?php
session_start();
include "db.php";
header("Content-Type: application/json");

if (!isset($_SESSION['customer_id'])) {
    echo json_encode(["success"=>false, "message"=>"Not logged in"]);
    exit;
}

$cid = $_SESSION['customer_id'];

$q = $conn->prepare("
    SELECT order_id, order_name, payment_status, timestamp
    FROM orders
    WHERE customer_id = ?
    ORDER BY timestamp DESC
");
$q->bind_param("i", $cid);
$q->execute();
$res = $q->get_result();

$orders = [];
while ($row = $res->fetch_assoc()) {
    $orders[] = $row;
}

echo json_encode(["success"=>true, "orders"=>$orders]);
?>
