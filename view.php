<?php
include "config.php";

$key = "demo-secret-key-123";

$result = $conn->query("SELECT * FROM login_logs");

while ($row = $result->fetch_assoc()) {

  $data = base64_decode($row['password']);
  $iv = substr($data, 0, 16);
  $encrypted = substr($data, 16);

  $original = openssl_decrypt(
    $encrypted,
    "AES-256-CBC",
    $key,
    0,
    $iv
  );

  echo "<b>Username:</b> {$row['username']} <br>";
  echo "<b>Password entered:</b> {$original} <hr>";
}
?>
