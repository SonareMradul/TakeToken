<?php
include "db.php";
header('Content-Type: application/json');

$raw = file_get_contents("php://input");
$data = json_decode($raw, true);

if (!$data || !isset($data['order_id'])) {
    echo json_encode(["success" => false, "message" => "Invalid data"]);
    exit;
}

$order_id = $conn->real_escape_string($data['order_id']);

$q = $conn->query("
    UPDATE orders SET payment_status='Completed'
    WHERE order_id = '$order_id'
");

if ($q) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false, "message" => "DB error"]);
}
?>
