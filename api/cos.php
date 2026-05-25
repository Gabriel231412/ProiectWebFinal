<?php
require_once '../config.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
  echo json_encode(['success' => false, 'message' => 'Neautorizat.']);
  exit;
}

$user_id = $_SESSION['user_id'];
$method  = $_SERVER['REQUEST_METHOD'];
$action  = $_GET['action'] ?? '';

// Cream tabelul cos daca nu exista
$conn->query("CREATE TABLE IF NOT EXISTS cos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  produs_id INT NOT NULL,
  cantitate INT DEFAULT 1,
  FOREIGN KEY (user_id) REFERENCES useri(id) ON DELETE CASCADE,
  FOREIGN KEY (produs_id) REFERENCES produse(id) ON DELETE CASCADE,
  UNIQUE KEY unique_item (user_id, produs_id)
)");

// GET - returneaza cosul
if ($method === 'GET') {
  $stmt = $conn->prepare("
    SELECT c.id, c.cantitate, p.id as produs_id, p.nume, p.pret, p.imagine, p.categorie
    FROM cos c
    JOIN produse p ON c.produs_id = p.id
    WHERE c.user_id = ?
  ");
  $stmt->bind_param("i", $user_id);
  $stmt->execute();
  $result = $stmt->get_result();
  $items = [];
  while ($row = $result->fetch_assoc()) {
    $items[] = $row;
  }
  echo json_encode(['success' => true, 'items' => $items]);
  exit;
}

$data = json_decode(file_get_contents('php://input'), true);

// POST - adauga in cos
if ($method === 'POST' && $action === 'adauga') {
  $produs_id = intval($data['produs_id'] ?? 0);
  if (!$produs_id) {
    echo json_encode(['success' => false, 'message' => 'ID invalid.']);
    exit;
  }
  $stmt = $conn->prepare("INSERT INTO cos (user_id, produs_id, cantitate) VALUES (?, ?, 1)
    ON DUPLICATE KEY UPDATE cantitate = cantitate + 1");
  $stmt->bind_param("ii", $user_id, $produs_id);
  $stmt->execute();
  echo json_encode(['success' => true, 'message' => 'Adăugat în coș.']);
  exit;
}

// POST - actualizeaza cantitate
if ($method === 'POST' && $action === 'cantitate') {
  $produs_id = intval($data['produs_id'] ?? 0);
  $cantitate = intval($data['cantitate'] ?? 1);
  if ($cantitate < 1) $cantitate = 1;
  $stmt = $conn->prepare("UPDATE cos SET cantitate = ? WHERE user_id = ? AND produs_id = ?");
  $stmt->bind_param("iii", $cantitate, $user_id, $produs_id);
  $stmt->execute();
  echo json_encode(['success' => true]);
  exit;
}

// POST - sterge din cos
if ($method === 'POST' && $action === 'sterge') {
  $produs_id = intval($data['produs_id'] ?? 0);
  $stmt = $conn->prepare("DELETE FROM cos WHERE user_id = ? AND produs_id = ?");
  $stmt->bind_param("ii", $user_id, $produs_id);
  $stmt->execute();
  echo json_encode(['success' => true, 'message' => 'Produs eliminat.']);
  exit;
}

echo json_encode(['success' => false, 'message' => 'Actiune necunoscuta.']);
