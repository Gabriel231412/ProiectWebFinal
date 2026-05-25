<?php
require_once 'config.php';

$token = trim($_GET['token'] ?? '');
$mesaj = '';
$tip = 'error';

if (!$token) {
  $mesaj = 'Link invalid.';
} else {
  $stmt = $conn->prepare("SELECT id, verificat FROM useri WHERE token = ?");
  $stmt->bind_param("s", $token);
  $stmt->execute();
  $result = $stmt->get_result();
  $user = $result->fetch_assoc();

  if (!$user) {
    $mesaj = 'Link invalid sau expirat.';
  } elseif ($user['verificat']) {
    $mesaj = 'Contul este deja verificat. Te poți loga.';
    $tip = 'success';
  } else {
    $stmt2 = $conn->prepare("UPDATE useri SET verificat = 1, token = NULL WHERE token = ?");
    $stmt2->bind_param("s", $token);
    $stmt2->execute();
    $mesaj = 'Cont verificat cu succes! Te poți loga acum.';
    $tip = 'success';
  }
}
?>
<!DOCTYPE html>
<html lang="ro">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Verificare Email – Gavel</title>
  <link rel="stylesheet" href="css/style.css" />
</head>
<body>

  

  <div class="mobile-nav">
    <a href="index.php">Acasă</a>
    <a href="products.php">Produse</a>
    <a href="login.php">Login</a>
  </div>

  <div class="auth-wrapper">
    <div class="auth-card" style="text-align:center;">
      <div style="font-size:3rem; margin-bottom:1rem;">
        <?= $tip === 'success' ? '✅' : '❌' ?>
      </div>
      <h2 style="font-size:1.5rem; margin-bottom:0.5rem;">
        <?= $tip === 'success' ? 'Email verificat!' : 'Eroare' ?>
      </h2>
      <p style="color:var(--gray); margin-bottom:1.5rem;">
        <?= htmlspecialchars($mesaj) ?>
      </p>
      <a href="login.php" class="btn btn-primary">Mergi la Login</a>
    </div>
  </div>

  <footer>
    <div class="footer-inner">
      <div class="footer-brand">
        <div class="nav-logo">Gavel</div>
        <p>Magazin online cu produse premium.</p>
      </div>
      <div class="footer-col">
        <h4>Navigare</h4>
        <a href="index.php">Acasă</a>
        <a href="products.php">Produse</a>
      </div>
      <div class="footer-col">
        <h4>Cont</h4>
        <a href="login.php">Login</a>
        <a href="register.php">Înregistrare</a>
      </div>
    </div>
    <div class="footer-bottom">© 2025 Gavel. Toate drepturile rezervate.</div>
  </footer>

  <script src="js/main.js"></script>
</body>
</html>
