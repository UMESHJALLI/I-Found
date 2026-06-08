<?php
session_start();
if (!isset($_SESSION['user_email'])) {
    header("Location: signin.php");
    exit();
}

// DB connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "lost_found_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
$successMsg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $finderName = $_POST['finderName'] ?? '';
    $finderPhone = $_POST['finderPhone'] ?? '';
    $itemName = $_POST['itemName'] ?? '';
    $description = $_POST['description'] ?? '';
    $location = $_POST['location'] ?? '';
    $matchId = strtoupper(trim($_POST['matchId'] ?? ''));

    // Handle image upload
    $imagePath = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $imageName = 'found_' . time() . '.' . $ext;
        $targetDir = 'uploads/';
        if (!is_dir($targetDir)) mkdir($targetDir, 0755, true);
        $imagePath = $targetDir . $imageName;
        move_uploaded_file($_FILES['image']['tmp_name'], $imagePath);
    }

    // Generate found ID (FND-0001)
    $result = $conn->query("SELECT COUNT(*) as cnt FROM found_items");
    $row = $result->fetch_assoc();
    $fcounter = intval($row['cnt']) + 1;
    $foundId = 'FND-' . str_pad($fcounter, 4, '0', STR_PAD_LEFT);

    $stmt = $conn->prepare("INSERT INTO found_items 
        (id, finder_name, finder_phone, item_name, description, location, match_id, image, created_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())");
    $stmt->bind_param("ssssssss", $foundId, $finderName, $finderPhone, $itemName, $description, $location, $matchId, $imagePath);
    $stmt->execute();
    $stmt->close();

    $successMsg = "✅ Report saved (Found ID: $foundId)";
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Report Found Item | I Found</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<style>
body{font-family:'Poppins',sans-serif;background:linear-gradient(135deg,#f0fff4,#f7fff9);margin:0;padding:30px}
.card{max-width:560px;margin:30px auto;background:#fff;padding:28px;border-radius:14px;box-shadow:0 10px 30px rgba(0,0,0,.08)}
h2{text-align:center;color:#0b8043;margin:0 0 18px}
label{display:block;margin:10px 0 6px;font-weight:600}
input,textarea,select{width:100%;padding:10px;border:1px solid #ddd;border-radius:10px;background:#fbfbfb}
input[type=file]{padding:6px}
button{width:100%;padding:12px;border:0;border-radius:10px;background:linear-gradient(90deg,#0b8043,#28c27a);color:#fff;font-size:16px;cursor:pointer}
.note{margin-top:12px;text-align:center;color:#2d7a55;font-weight:600}
</style>
</head>
<body>
<div class="card">
  <h2>Report Found Item</h2>

  <?php if($successMsg): ?>
    <p class="note"><?= htmlspecialchars($successMsg) ?></p>
  <?php endif; ?>

  <form method="post" enctype="multipart/form-data">
    <label>Your Name</label>
    <input name="finderName" type="text" required />

    <label>Contact Phone</label>
    <input name="finderPhone" type="tel" required />

    <label>Item Name</label>
    <input name="itemName" type="text" required />

    <label>Description</label>
    <textarea name="description" rows="3" required></textarea>

    <label>Location Found</label>
    <input name="location" type="text" required />

    <label>Enter Lost Item ID (optional)</label>
    <input name="matchId" type="text" placeholder="e.g. LST-0001" />

    <label>Image (optional)</label>
    <input name="image" type="file" accept="image/*" />

    <button type="submit">Submit Found Report</button>
  </form>
</div>
</body>
</html>
