<?php
require_once '../config.php';
header('Content-Type: application/json');

// Doar adminul poate adauga
if (!isset($_SESSION['user_id'])) {
  header('Location: login.php');
  exit;
}

$stmt = $conn->prepare("SELECT rol FROM useri WHERE id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();

if ($row['rol'] !== 'admin') {
  header('Location: index.php');
  exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  echo json_encode(['success' => false, 'message' => 'Metodă invalidă.']);
  exit;
}

$data = json_decode(file_get_contents('php://input'), true);

$nume      = trim($data['nume'] ?? '');
$pret      = floatval($data['pret'] ?? 0);
$categorie = trim($data['categorie'] ?? '');
$imagine   = trim($data['imagine'] ?? '');

if (!$nume || !$pret || !$categorie) {
  echo json_encode(['success' => false, 'message' => 'Câmpuri incomplete.']);
  exit;
}

$stmt = $conn->prepare("INSERT INTO produse (nume, pret, categorie, imagine) VALUES (?, ?, ?, ?)");
$stmt->bind_param("sdss", $nume, $pret, $categorie, $imagine);

if ($stmt->execute()) {
  echo json_encode(['success' => true, 'id' => $conn->insert_id, 'message' => 'Produs adăugat.']);
} else {
  echo json_encode(['success' => false, 'message' => 'Eroare la adăugare.']);
}
?>
