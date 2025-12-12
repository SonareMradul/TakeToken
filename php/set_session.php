<?php
session_start();

$data = json_decode(file_get_contents("php://input"), true);

$customer_id = $data['customer_id'] ?? null;

if (!$customer_id) {
    echo json_encode(["success" => false, "message" => "No customer_id provided"]);
    exit;
}

$_SESSION['logged_in'] = true;
$_SESSION['customer_id'] = $customer_id;

echo json_encode(["success" => true, "message" => "Session created"]);
?>

