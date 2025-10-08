<?php
session_start();
include("../php/db.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
  header("Location: ../auth/login.php");
  exit;
}

if(isset($_POST['add'])){
  $name = $_POST['name'];
  $email = $_POST['email'];
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
  $role = $_POST['role'];

  $sql = "INSERT INTO users (name,email,password,role) VALUES ('$name','$email','$password','$role')";
  if($conn->query($sql)){
    echo "<script>alert('User added successfully'); window.location='users.php';</script>";
  } else {
    echo "Error: " . $conn->error;
  }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Add User</title>
  <link rel="stylesheet" href="../css/admin.css"> <!-- ✅ include admin styles -->
</head>
<body>
  <header>
    <h1>Add User</h1>
    <nav>
      <a href="dashboard.php">Dashboard</a>
      <a href="products.php">Products</a>
      <a href="users.php">Users</a>
      <a href="orders.php">Orders</a>
      <a href="logout.php">Logout</a>
    </nav>
  </header>

  <div class="container">
    <h2>Add User</h2>
    <form method="post">
      <input type="text" name="name" placeholder="Full Name" required>
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>
      
      <!-- styled dropdown -->
      <select name="role" required>
        <option value="customer">Customer</option>
        <option value="admin">Admin</option>
      </select>

      <!-- styled button -->
      <button type="submit" name="add" class="btn btn-success">➕ Add User</button>
    </form>
  </div>
</body>
</html>
