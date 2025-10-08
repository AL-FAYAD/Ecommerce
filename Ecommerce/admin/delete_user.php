<?php
session_start();
include("../php/db.php");

//  Ensure only admins can delete users
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
  header("Location: ../auth/login.php");
  exit;
}

//  Get the user ID from the URL
if(isset($_GET['id'])){
  $id = $_GET['id'];

  // Prevent admin from deleting themselves (optional but safer)
  if($id == $_SESSION['user_id']){
    echo "<script>alert('You cannot delete your own account.'); window.location='users.php';</script>";
    exit;
  }

  //  Delete the user from the database
  $delete = $conn->query("DELETE FROM users WHERE id='$id'");

  if($delete){
    echo "<script>alert('User deleted successfully.'); window.location='users.php';</script>";
  } else {
    echo "<script>alert('Error deleting user: " . addslashes($conn->error) . "'); window.location='users.php';</script>";
  }
} else {
  // No ID provided — redirect
  echo "<script>window.location='users.php';</script>";
}
?>
