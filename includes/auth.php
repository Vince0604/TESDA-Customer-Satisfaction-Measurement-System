<?php
session_start();
require_once "./db.php";

// Set headers to prevent caching (so back button won’t reload a logged-in page after logout)
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

// Get and sanitize input
$username = trim($_POST['username'] ?? '');
$password = hash('sha256', trim($_POST['password'] ?? ''));

// Proceed only if both fields are filled
if (empty($username) || empty($password)) {
  header("Location: ../admin/login.php?error=1");
  exit();
}

// Prepare and execute the SQL query
$stmt = $conn->prepare("SELECT * FROM users WHERE username = ? AND password = ?");
$stmt->bind_param("ss", $username, $password);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
  $_SESSION['user'] = $result->fetch_assoc();
  header("Location: ../admin/dashboard.php");
  exit();
} else {
  header("Location: ../admin/login.php?error=1");
  exit();
}
?>
