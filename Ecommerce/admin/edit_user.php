<?php
session_start();
include("../php/db.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
  header("Location: ../auth/login.php");
  exit;
}

$id = $_GET['id'];
$user = $conn->query("SELECT * FROM users WHERE id='$id'")->fetch_assoc();

if(isset($_POST['update'])){
  $name = $_POST['name'];
  $email = $_POST['email'];
  $role = $_POST['role'];
  
  if(!empty($_POST['password'])){
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $sql = "UPDATE users SET name='$name', email='$email', role='$role', password='$password' WHERE id='$id'";
  } else {
    $sql = "UPDATE users SET name='$name', email='$email', role='$role' WHERE id='$id'";
  }

  if($conn->query($sql)){
    echo "<script>alert('User updated successfully'); window.location='users.php';</script>";
  } else {
    echo "Error: " . $conn->error;
  }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Edit User</title>
  <link rel="stylesheet" href="../css/admin.css"> <!-- ✅ apply admin styles -->
</head>
<body>
  <header>
    <h1>Edit User</h1>
    <nav>
      <a href="dashboard.php">Dashboard</a>
      <a href="products.php">Products</a>
      <a href="users.php">Users</a>
      <a href="orders.php">Orders</a>
      <a href="edit_user.php?id=<?php echo $_SESSION['user_id']; ?>">Edit My Profile</a>
      <a href="logout.php">Logout</a>
    </nav>
  </header>

  <div class="container">
  <h2>Edit User Details</h2>
  <form method="post">
    <input type="text" name="name" value="<?php echo $user['name']; ?>" required>
    <input type="email" name="email" value="<?php echo $user['email']; ?>" required>
    <input type="password" name="password" placeholder="Leave blank to keep old password">
    <select name="role" required>
      <option value="customer" <?php if($user['role']=='customer') echo "selected"; ?>>Customer</option>
      <option value="admin" <?php if($user['role']=='admin') echo "selected"; ?>>Admin</option>
    </select>
    <button type="submit" name="update" class="btn">Update User</button>
  </form>
</div>

</body>
</html>
