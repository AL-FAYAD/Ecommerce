<?php
session_start();
include("../php/db.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
  header("Location: ../auth/login.php");
  exit;
}

if(isset($_POST['add'])){
  $name = $_POST['name'];
  $description = $_POST['description'];
  $price = $_POST['price'];

  // Handle image upload
  $image = $_FILES['image']['name'];
  $target = "../images/" . basename($image);

  if(move_uploaded_file($_FILES['image']['tmp_name'], $target)){
    $sql = "INSERT INTO products (name,description,price,image) 
            VALUES ('$name','$description','$price','$image')";
    if($conn->query($sql)){
      echo "<script>alert('Product added successfully'); window.location='products.php';</script>";
    } else {
      echo "Error: " . $conn->error;
    }
  } else {
    echo "Image upload failed!";
  }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Add Product</title>
  <link rel="stylesheet" href="../css/admin.css">
</head>
<body>
  <header>
    <h1>Add Product</h1>
    <nav>
      <a href="dashboard.php">Dashboard</a>
      <a href="products.php">Products</a>
      <a href="users.php">Users</a>
      <a href="orders.php">Orders</a>
      <a href="logout.php">Logout</a>
    </nav>
  </header>

  <div class="container">
    <h2>Add Product</h2>
    <form method="post" enctype="multipart/form-data">
      <input type="text" name="name" placeholder="Product Name" required>
      <textarea name="description" placeholder="Description"></textarea>
      <input type="number" step="0.01" name="price" placeholder="Price" required>
      <input type="file" name="image" required>
      <button type="submit" name="add" class="btn btn-success">➕ Add Product</button>
    </form>
  </div>
</body>
</html>
