<?php
session_start();
include("../php/db.php");

// Restrict access to admins only
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
  header("Location: ../auth/login.php");
  exit;
}

// Get stats
$total_users = $conn->query("SELECT COUNT(*) AS count FROM users")->fetch_assoc()['count'];
$total_products = $conn->query("SELECT COUNT(*) AS count FROM products")->fetch_assoc()['count'];
$total_orders = $conn->query("SELECT COUNT(*) AS count FROM orders")->fetch_assoc()['count'];
$pending_orders = $conn->query("SELECT COUNT(*) AS count FROM orders WHERE status='pending'")->fetch_assoc()['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="../css/style.css">
  
  <style>
    .stats { display: flex; justify-content: space-around; margin: 30px 0; }
    .stat-box {
      background: #f4f4f4;
      padding: 20px;
      border-radius: 10px;
      width: 200px;
      text-align: center;
    }
    nav a {
      margin: 0 10px;
      padding: 8px 12px;
      background: #333;
      color: white;
      text-decoration: none;
      border-radius: 5px;
    }
    nav a:hover { background: #555; }
  </style>
</head>
<body>
  <header>
    <h1>Admin Dashboard</h1>
   <nav>
  <a href="dashboard.php">Dashboard</a>
  <a href="products.php">Products</a>
  <a href="users.php">Users</a>
  <a href="orders.php">Orders</a>
  <a href="edit_user.php?id=<?php echo $_SESSION['user_id']; ?>">Edit My Profile</a>
  <a href="logout.php">Logout</a>
</nav>

  </header>

  <main>
    <h2>Welcome, Admin <?php echo $_SESSION['user_name']; ?></h2>
    <div class="stats">
      <div class="stat-box">
        <h3><?php echo $total_users; ?></h3>
        <p>Users</p>
      </div>
      <div class="stat-box">
        <h3><?php echo $total_products; ?></h3>
        <p>Products</p>
      </div>
      <div class="stat-box">
        <h3><?php echo $total_orders; ?></h3>
        <p>Total Orders</p>
      </div>
      <div class="stat-box">
        <h3><?php echo $pending_orders; ?></h3>
        <p>Pending Orders</p>
      </div>
    </div>
  </main>
</body>
</html>
