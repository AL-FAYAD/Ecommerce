<?php
include("../php/db.php");

$error = ""; // variable to hold error messages

if(isset($_POST['register'])){
  $name = $_POST['name'];
  $email = $_POST['email'];
  $password = $_POST['password'];
  $confirm_password = $_POST['confirm_password'];

  // ✅ check if passwords match
  if($password !== $confirm_password){
    $error = "Passwords do not match. Please try again.";
  } else {
    // ✅ check if email already exists
    $check = $conn->query("SELECT * FROM users WHERE email='$email'");
    if($check && $check->num_rows > 0){
      $error = "An account with this email already exists.";
    } else {
      // hash password
      $pass = password_hash($password, PASSWORD_DEFAULT);

      $sql = "INSERT INTO users (name,email,password,role) VALUES ('$name','$email','$pass','customer')";
      if($conn->query($sql)){
        echo "<script>alert('Registration successful! You can login now.'); window.location='login.php';</script>";
        exit;
      } else {
        $error = "Database error: " . $conn->error;
      }
    }
  }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Register</title>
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
    .register-box {
      background: white;
      padding: 30px;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.2);
      text-align: center;
      width: 320px;
    }
    .register-box h2 {
      margin-bottom: 20px;
    }
    .register-box input {
      width: 90%;
      padding: 10px;
      margin: 8px 0;
      border: 1px solid #ccc;
      border-radius: 5px;
    }
    .register-box button {
      width: 95%;
      padding: 10px;
      margin-top: 10px;
      background: #28a745;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }
    .register-box button:hover {
      background: #218838;
    }
    .btn-login {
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
    .btn-login:hover {
      background: #0056b3;
    }
    .error-message {
      color: red;
      margin-top: 10px;
      font-size: 14px;
    }
  </style>
</head>
<body>
  <div class="register-box">
    <h2>Create Account</h2>
    <form method="post">
      <input type="text" name="name" placeholder="Full Name" required><br>
      <input type="email" name="email" placeholder="Email" required><br>
      <input type="password" name="password" placeholder="Password" required><br>
      <input type="password" name="confirm_password" placeholder="Confirm Password" required><br>
      <button type="submit" name="register">Register</button>
    </form>

    <!-- show error here -->
    <?php if(!empty($error)): ?>
      <p class="error-message"><?php echo $error; ?></p>
    <?php endif; ?>

    <!-- Styled login button -->
    <a href="login.php" class="btn-login">Already have an account? Login</a>
  </div>
</body>
</html>
