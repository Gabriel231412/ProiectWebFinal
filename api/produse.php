<?php
require_once '../config.php';
header('Content-Type: application/json');

$categorie = $_GET['categorie'] ?? 'toate';
$search    = $_GET['search'] ?? '';
$sort      = $_GET['sort'] ?? 'id';

// Sortare permisa
$sortMap = [
  'pret_asc'  => 'pret ASC',
  'pret_desc' => 'pret DESC',
  'nou'       => 'created_at DESC',
  'id'        => 'id ASC',
];
$orderBy = $sortMap[$sort] ?? 'id ASC';

$where = [];
$params = [];
$types = '';

if ($categorie !== 'toate') {
  $where[] = 'categorie = ?';
  $params[] = $categorie;
  $types .= 's';
}

if ($search) {
  $where[] = 'nume LIKE ?';
  $params[] = '%' . $search . '%';
  $types .= 's';
}

$sql = "SELECT * FROM produse";
if ($where) {
  $sql .= " WHERE " . implode(' AND ', $where);
}
$sql .= " ORDER BY $orderBy";

$stmt = $conn->prepare($sql);
if ($params) {
  $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

$produse = [];
while ($row = $result->fetch_assoc()) {
  $produse[] = $row;
}

echo json_encode(['success' => true, 'produse' => $produse]);
?>
