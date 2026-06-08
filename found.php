<?php
session_start();

// ✅ Redirect to signin if not logged in
if (!isset($_SESSION['loggedIn']) || $_SESSION['loggedIn'] !== true) {
    echo "<script>alert('Please sign in to access Found Items.');</script>";
    echo "<script>window.location.href='signin.php';</script>";
    exit();
}

// ✅ Database connection
$servername = "localhost";
$username = "root";
$password = ""; // change if needed
$dbname = "ifound_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Database Connection failed: " . $conn->connect_error);
}

// ✅ Fetch all found items
$sql = "SELECT * FROM found_items ORDER BY id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Found Items | I Found</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }

    body {
      background: linear-gradient(120deg, #f5faff, #e8fff2);
      color: #1e1e1e;
    }

    header {
      width: 100%;
      padding: 20px 60px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      background: rgba(255, 255, 255, 0.8);
      backdrop-filter: blur(8px);
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .logo { display: flex; align-items: center; gap: 10px; }
    .logo img { height: 40px; }

    nav ul { display: flex; list-style: none; gap: 25px; }
    nav ul li a {
      text-decoration: none;
      color: #333;
      font-weight: 500;
      transition: 0.3s;
    }
    nav ul li a:hover, .active { color: #00a86b; }

    .btn-signin {
      background: #555;
      color: white;
      border: none;
      padding: 10px 20px;
      border-radius: 25px;
      cursor: pointer;
      transition: 0.3s;
    }
    .btn-signin:hover { background: #222; }

    .container {
      max-width: 1100px;
      margin: 50px auto;
      padding: 20px;
      text-align: center;
    }

    h1 {
      font-size: 2.5rem;
      color: #00a86b;
      margin-bottom: 20px;
    }

    .items-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 30px;
      justify-items: center;
    }
    @media (max-width: 768px) {
      .items-grid { grid-template-columns: 1fr; }
    }

    .item {
      background: #fff;
      padding: 20px;
      border-radius: 15px;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
      transition: 0.3s;
      width: 90%;
      max-width: 450px;
    }
    .item:hover { transform: translateY(-10px); }

    .item img {
      width: 100%;
      height: 220px;
      object-fit: cover;
      border-radius: 10px;
    }

    .item h3 { margin: 10px 0; color: #333; }
    .item p { color: #555; font-size: 0.9rem; text-align: left; margin: 3px 0; }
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
        <li><a href="found.php" class="active">Found</a></li>
        <li><a href="report_found.php">Report Found</a></li>
      </ul>
    </nav>
    <form action="logout.php" method="POST" style="margin:0;">
      <button type="submit" class="btn-signin">Sign Out</button>
    </form>
  </header>

  <div class="container">
    <h1>Recently Found Items</h1>
    <div class="items-grid">
      <?php
      if ($result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
              $image = !empty($row['image']) ? $row['image'] : 'https://cdn-icons-png.flaticon.com/512/565/565547.png';
              echo "
              <div class='item'>
                <img src='{$image}' alt='{$row['item_name']}'>
                <h3>{$row['item_name']}</h3>
                <p><strong>Description:</strong> {$row['description']}</p>
                <p><strong>Location:</strong> {$row['location']}</p>
                <p><strong>Date:</strong> {$row['date_found']}</p>
                <p><strong>Reported By:</strong> {$row['founder_name']}</p>
                <p><strong>Contact:</strong> {$row['contact']}</p>
              </div>";
          }
      } else {
          echo "<p>No found items reported yet.</p>";
      }
      ?>
    </div>
  </div>
</body>
</html>

<?php $conn->close(); ?>
