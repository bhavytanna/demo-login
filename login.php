<?php
include "config.php";

if (!isset($_POST['consent'])) {
  die("Consent required");
}

$username = $_POST['username'];
$password = $_POST['password'];

/* ===== ENCRYPT PASSWORD ===== */
$key = "demo-secret-key-123";     // keep same
$iv  = openssl_random_pseudo_bytes(16);

$encrypted = openssl_encrypt(
  $password,
  "AES-256-CBC",
  $key,
  0,
  $iv
);

/* Store IV + encrypted data */
$store = base64_encode($iv . $encrypted);

/* Save to DB */
$stmt = $conn->prepare(
  "INSERT INTO login_logs (username, password) VALUES (?, ?)"
);
$stmt->bind_param("ss", $username, $store);
$stmt->execute();

echo "Stored successfully (encrypted).";
?>
