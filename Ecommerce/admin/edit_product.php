<?php
session_start();
include("../php/db.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
  header("Location: ../auth/login.php");
  exit;
}

$id = $_GET['id'];
$product = $conn->query("SELECT * FROM products WHERE id='$id'")->fetch_assoc();

if(isset($_POST['update'])){
  $name = $_POST['name'];
  $description = $_POST['description'];
  $price = $_POST['price'];

  if(!empty($_FILES['image']['name'])){
    $image = $_FILES['image']['name'];
    $target = "../images/" . basename($image);
    move_uploaded_file($_FILES['image']['tmp_name'], $target);
    $sql = "UPDATE products SET name='$name', description='$description', price='$price', image='$image' WHERE id='$id'";
  } else {
    $sql = "UPDATE products SET name='$name', description='$description', price='$price' WHERE id='$id'";
  }

  if($conn->query($sql)){
    echo "<script>alert('Product updated successfully'); window.location='products.php';</script>";
  } else {
    echo "Error: " . $conn->error;
  }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Edit Product</title>
  <link rel="stylesheet" href="../css/admin.css">
</head>
<body>
  <header>
    <h1>Edit Product</h1>
    <nav>
      <a href="dashboard.php">Dashboard</a>
      <a href="products.php">Products</a>
      <a href="users.php">Users</a>
      <a href="orders.php">Orders</a>
      <a href="logout.php">Logout</a>
    </nav>
  </header>

  <div class="container">
    <h2>Edit Product</h2>
    <form method="post" enctype="multipart/form-data">
      <input type="text" name="name" value="<?php echo $product['name']; ?>" required>
      <textarea name="description"><?php echo $product['description']; ?></textarea>
      <input type="number" step="0.01" name="price" value="<?php echo $product['price']; ?>" required>
      <input type="file" name="image">
      <button type="submit" name="update" class="btn">Update Product</button>
    </form>
  </div>
</body>
</html>
