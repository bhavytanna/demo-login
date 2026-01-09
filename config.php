<?php
$conn = new mysqli("localhost", "root", "1234", "demo_login");

if ($conn->connect_error) {
  die("Database connection failed");
}
?>
