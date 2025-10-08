<?php
session_start();
include("../php/db.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
  header("Location: ../auth/login.php");
  exit;
}

$id = $_GET['id'];

// Get current status
$result = $conn->query("SELECT status FROM products WHERE id='$id'");
$product = $result->fetch_assoc();

$newStatus = ($product['status'] == 'active') ? 'inactive' : 'active';

// Update status
$conn->query("UPDATE products SET status='$newStatus' WHERE id='$id'");

echo "<script>window.location='products.php';</script>";
exit;
?>
