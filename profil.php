<?php
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
  header('Location: login.php');
  exit;
}

$user_id = $_SESSION['user_id'];
$success = '';
$error   = '';

$stmt = $conn->prepare("SELECT nume, email, created_at FROM useri WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {

  if ($_POST['action'] === 'update_nume') {
    $nume_nou = trim($_POST['nume'] ?? '');
    if (!$nume_nou) {
      $error = 'Numele nu poate fi gol.';
    } else {
      $stmt2 = $conn->prepare("UPDATE useri SET nume = ? WHERE id = ?");
      $stmt2->bind_param("si", $nume_nou, $user_id);
      $stmt2->execute();
      $_SESSION['user_nume'] = $nume_nou;
      $user['nume'] = $nume_nou;
      $success = 'Numele a fost actualizat.';
    }
  }

  if ($_POST['action'] === 'update_parola') {
    $parola_veche   = $_POST['parola_veche'] ?? '';
    $parola_noua    = $_POST['parola_noua'] ?? '';
    $parola_confirm = $_POST['parola_confirm'] ?? '';

    $stmt3 = $conn->prepare("SELECT parola FROM useri WHERE id = ?");
    $stmt3->bind_param("i", $user_id);
    $stmt3->execute();
    $row = $stmt3->get_result()->fetch_assoc();

    if (!password_verify($parola_veche, $row['parola'])) {
      $error = 'Parola veche este incorectă.';
    } elseif (strlen($parola_noua) < 8) {
      $error = 'Parola nouă trebuie să aibă minim 8 caractere.';
    } elseif ($parola_noua !== $parola_confirm) {
      $error = 'Parolele nu coincid.';
    } else {
      $hash = password_hash($parola_noua, PASSWORD_BCRYPT);
      $stmt4 = $conn->prepare("UPDATE useri SET parola = ? WHERE id = ?");
      $stmt4->bind_param("si", $hash, $user_id);
      $stmt4->execute();
      $success = 'Parola a fost schimbată cu succes.';
    }
  }
}
?>
<!DOCTYPE html>
<html lang="ro">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Profilul meu – Gavel</title>
  <link rel="stylesheet" href="css/style.css" />
  <style>
    .profile-wrapper {
      max-width: 900px;
      margin: 0 auto;
      padding: 3rem 2rem;
      display: grid;
      grid-template-columns: 260px 1fr;
      gap: 2rem;
      align-items: start;
    }
    .profile-sidebar {
      background: var(--white);
      border-radius: var(--radius);
      box-shadow: var(--shadow);
      padding: 2rem;
      text-align: center;
    }
    .profile-avatar {
      width: 80px;
      height: 80px;
      background: var(--accent);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 2rem;
      color: var(--white);
      margin: 0 auto 1rem;
      font-family: var(--font-display);
      font-weight: 700;
    }
    .profile-sidebar h3 { font-family: var(--font-display); font-size: 1.2rem; color: var(--black); }
    .profile-sidebar p  { font-size: 0.85rem; color: var(--gray); margin-top: 0.25rem; }
    .sidebar-links { margin-top: 1.5rem; display: flex; flex-direction: column; gap: 0.5rem; }
    .sidebar-link {
      padding: 0.6rem 0.75rem;
      border-radius: var(--radius);
      font-size: 0.9rem;
      color: var(--gray);
      text-align: left;
      display: block;
      transition: background var(--transition), color var(--transition);
    }
    .sidebar-link:hover { background: var(--bg); color: var(--black); }
    .profile-content { display: flex; flex-direction: column; gap: 1.5rem; }
    .profile-card { background: var(--white); border-radius: var(--radius); box-shadow: var(--shadow); padding: 1.75rem; }
    .profile-card h3 { font-family: var(--font-display); font-size: 1.1rem; color: var(--black); margin-bottom: 1.25rem; padding-bottom: 0.75rem; border-bottom: 1px solid var(--light-gray); }
    .profile-form { display: flex; flex-direction: column; gap: 1rem; }
    .alert { padding: 0.75rem 1rem; border-radius: var(--radius); font-size: 0.9rem; margin-bottom: 0.5rem; }
    .alert-success { background: #e8f5e9; color: #2e7d32; }
    .alert-error   { background: #fdecea; color: #c0392b; }
    .no-orders { text-align: center; padding: 2rem; color: var(--gray); }
    .order-item { display: flex; justify-content: space-between; align-items: center; padding: 0.85rem 0; border-bottom: 1px solid var(--light-gray); font-size: 0.9rem; }
    .order-item:last-child { border-bottom: none; }
    .order-status { display: inline-block; padding: 0.2rem 0.7rem; border-radius: 20px; font-size: 0.75rem; font-weight: 500; background: #e8f5e9; color: #2e7d32; }
    @media (max-width: 700px) { .profile-wrapper { grid-template-columns: 1fr; padding: 2rem 1rem; } }
  </style>
</head>
<body>

  <?php include 'includes/navbar.php'; ?>

  <div class="page-header">
    <h1>Profilul meu</h1>
    <p>Gestionează contul și comenzile tale</p>
  </div>

  <div class="profile-wrapper">

    <div class="profile-sidebar">
      <div class="profile-avatar"><?= strtoupper(substr($user['nume'], 0, 1)) ?></div>
      <h3><?= htmlspecialchars($user['nume']) ?></h3>
      <p><?= htmlspecialchars($user['email']) ?></p>
      <p style="font-size:0.78rem;color:var(--gray);margin-top:0.3rem;">Membru din <?= date('M Y', strtotime($user['created_at'])) ?></p>
      <div class="sidebar-links">
        <a href="index.php" class="sidebar-link">🏠 Acasă</a>
        <a href="products.php" class="sidebar-link">🛍️ Produse</a>
        <a href="cart.php" class="sidebar-link">🛒 Coșul meu</a>
        <a href="logout.php" class="sidebar-link" style="color:#e74c3c;">🚪 Deconectare</a>
      </div>
    </div>

    <div class="profile-content">

      <?php if ($success): ?>
        <div class="alert alert-success">✓ <?= htmlspecialchars($success) ?></div>
      <?php endif; ?>
      <?php if ($error): ?>
        <div class="alert alert-error">✕ <?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <div class="profile-card">
        <h3>Informații personale</h3>
        <form class="profile-form" method="POST">
          <input type="hidden" name="action" value="update_nume" />
          <div class="form-group">
            <label>Nume complet</label>
            <input type="text" name="nume" value="<?= htmlspecialchars($user['nume']) ?>" />
          </div>
          <div class="form-group">
            <label>Email</label>
            <input type="email" value="<?= htmlspecialchars($user['email']) ?>" disabled style="opacity:0.6;cursor:not-allowed;" />
          </div>
          <button type="submit" class="btn btn-primary" style="width:fit-content;">Salvează</button>
        </form>
      </div>

      <div class="profile-card">
        <h3>Schimbă parola</h3>
        <form class="profile-form" method="POST">
          <input type="hidden" name="action" value="update_parola" />
          <div class="form-group">
            <label>Parola actuală</label>
            <input type="password" name="parola_veche" placeholder="••••••••" />
          </div>
          <div class="form-group">
            <label>Parola nouă</label>
            <input type="password" name="parola_noua" placeholder="Minim 8 caractere" />
          </div>
          <div class="form-group">
            <label>Confirmă parola nouă</label>
            <input type="password" name="parola_confirm" placeholder="Repetă parola" />
          </div>
          <button type="submit" class="btn btn-outline" style="width:fit-content;">Schimbă parola</button>
        </form>
      </div>

      <div class="profile-card">
  <h3>Comenzile mele</h3>
  <?php
  $stmt5 = $conn->prepare("SELECT * FROM comenzi WHERE user_id = ? ORDER BY created_at DESC");
  $stmt5->bind_param("i", $user_id);
  $stmt5->execute();
  $comenzi = $stmt5->get_result()->fetch_all(MYSQLI_ASSOC);
  ?>
  <?php if (empty($comenzi)): ?>
    <div class="no-orders">
      <div style="font-size:2.5rem;margin-bottom:0.5rem;">📦</div>
      <p>Nu ai nicio comandă încă.</p>
      <a href="products.php" class="btn btn-primary" style="margin-top:1rem;display:inline-flex;">Descoperă produsele</a>
    </div>
  <?php else: ?>
    <?php foreach ($comenzi as $comanda): ?>
      <div class="order-item" id="comanda-<?= $comanda['id'] ?>">
        <div>
          <strong>#<?= $comanda['id'] ?></strong>
          <div style="font-size:0.8rem;color:var(--gray);"><?= date('d M Y', strtotime($comanda['created_at'])) ?></div>
        </div>
        <div><?= number_format($comanda['total'], 2) ?> RON</div>
        <span class="order-status"><?= htmlspecialchars($comanda['status']) ?></span>
        <button class="btn btn-outline" style="font-size:0.8rem;padding:0.4rem 0.85rem;border-color:#e74c3c;color:#e74c3c;" onclick="anuleazaComanda(<?= $comanda['id'] ?>)">
          Anulează
        </button>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>

<script>
function anuleazaComanda(id) {
  if (!confirm('Ești sigur că vrei să anulezi comanda #' + id + '?')) return;

  fetch('api/anuleaza-comanda.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ comanda_id: id })
  })
    .then(r => r.json())
    .then(data => {
      if (data.success) {
        document.getElementById('comanda-' + id).remove();
        showNotification('Comanda #' + id + ' a fost anulată.', 'success');
      } else {
        showNotification(data.message, 'error');
      }
    })
    .catch(() => showNotification('Eroare de rețea.', 'error'));
}
</script>

    </div>
  </div>

  <?php include 'includes/footer.php'; ?>
  <script src="js/main.js"></script>
</body>
</html>
