<?php
include "db.php";
header("Content-Type: application/json");

$q = $conn->query("SELECT dish_name, category, price, availability FROM dishes");

$menu = [];

while ($row = $q->fetch_assoc()) {
    $cat = $row['category'];

    if (!isset($menu[$cat])) {
        $menu[$cat] = [];
    }

    $menu[$cat][] = [
        "name" => $row["dish_name"],
        "price" => (int)$row["price"],
        "availability" => $row["availability"]
    ];
}

echo json_encode([
    "success" => true,
    "menu" => $menu
]);
?>
