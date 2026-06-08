<?php
// ---------------------------------------------
// lost.php – Displays all lost items
// ---------------------------------------------

// Connect to database
include 'db_connect.php';

// Fetch all lost items
$sql = "SELECT * FROM lost_items ORDER BY id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Lost Items | I Found</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
  <style>
    * {margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif;}
    body {background: linear-gradient(120deg, #fffaf2, #ecfaff); color: #1e1e1e;}

    header {width: 100%; padding: 20px 60px; display: flex; align-items: center; justify-content: space-between;
      background: rgba(255,255,255,0.8); backdrop-filter: blur(8px); box-shadow: 0 2px 10px rgba(0,0,0,0.1);}
    .logo {display: flex; align-items: center; gap: 10px;}
    .logo img {height: 40px;}
    nav ul {display: flex; list-style: none; gap: 25px;}
    nav ul li a {text-decoration: none; color: #333; font-weight: 500; transition: 0.3s;}
    nav ul li a:hover, .active {color: #00a86b;}
    .btn-signin {background: #555; color: white; border: none; padding: 10px 20px; border-radius: 25px; cursor: pointer; transition: 0.3s;}
    .btn-signin:hover {background: #222;}

    .container {max-width: 1100px; margin: 50px auto; padding: 20px; text-align: center;}
    h1 {font-size: 2.5rem; color: #00a86b; margin-bottom: 20px;}
    .items-grid {display: grid; grid-template-columns: repeat(2, 1fr); gap: 30px; justify-items: center;}
    @media (max-width: 768px) {.items-grid {grid-template-columns: 1fr;}}
    .item {background: #fff; padding: 20px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); transition: 0.3s;
      width: 90%; max-width: 450px;}
    .item:hover {transform: translateY(-10px);}
    .item img {width: 100%; height: 220px; object-fit: cover; border-radius: 10px;}
    .item h3 {margin: 10px 0; color: #333;}
    .item p {color: #555; font-size: 0.9rem; text-align: left; margin: 3px 0;}
  </style>
</head>

<body>
<header>
  <div class="logo">
    <img src="https://cdn-icons-png.flaticon.com/512/833/833472.png" alt="logo">
    <h2>I Found</h2>
  </div>
  <nav>
    <ul>
      <li><a href="home.php">Home</a></li>
      <li><a href="lost.php" class="active">Lost</a></li>
      <li><a href="report_lost.php">Report Lost</a></li>
    </ul>
  </nav>
  <form method="post" action="logout.php">
    <button type="submit" class="btn-signin">Sign Out</button>
  </form>
</header>

<div class="container">
  <h1>Recently Lost Items</h1>
  <div class="items-grid">
    <?php
    if ($result && $result->num_rows > 0) {
      while ($item = $result->fetch_assoc()) {
        $image = !empty($item['image_url']) ? $item['image_url'] : 'https://cdn-icons-png.flaticon.com/512/565/565547.png';
        echo "
        <div class='item'>
          <img src='{$image}' alt='{$item['item_name']}'>
          <h3>{$item['item_name']}</h3>
          <p><strong>Description:</strong> {$item['description']}</p>
          <p><strong>Location:</strong> {$item['location']}</p>
          <p><strong>Reported By:</strong> {$item['owner_name']}</p>
          <p><strong>Contact:</strong> " . (!empty($item['owner_phone']) ? $item['owner_phone'] : 'Not provided') . "</p>
          <p><small><em>ID: {$item['id']}</em></small></p>
        </div>";
      }
    } else {
      echo "<p>No lost items reported yet.</p>";
    }
    ?>
  </div>
</div>

</body>
</html>
