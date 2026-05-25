<?php
require_once '../config.php';
header('Content-Type: application/json');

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

$id        = intval($data['id'] ?? 0);
$nume      = trim($data['nume'] ?? '');
$pret      = floatval($data['pret'] ?? 0);
$categorie = trim($data['categorie'] ?? '');
$imagine   = trim($data['imagine'] ?? '');

if (!$id || !$nume || !$pret || !$categorie) {
  echo json_encode(['success' => false, 'message' => 'Câmpuri incomplete.']);
  exit;
}

$stmt = $conn->prepare("UPDATE produse SET nume = ?, pret = ?, categorie = ?, imagine = ? WHERE id = ?");
$stmt->bind_param("sdssi", $nume, $pret, $categorie, $imagine, $id);

if ($stmt->execute()) {
  echo json_encode(['success' => true, 'message' => 'Produs actualizat.']);
} else {
  echo json_encode(['success' => false, 'message' => 'Eroare la actualizare.']);
}
?>
