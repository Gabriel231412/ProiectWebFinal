<?php
require_once '../config.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);
$cod  = trim($data['cod'] ?? '');

if (!$cod) {
  echo json_encode(['success' => false, 'message' => 'Introdu un cod de reducere.']);
  exit;
}

$stmt = $conn->prepare("SELECT * FROM coduri_reducere WHERE cod = ? AND activ = 1");
$stmt->bind_param("s", $cod);
$stmt->execute();
$result = $stmt->get_result();
$cupon  = $result->fetch_assoc();

if (!$cupon) {
  echo json_encode(['success' => false, 'message' => 'Codul nu este valid sau a expirat.']);
  exit;
}

echo json_encode([
  'success'   => true,
  'message'   => 'Cod aplicat! Reducere ' . $cupon['procent'] . '%',
  'procent'   => $cupon['procent'],
  'cod'       => $cupon['cod']
]);
?>
