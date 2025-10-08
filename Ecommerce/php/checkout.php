<?php
session_start();
include("db.php");

// Ensure user is logged in
if(!isset($_SESSION['user_id'])){
  echo json_encode(["status" => "error", "message" => "You must login before checkout."]);
  exit;
}

$user_id = $_SESSION['user_id'];

// Get cart data
$cartData = json_decode(file_get_contents("php://input"), true);

if(!$cartData || count($cartData) == 0){
  echo json_encode(["status" => "error", "message" => "Cart is empty."]);
  exit;
}

// Calculate total
$total = 0;
foreach($cartData as $item){
  $product_id = intval($item['product_id']);
  $qty = intval($item['qty']);

  $result = $conn->query("SELECT price FROM products WHERE id=$product_id");
  if($result && $result->num_rows > 0){
    $row = $result->fetch_assoc();
    $total += $row['price'] * $qty;
  }
}

// Insert into orders
$conn->query("INSERT INTO orders (user_id, total, status, created_at) 
              VALUES ('$user_id', '$total', 'pending', NOW())");
$order_id = $conn->insert_id;

// Insert order items
foreach($cartData as $item){
  $product_id = intval($item['product_id']);
  $qty = intval($item['qty']);

  $result = $conn->query("SELECT price FROM products WHERE id=$product_id");
  $row = $result->fetch_assoc();
  $price = $row['price'];

  $conn->query("INSERT INTO order_items (order_id, product_id, quantity, price) 
                VALUES ('$order_id','$product_id','$qty','$price')");
}

echo json_encode(["status" => "success", "message" => "Order placed successfully!"]);
?>
