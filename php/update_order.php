<?php
include "db.php";

header('Content-Type: application/json');

if (!isset($_POST['id'])) {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "Missing id"]);
    exit;
}

$id = (int)$_POST['id'];

$query = "UPDATE orders SET status='Completed' WHERE id=$id";
$ok = $conn->query($query);

echo json_encode(["success" => $ok]);
