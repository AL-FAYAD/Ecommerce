<?php
session_start();
include("../php/db.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
  header("Location: ../auth/login.php");
  exit;
}

$id = $_GET['id'];
$order = $conn->query("SELECT * FROM orders WHERE id='$id'")->fetch_assoc();
$items = $conn->query("SELECT order_items.*, products.name FROM order_items 
                       JOIN products ON order_items.product_id = products.id 
                       WHERE order_items.order_id='$id'");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Order Details</title>
  <link rel="stylesheet" href="../css/admin.css">
</head>
<body>
  <header>
    <h1>Order #<?php echo $order['id']; ?></h1>
    <nav>
      <a href="orders.php">Back to Orders</a>
    </nav>
  </header>

  <div class="container">
    <h2>Customer Order Details</h2>
    <p><b>Total:</b> $<?php echo $order['total']; ?></p>
    <p><b>Status:</b> <?php echo ucfirst($order['status']); ?></p>
    <p><b>Created At:</b> <?php echo $order['created_at']; ?></p>

    <h3>Order Items</h3>
    <table>
      <tr>
        <th>Product</th>
        <th>Quantity</th>
        <th>Price</th>
        <th>Subtotal</th>
      </tr>
      <?php while($item = $items->fetch_assoc()): ?>
      <tr>
        <td><?php echo $item['name']; ?></td>
        <td><?php echo $item['quantity']; ?></td>
        <td>$<?php echo $item['price']; ?></td>
        <td>$<?php echo $item['price'] * $item['quantity']; ?></td>
      </tr>
      <?php endwhile; ?>
    </table>
  </div>
</body>
</html>
