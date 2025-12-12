<?php
include "db.php";

$name = $_POST['name'];
$item = $_POST['item'];
$qty  = $_POST['qty'];

$sql = "INSERT INTO orders (customer_name, item, quantity)
        VALUES ('$name', '$item', '$qty')";

if ($conn->query($sql)) {
    echo "Order Placed Successfully!";
} else {
    echo "Error: " . $conn->error;
}
?>
