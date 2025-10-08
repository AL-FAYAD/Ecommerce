<?php
session_start();
include("db.php");

// Ensure user is logged in
if(!isset($_SESSION['user_id'])){
  header("Location: ../auth/login.php");
  exit;
}

$user_id = $_SESSION['user_id'];

// Handle delete order request
if(isset($_GET['delete'])){
  $order_id = intval($_GET['delete']);

  // First delete items from order_items
  $conn->query("DELETE FROM order_items WHERE order_id='$order_id' AND order_id IN 
               (SELECT id FROM orders WHERE user_id='$user_id')");

  // Then delete from orders
  $conn->query("DELETE FROM orders WHERE id='$order_id' AND user_id='$user_id'");

  echo "<script>alert('Order deleted successfully!'); window.location='orders.php';</script>";
  exit;
}

// Fetch user orders
$sql = "SELECT * FROM orders WHERE user_id='$user_id' ORDER BY created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Orders</title>
  <link rel="stylesheet" href="../css/style.css">
  <style>
    table { width: 90%; margin: 20px auto; border-collapse: collapse; }
    table, th, td { border: 1px solid #ccc; }
    th, td { padding: 10px; text-align: center; }
    .btn {
      padding: 5px 10px;
      background: red;
      color: #fff;
      border: none;
      border-radius: 5px;
      text-decoration: none;
    }
    .btn:hover { background: darkred; }
  </style>
</head>
<body>
  <header>
    <h1>My Orders</h1>
    <nav>
      <a href="index.php">Home</a>
      <a href="../cart/cart.php">Cart</a>
      <a href="orders.php">My Orders</a>
      <a href="../auth/logout.php">Logout</a>
    </nav>
  </header>

  <main>
    <h2 style="text-align:center;">Order History for <?php echo $_SESSION['user_name']; ?></h2>
    <?php if($result->num_rows > 0): ?>
      <table>
        <tr>
          <th>Order ID</th>
          <th>Total</th>
          <th>Status</th>
          <th>Date</th>
          <th>Items</th>
          <th>Action</th>
        </tr>
        <?php while($order = $result->fetch_assoc()): ?>
          <tr>
            <td><?php echo $order['id']; ?></td>
            <td>$<?php echo $order['total']; ?></td>
            <td><?php echo ucfirst($order['status']); ?></td>
            <td><?php echo $order['created_at']; ?></td>
            <td>
              <?php
                $items = $conn->query("SELECT oi.quantity, p.name 
                                        FROM order_items oi 
                                        JOIN products p ON oi.product_id = p.id 
                                        WHERE oi.order_id='".$order['id']."'");
                while($item = $items->fetch_assoc()){
                  echo $item['quantity']."x ".$item['name']."<br>";
                }
              ?>
            </td>
            <td><a class="btn" href="orders.php?delete=<?php echo $order['id']; ?>" 
                   onclick="return confirm('Are you sure you want to delete this order?');">Delete</a></td>
          </tr>
        <?php endwhile; ?>
      </table>
    <?php else: ?>
      <p style="text-align:center;">You have no orders yet.</p>
    <?php endif; ?>
  </main>
</body>
</html>
