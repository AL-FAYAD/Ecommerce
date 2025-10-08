<?php
session_start();
include("../php/db.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
  header("Location: ../auth/login.php");
  exit;
}

$result = $conn->query("SELECT orders.*, users.name AS customer FROM orders JOIN users ON orders.user_id = users.id ORDER BY orders.created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Manage Orders</title>
  <link rel="stylesheet" href="../css/admin.css">
</head>
<body>
  <header>
    <h1>Orders Management</h1>
    <nav>
      <a href="dashboard.php">Dashboard</a>
      <a href="products.php">Products</a>
      <a href="users.php">Users</a>
      <a href="orders.php">Orders</a>
      <a href="logout.php">Logout</a>
    </nav>
  </header>

  <div class="container">
    <h2>All Orders</h2>
    <table>
      <tr>
        <th>ID</th>
        <th>Customer</th>
        <th>Total</th>
        <th>Status</th>
        <th>Created</th>
        <th>Actions</th>
      </tr>
      <?php while($order = $result->fetch_assoc()): ?>
      <tr>
        <td><?php echo $order['id']; ?></td>
        <td><?php echo $order['customer']; ?></td>
        <td>$<?php echo $order['total']; ?></td>
        <td><?php echo ucfirst($order['status']); ?></td>
        <td><?php echo $order['created_at']; ?></td>
        <td>
          <a href="view_order.php?id=<?php echo $order['id']; ?>" class="btn">View</a>
          <a href="edit_order.php?id=<?php echo $order['id']; ?>" class="btn">Update</a>
          <a href="delete_order.php?id=<?php echo $order['id']; ?>" class="btn btn-danger" onclick="return confirm('Delete this order?')">Delete</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </table>
  </div>
</body>
</html>
