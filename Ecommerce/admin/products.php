<?php
session_start();
include("../php/db.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
  header("Location: ../auth/login.php");
  exit;
}

// Fetch all products (both active & inactive)
$result = $conn->query("SELECT * FROM products ORDER BY id ASC");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Manage Products</title>
  <link rel="stylesheet" href="../css/admin.css">
  <style>
    .status-btn {
      display: inline-block;
      padding: 6px 12px;
      border-radius: 5px;
      color: white;
      cursor: pointer;
      text-decoration: none;
      font-size: 13px;
      transition: 0.2s;
    }
    .active-status {
       background: #dc3545;
    }
    .inactive-status {
      background: #28a745;
    }
    .status-btn:hover {
      opacity: 0.85;
    }
    img {
      border-radius: 5px;
    }
  </style>
</head>
<body>
  <header>
    <h1>Products Management</h1>
    <nav>
      <a href="dashboard.php">Dashboard</a>
      <a href="products.php">Products</a>
      <a href="users.php">Users</a>
      <a href="orders.php">Orders</a>
      <a href="logout.php">Logout</a>
    </nav>
  </header>

  <div class="container">
    <h2>Product List</h2>
    <a href="add_product.php" class="btn btn-success">➕ Add Product</a>

    <table>
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Description</th>
        <th>Price</th>
        <th>Image</th>
        <th>Actions</th>
      </tr>

      <?php while($product = $result->fetch_assoc()): ?>
      <tr>
        <td><?php echo $product['id']; ?></td>
        <td><?php echo $product['name']; ?></td>
        <td><?php echo $product['description']; ?></td>
        <td>$<?php echo $product['price']; ?></td>
        <td><img src="../images/<?php echo $product['image']; ?>" width="80" height="60"></td>

        <td>
          <a href="edit_product.php?id=<?php echo $product['id']; ?>" class="btn">Edit</a>
          
          <!-- Active/Inactive toggle inside Actions -->
          <a href="toggle_status.php?id=<?php echo $product['id']; ?>" 
             class="status-btn <?php echo ($product['status'] == 'active') ? 'active-status' : 'inactive-status'; ?>">
            <?php echo ($product['status'] == 'active') ? 'Deactivate' : 'Activate'; ?>
          </a>

          <a href="delete_product.php?id=<?php echo $product['id']; ?>" 
             onclick="return confirm('Delete this product?')" 
             class="btn btn-danger">Delete</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </table>
  </div>
</body>
</html>
