<?php
require_once '../config.php';
header('Content-Type: application/json');

if (isset($_SESSION['user_id'])) {
  echo json_encode([
    'logat' => true,
    'nume'  => $_SESSION['user_nume'],
    'id'    => $_SESSION['user_id']
  ]);
} else {
  echo json_encode(['logat' => false]);
}
