<?php
require_once 'config.php';

// Stergem cookie remember
if (isset($_COOKIE['remember_token'])) {
  // Stergem tokenul din baza de date
  $token = $_COOKIE['remember_token'];
  $stmt = $conn->prepare("UPDATE useri SET token = NULL WHERE token = ?");
  $stmt->bind_param("s", $token);
  $stmt->execute();

  // Stergem cookie-ul
  setcookie('remember_token', '', time() - 3600, '/');
}

// Distrugem sesiunea
$_SESSION = [];
session_destroy();

header('Location: login.php');
exit;
?>
