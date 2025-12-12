<?php
include "db.php";

$id = $_GET['id'];

$sql = "DELETE FROM orders WHERE id=$id";

if ($conn->query($sql)) {
    echo "Order Deleted!";
} else {
    echo "Error: " . $conn->error;
}
?>
