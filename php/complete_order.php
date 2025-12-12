<?php
include "db.php";
header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);

if (!$data || !isset($data['order_id'])) {
    echo json_encode(["success" => false, "message" => "Invalid data"]);
    exit;
}

$order_id = $conn->real_escape_string($data['order_id']);

$q = $conn->prepare("UPDATE orders SET payment_status='Done' WHERE order_id=?");
$q->bind_param("s", $order_id);

if ($q->execute()) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false, "message" => $conn->error]);
}
?>
