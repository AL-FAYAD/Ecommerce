<?php
session_start();
include("../php/db.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
  header("Location: ../auth/login.php");
  exit;
}

$id = $_GET['id'];
$conn->query("DELETE FROM products WHERE id='$id'");

echo "<script>alert('Product deleted successfully'); window.location='products.php';</script>";
?>
