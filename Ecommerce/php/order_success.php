<?php
session_start();
if(!isset($_SESSION['user_id'])){
  header("Location: ../auth/login.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Order Success</title>
  <link rel="stylesheet" href="../css/style.css">
  <style>
    .success-box {
      text-align: center;
      padding: 50px;
    }
    .success-box h2 {
      color: green;
    }
    .success-box a {
      display: inline-block;
      margin: 15px;
      padding: 10px 20px;
      background: #333;
      color: #fff;
      text-decoration: none;
      border-radius: 5px;
    }
    .success-box a:hover {
      background: #555;
    }
  </style>
</head>
<body>
  <header>
    <h1>My Shop</h1>
    <nav>
      <a href="../php/index.php">Home</a>
      <a href="../cart/cart.php">Cart</a>
      <a href="../auth/logout.php">Logout</a>
    </nav>
  </header>

  <div class="success-box">
    <h2>🎉 Your order has been placed successfully!</h2>
    <p>Thank you for shopping with us, <?php echo $_SESSION['user_name']; ?>.</p>
    <a href="../php/index.php">Continue Shopping</a>
    <a href="../php/orders.php">View My Orders</a>
  </div>
</body>
</html>
