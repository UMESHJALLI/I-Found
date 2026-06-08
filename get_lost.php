<?php
include 'db_connect.php';

$result = $conn->query("SELECT * FROM lost_items ORDER BY date_reported DESC");
$items = [];

while ($row = $result->fetch_assoc()) {
    $items[] = $row;
}

echo json_encode($items);
?>
