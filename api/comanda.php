<?php
require_once '../config.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
  echo json_encode(['success' => false, 'message' => 'Trebuie să fii logat pentru a plasa o comandă.']);
  exit;
}

$user_id = $_SESSION['user_id'];

// Luam produsele din cos
$stmt = $conn->prepare("
  SELECT c.cantitate, p.pret
  FROM cos c
  JOIN produse p ON c.produs_id = p.id
  WHERE c.user_id = ?
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$items = $result->fetch_all(MYSQLI_ASSOC);

if (!$items) {
  echo json_encode(['success' => false, 'message' => 'Coșul tău este gol.']);
  exit;
}

// Calculam totalul
$subtotal = 0;
foreach ($items as $item) {
  $subtotal += $item['pret'] * $item['cantitate'];
}
$data = json_decode(file_get_contents('php://input'), true);
$reducere_procent = intval($data['reducere'] ?? 0);
$reducere = $subtotal * ($reducere_procent / 100);
$total = $subtotal + 15 - $reducere;

// Salvam comanda
$stmt2 = $conn->prepare("INSERT INTO comenzi (user_id, total, status) VALUES (?, ?, 'Plasata')");
$stmt2->bind_param("id", $user_id, $total);
$stmt2->execute();
$comanda_id = $conn->insert_id;

// Golim cosul
$stmt3 = $conn->prepare("DELETE FROM cos WHERE user_id = ?");
$stmt3->bind_param("i", $user_id);
$stmt3->execute();

echo json_encode([
  'success' => true,
  'message' => 'Comandă plasată cu succes!',
  'comanda_id' => $comanda_id,
  'total' => $total
]);
?>
