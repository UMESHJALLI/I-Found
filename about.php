<?php
session_start();

// ✅ Redirect if not logged in
if (!isset($_SESSION['loggedIn']) || $_SESSION['loggedIn'] !== true) {
    echo "<script>alert('Please sign in to access this page.');</script>";
    echo "<script>window.location.href='signin.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>I Found | About Us</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }

    body {
      background: linear-gradient(120deg, #fff5e1, #e2f9e1);
      color: #1e1e1e;
      overflow-x: hidden;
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
      position: sticky;
      top: 0;
      z-index: 1000;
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
    nav ul li a:hover, nav ul li a.active { color: #00a86b; }

    section {
      padding: 80px 15%;
      text-align: center;
    }

    h1 {
      font-size: 2.8rem;
      color: #00a86b;
      margin-bottom: 20px;
    }

    p {
      font-size: 1.1rem;
      color: #555;
      line-height: 1.8;
      margin-bottom: 30px;
    }

    .team {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 40px;
    }

    .member {
      background: #fff;
      border-radius: 15px;
      box-shadow: 0 6px 15px rgba(0,0,0,0.1);
      padding: 25px;
      width: 280px;
      transition: transform 0.3s;
    }

    .member:hover { transform: translateY(-5px); }
    .member img { width: 100px; border-radius: 50%; margin-bottom: 15px; }

    .member h3 { color: #00796b; margin-bottom: 5px; }
    .member p { font-size: 0.95rem; color: #666; }

    footer {
      background: #fff;
      text-align: center;
      padding: 25px;
      box-shadow: 0 -2px 10px rgba(0,0,0,0.1);
    }

    footer a {
      color: #00a86b;
      text-decoration: none;
      margin: 0 10px;
    }

    footer a:hover { text-decoration: underline; }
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
        <li><a href="#" class="active">About Us</a></li>
        <li><a href="logout.php" style="color:red;">Logout</a></li>
      </ul>
    </nav>
  </header>

  <section>
    <h1>About Us</h1>
    <p>
      <strong>I Found</strong> is a digital platform dedicated to helping people recover their lost belongings with ease.  
      Our goal is to connect finders and owners quickly through a reliable, easy-to-use interface.  
      Whether it’s a misplaced gadget or a lost pet, we make recovery faster and more secure.
    </p>

    <div class="team">
      <div class="member">
        <img src="https://cdn-icons-png.flaticon.com/512/147/147144.png" alt="Team Member">
        <h3>Umesh.J</h3>
        <p>Founder & Lead Developer</p>
        <p>9182500455</p>
      </div>

      <div class="member">
        <img src="https://cdn-icons-png.flaticon.com/512/147/147144.png" alt="Team Member">
        <h3>Sukesh.M</h3>
        <p>UI/UX Designer</p>
        <p>8885234699</p>
      </div>

      <div class="member">
        <img src="https://cdn-icons-png.flaticon.com/512/147/147144.png" alt="Team Member">
        <h3>Abhinav.A</h3>
        <p>Backend Engineer</p>
        <p>9459589555</p>
      </div>
    </div>
  </section>

</body>
</html>
