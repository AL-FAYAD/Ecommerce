<?php
$host = "localhost";
$user = "root";    // default user
$pass = "";        // default password for XAMPP
$db   = "ecommerce_db";

// Create connection
$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
?>
