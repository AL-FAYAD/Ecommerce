<?php
session_start();
include("../php/db.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
  header("Location: ../auth/login.php");
  exit;
}

$id = $_GET['id'];
$order = $conn->query("SELECT * FROM orders WHERE id='$id'")->fetch_assoc();

if(isset($_POST['update'])){
  $status = $_POST['status'];
  $sql = "UPDATE orders SET status='$status' WHERE id='$id'";
  if($conn->query($sql)){
    echo "<script>alert('Order updated successfully'); window.location='orders.php';</script>";
  } else {
    echo "Error: " . $conn->error;
  }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Edit Order</title>
  <link rel="stylesheet" href="../css/admin.css">
</head>
<body>
  <header>
    <h1>Edit Order #<?php echo $order['id']; ?></h1>
  </header>

  <div class="container">
    <form method="post">
      <label>Status:</label>
      <select name="status">
        <option value="pending" <?php if($order['status']=="pending") echo "selected"; ?>>Pending</option>
        <option value="shipped" <?php if($order['status']=="shipped") echo "selected"; ?>>Shipped</option>
        <option value="delivered" <?php if($order['status']=="delivered") echo "selected"; ?>>Delivered</option>
        <option value="cancelled" <?php if($order['status']=="cancelled") echo "selected"; ?>>Cancelled</option>
      </select>
      <button type="submit" name="update" class="btn">Update Order</button>
    </form>
  </div>
</body>
</html>
