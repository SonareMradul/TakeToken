<?php
include "db.php";

header('Content-Type: application/json');

$result = $conn->query("SELECT id, order_id, items, total_amount, status, created_at FROM orders ORDER BY created_at DESC");

$rows = [];
while ($row = $result->fetch_assoc()) {
    $rows[] = $row;
}

echo json_encode($rows);

