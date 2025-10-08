<?php 
session_start();
include("../php/db.php");

$error = ""; // variable to hold error message

if(isset($_POST['login'])){
  $email = $_POST['email'];
  $password = $_POST['password'];

  $sql = "SELECT * FROM users WHERE email='$email'";
  $result = $conn->query($sql);

  if($result && $result->num_rows > 0){
    $row = $result->fetch_assoc();
    if(password_verify($password, $row['password'])){
      // Save session values
      $_SESSION['user_id'] = $row['id'];
      $_SESSION['user_name'] = $row['name'];
      $_SESSION['role'] = $row['role']; // ✅ store role

      // Redirect based on role
      if($row['role'] === 'admin'){
        echo "<script>alert('Welcome Admin!'); window.location='../admin/dashboard.php';</script>";
      } else {
        echo "<script>alert('Login successful!'); window.location='../php/index.php';</script>";
      }
      exit;
    } else {
      $error = "Invalid password.";
    }
  } else {
    $error = "No account found with this email.";
  }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Login</title>
  <link rel="stylesheet" href="../css/style.css">
  <style>
    body {
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      background: #f4f4f4;
      font-family: Arial, sans-serif;
    }
    .login-box {
      background: white;
      padding: 30px;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.2);
      text-align: center;
      width: 300px;
    }
    .login-box h2 {
      margin-bottom: 20px;
    }
    .login-box input {
      width: 90%;
      padding: 10px;
      margin: 8px 0;
      border: 1px solid #ccc;
      border-radius: 5px;
    }
    .login-box button {
      width: 95%;
      padding: 10px;
      margin-top: 10px;
      background: #333;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }
    .login-box button:hover {
      background: #555;
    }
    .error-message {
      color: red;
      margin-top: 10px;
      font-size: 14px;
    }
    .btn-register {
      display: inline-block;
      width: 95%;
      padding: 10px;
      margin-top: 12px;
      background: #007bff;
      color: white;
      text-decoration: none;
      border-radius: 5px;
      transition: background 0.2s;
    }
    .btn-register:hover {
      background: #0056b3;
    }
  </style>
</head>
<body>
  <div class="login-box">
    <h2>Login</h2>
    <form method="post">
      <input type="email" name="email" placeholder="Email" required><br>
      <input type="password" name="password" placeholder="Password" required><br>
      <button type="submit" name="login">Login</button>
    </form>

    <!-- show error here -->
    <?php if(!empty($error)): ?>
      <p class="error-message"><?php echo $error; ?></p>
    <?php endif; ?>

    <!-- Styled register button -->
    <a href="register.php" class="btn-register">Register Here</a>
  </div>
</body>
</html>
