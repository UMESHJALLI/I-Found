<?php
include 'db_connect.php';

$data = json_decode(file_get_contents("php://input"), true);

$item_name = $data["itemName"];
$description = $data["description"];
$location = $data["location"];
$owner_name = $data["ownerName"];
$owner_phone = $data["ownerPhone"];
$image_url = $data["image"] ?? "https://cdn-icons-png.flaticon.com/512/565/565547.png";

$sql = "INSERT INTO lost_items (item_name, description, location, owner_name, owner_phone, image_url)
        VALUES ('$item_name', '$description', '$location', '$owner_name', '$owner_phone', '$image_url')";

if ($conn->query($sql)) {
    echo json_encode(["status" => "success", "message" => "Lost item added successfully"]);
} else {
    echo json_encode(["status" => "error", "message" => $conn->error]);
}
?>
