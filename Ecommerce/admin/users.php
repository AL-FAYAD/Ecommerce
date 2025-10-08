<?php 
session_start();
include("../php/db.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
  header("Location: ../auth/login.php");
  exit;
}

$result = $conn->query("SELECT * FROM users");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Manage Users</title>
  <link rel="stylesheet" href="../css/admin.css"> <!-- ✅ use admin styles -->
</head>
<body>
  <header>
    <h1>Users Management</h1>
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
  <h2>User Accounts</h2>
  <a href="add_user.php" class="btn btn-success">➕ Add New User</a>
  <table>
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Email</th>
      <th>Role</th>
      <th>Actions</th>
    </tr>
    <?php while($user = $result->fetch_assoc()): ?>
    <tr>
      <td><?php echo $user['id']; ?></td>
      <td><?php echo $user['name']; ?></td>
      <td><?php echo $user['email']; ?></td>
      <td><?php echo ucfirst($user['role']); ?></td>
      <td>
        <a href="edit_user.php?id=<?php echo $user['id']; ?>" class="btn">Edit</a>
        <a href="delete_user.php?id=<?php echo $user['id']; ?>" 
           onclick="return confirm('Delete this user?')" 
           class="btn btn-danger">Delete</a>
      </td>
    </tr>
    <?php endwhile; ?>
  </table>
</div>

</body>
</html>
