<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', 'Password');
define('DB_NAME', 'gavel_db');

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
  die('Conexiune eșuată: ' . $conn->connect_error);
}

$conn->set_charset('utf8');

if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
?>
