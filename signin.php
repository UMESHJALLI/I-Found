<?php
session_start();

// DB connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "lost_found_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle registration
$regMsg = '';
if (isset($_POST['action']) && $_POST['action'] === 'register') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $gender = $_POST['gender'] ?? '';
    $address = $_POST['address'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';

    if ($password !== $confirm) {
        $regMsg = "Passwords do not match!";
    } else {
        // Check if email exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $regMsg = "Email already registered!";
        } else {
            // Insert new user
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (name,email,phone,gender,address,password) VALUES (?,?,?,?,?,?)");
            $stmt->bind_param("ssssss", $name,$email,$phone,$gender,$address,$hashed);
            $stmt->execute();
            $_SESSION['user_email'] = $email;
            header("Location: home.php");
            exit();
        }
    }
}

// Handle login
$loginMsg = '';
if (isset($_POST['action']) && $_POST['action'] === 'login') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare("SELECT password FROM users WHERE email=?");
    $stmt->bind_param("s",$email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows === 1) {
        $stmt->bind_result($hashed);
        $stmt->fetch();
        if (password_verify($password,$hashed)) {
            $_SESSION['user_email'] = $email;
            header("Location: home.php");
            exit();
        } else {
            $loginMsg = "Invalid password!";
        }
    } else {
        $loginMsg = "Email not registered!";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Sign In & Register | I Found</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body{height:100vh;display:flex;justify-content:center;align-items:center;background:linear-gradient(135deg,#89f7fe,#66a6ff);}
.container{background:#fff;border-radius:20px;width:380px;padding:40px 30px;box-shadow:0 10px 25px rgba(0,0,0,0.15);text-align:center;}
h2{color:#00796b;margin-bottom:15px;font-weight:600;}
input,select,textarea{width:100%;padding:12px;margin:8px 0;border:1px solid #ccc;border-radius:10px;font-size:1rem;resize:none;}
input:focus,select:focus,textarea:focus{border-color:#00796b;outline:none;box-shadow:0 0 4px rgba(0,121,107,0.4);}
button{width:100%;padding:12px;margin-top:15px;border:none;border-radius:10px;background-color:#00796b;color:#fff;font-size:1rem;cursor:pointer;}
button:hover{background-color:#00675b;transform:scale(1.03);}
.toggle{margin-top:15px;font-size:0.9rem;}
.toggle a{color:#00796b;font-weight:600;text-decoration:none;}
.toggle a:hover{text-decoration:underline;}
.hidden{display:none;}
.msg{color:red;font-weight:600;margin:10px 0;}
</style>
</head>
<body>

<div class="container" id="signin-container">
  <h2>Sign In</h2>
  <?php if($loginMsg) echo '<div class="msg">'.$loginMsg.'</div>'; ?>
  <form method="post">
    <input type="hidden" name="action" value="login">
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Login</button>
  </form>
  <div class="toggle">
    Don’t have an account? <a onclick="showRegister()">Register here</a>
  </div>
</div>

<div class="container hidden" id="register-container">
  <h2>Create Account</h2>
  <?php if($regMsg) echo '<div class="msg">'.$regMsg.'</div>'; ?>
  <form method="post">
    <input type="hidden" name="action" value="register">
    <input type="text" name="name" placeholder="Full Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="tel" name="phone" placeholder="Phone Number" required>
    <select name="gender" required>
      <option value="" disabled selected>Select Gender</option>
      <option value="Male">Male</option>
      <option value="Female">Female</option>
      <option value="Other">Other</option>
    </select>
    <textarea name="address" placeholder="Address" required></textarea>
    <input type="password" name="password" placeholder="Password" required>
    <input type="password" name="confirm" placeholder="Confirm Password" required>
    <button type="submit">Register</button>
  </form>
  <div class="toggle">
    Already have an account? <a onclick="showSignIn()">Sign in here</a>
  </div>
</div>

<script>
const signInBox = document.getElementById("signin-container");
const registerBox = document.getElementById("register-container");
function showRegister(){signInBox.classList.add("hidden");registerBox.classList.remove("hidden");}
function showSignIn(){registerBox.classList.add("hidden");signInBox.classList.remove("hidden");}
</script>

</body>
</html>
