<?php
require_once '../config.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
  echo json_encode(['success' => false, 'message' => 'Neautorizat.']);
  exit;
}

$data      = json_decode(file_get_contents('php://input'), true);
$user_id   = $_SESSION['user_id'];
$comanda_id = intval($data['comanda_id'] ?? 0);

if (!$comanda_id) {
  echo json_encode(['success' => false, 'message' => 'ID invalid.']);
  exit;
}

// Verificam ca comanda apartine userului
$stmt = $conn->prepare("SELECT id FROM comenzi WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $comanda_id, $user_id);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows === 0) {
  echo json_encode(['success' => false, 'message' => 'Comanda nu există.']);
  exit;
}

// Stergem comanda
$stmt2 = $conn->prepare("DELETE FROM comenzi WHERE id = ? AND user_id = ?");
$stmt2->bind_param("ii", $comanda_id, $user_id);
$stmt2->execute();

echo json_encode(['success' => true, 'message' => 'Comanda a fost anulată.']);
?>
