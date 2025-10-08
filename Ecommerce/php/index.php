<?php 
session_start();
include("db.php"); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Shop</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>
  <header>
    <h1>My Shop</h1>
    <nav>
      <a href="../php/index.php">Home</a>
      <a href="../cart/cart.php">Cart</a>
      <?php 
        if(isset($_SESSION['user_id'])) {
          echo "<span>Welcome, ".$_SESSION['user_name']."</span> | <a href='../auth/logout.php'>Logout</a>";
        } else {
          echo "<a href='../auth/login.php'>Login</a> <a href='../auth/register.php'>Register</a>";
        }
      ?>
    </nav>
  </header>

  <main id="product-list">
    <?php
      $result = $conn->query("SELECT * FROM products WHERE status='active'");
      while($row = $result->fetch_assoc()) {
        echo "
        <div class='product'>
          <img src='../images/{$row['image']}' width='150'>
          <h3>{$row['name']}</h3>
          <p>\${$row['price']}</p>
          <button onclick='addToCart({$row['id']})'>Add to Cart</button>
        </div>";
      }
    ?>
  </main>

  <script src="../js/app.js"></script>
</body>
</html>
