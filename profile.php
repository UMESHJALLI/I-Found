<?php
session_start();

// Redirect if not logged in
if (!isset($_SESSION['user_email'])) {
    header("Location: signin.php");
    exit();
}

// --- Database connection ---
$servername = "localhost";
$username = "root";       // change if needed
$password = "";           // change if needed
$dbname = "lost_found_db"; // your database

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch user details
$email = $_SESSION['user_email'];
$sql = "SELECT * FROM users WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>I Found | Profile</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<style>
  * { margin:0; padding:0; box-sizing:border-box; font-family:'Poppins',sans-serif; }
  body {
    background: linear-gradient(120deg,#f9f9f9,#e2f9e1);
    display:flex; justify-content:center; align-items:center; height:100vh;
  }
  .profile-card {
    background:white; border-radius:20px; padding:40px 50px;
    box-shadow:0 10px 25px rgba(0,0,0,0.1); text-align:center; width:420px;
    animation:fadeIn 0.6s ease-in-out;
  }
  @keyframes fadeIn { from {opacity:0; transform:translateY(20px);} to {opacity:1; transform:translateY(0);} }
  h2 { color:#00796b; margin-bottom:25px; font-weight:600; }
  .detail { text-align:left; margin:10px 0; font-size:1.1rem; color:#333; }
  .label { font-weight:600; color:#00796b; }
  button { background-color:#00796b; color:white; border:none; padding:12px 30px; border-radius:8px; cursor:pointer; margin-top:25px; transition:0.3s; }
  button:hover { background-color:#00675b; transform:scale(1.05); }
  a { display:block; margin-top:15px; text-decoration:none; color:#00796b; font-weight:500; }
  a:hover { text-decoration:underline; }
</style>
</head>
<body>
<div class="profile-card">
    <h2>User Profile</h2>
    <div class="detail"><span class="label">Name:</span> <?= htmlspecialchars($user['name']) ?></div>
    <div class="detail"><span class="label">Email:</span> <?= htmlspecialchars($user['email']) ?></div>
    <div class="detail"><span class="label">Phone:</span> <?= htmlspecialchars($user['phone']) ?></div>
    <div class="detail"><span class="label">Gender:</span> <?= htmlspecialchars($user['gender']) ?></div>
    <div class="detail"><span class="label">Address:</span> <?= htmlspecialchars($user['address']) ?></div>
    <form method="post" action="signout.php">
        <button type="submit">Sign Out</button>
    </form>
    <a href="home.php">⬅ Back to Home</a>
</div>
</body>
</html>
