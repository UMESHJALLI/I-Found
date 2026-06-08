<?php
$host = "localhost";
$user = "root";      // Change if needed
$pass = "";          // Add your password if any
$dbname = "ifound_db";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Connection failed: " . $conn->connect_error]));
}
?>
