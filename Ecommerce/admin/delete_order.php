<?php
session_start();
include("../php/db.php");

// Allow only admins
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
  header("Location: ../auth/login.php");
  exit;
}

if(isset($_GET['id'])){
  $id = intval($_GET['id']); // clean ID just in case

  // 1 Delete child order_items first
  $conn->query("DELETE FROM order_items WHERE order_id='$id'");

  // 2 Delete the parent order
  if($conn->query("DELETE FROM orders WHERE id='$id'")){
    echo "<script>
      alert('Order and related items deleted successfully.');
      window.location='orders.php';
    </script>";
  } else {
    echo "<script>
      alert('Error deleting order: " . addslashes($conn->error) . "');
      window.location='orders.php';
    </script>";
  }
} else {
  echo "<script>window.location='orders.php';</script>";
}
?>
