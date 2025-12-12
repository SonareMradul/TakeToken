<?php
include "db.php";

$data = json_decode(file_get_contents("php://input"), true);

$name = $data['name'] ?? '';
$phone = $data['phone'] ?? '';

if (!$name || !$phone) {
    echo json_encode(["success" => false, "message" => "Invalid data"]);
    exit;
}

// Find customer
$result = $conn->query("SELECT * FROM customers WHERE phone_number='$phone'");

if ($result->num_rows > 0) {
    // Existing customer → update name
    $row = $result->fetch_assoc();
    $cus_id = $row['cus_id'];
    $conn->query("UPDATE customers SET cus_name='$name' WHERE cus_id=$cus_id");
} else {
    // New customer → insert
    $conn->query("INSERT INTO customers (cus_name, phone_number) VALUES ('$name', '$phone')");
    $cus_id = $conn->insert_id;
}

// Return customer_id
echo json_encode(["success" => true, "customer_id" => $cus_id]);
?>

