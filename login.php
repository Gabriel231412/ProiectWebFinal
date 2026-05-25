<?php
require_once 'config.php';

// Daca e deja logat, redirectam
if (isset($_SESSION['user_id'])) {
  header('Location: index.php');
  exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email  = trim($_POST['email'] ?? '');
  $parola = $_POST['password'] ?? '';
  $remember = isset($_POST['remember']);

  if (!$email || !$parola) {
    $error = 'Completează toate câmpurile.';
  } else {
    $stmt = $conn->prepare("SELECT id, nume, parola, verificat FROM useri WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if (!$user) {
      $error = 'Email sau parolă incorectă.';
    } elseif (!password_verify($parola, $user['parola'])) {
      $error = 'Email sau parolă incorectă.';
    } elseif (!$user['verificat']) {
      $error = 'Contul nu a fost verificat. Verifică emailul.';
    } else {
      // Login reusit
      $_SESSION['user_id']   = $user['id'];
      $_SESSION['user_nume'] = $user['nume'];

      // Cookie "tine-ma minte" - 30 zile
      if ($remember) {
        $token_cookie = bin2hex(random_bytes(32));
        setcookie('remember_token', $token_cookie, time() + (30 * 24 * 3600), '/', '', false, true);

        // Salvam tokenul in baza de date
        $stmt2 = $conn->prepare("UPDATE useri SET token = ? WHERE id = ?");
        $stmt2->bind_param("si", $token_cookie, $user['id']);
        $stmt2->execute();
      }

      header('Location: index.php');
      exit;
    }
  }
}

// Verificam cookie remember
if (!isset($_SESSION['user_id']) && isset($_COOKIE['remember_token'])) {
  $token_cookie = $_COOKIE['remember_token'];
  $stmt = $conn->prepare("SELECT id, nume FROM useri WHERE token = ? AND verificat = 1");
  $stmt->bind_param("s", $token_cookie);
  $stmt->execute();
  $result = $stmt->get_result();
  $user = $result->fetch_assoc();

  if ($user) {
    $_SESSION['user_id']   = $user['id'];
    $_SESSION['user_nume'] = $user['nume'];
    header('Location: index.php');
    exit;
  }
}
?>
<?php include 'includes/navbar.php'; ?>
<!DOCTYPE html>
<html lang="ro">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login – Gavel</title>
  <link rel="stylesheet" href="css/style.css" />
</head>
<body>

  

  <div class="mobile-nav">
    <a href="index.php">Acasă</a>
    <a href="products.php">Produse</a>
    <a href="login.php">Login</a>
    <a href="register.php">Înregistrare</a>
    <a href="cart.php">Coș 🛒</a>
  </div>

  <div class="auth-wrapper">
    <div class="auth-card">
      <h2>Bun venit înapoi</h2>
      <p class="subtitle">Intră în contul tău Gavel</p>

      <?php if ($error): ?>
        <div style="background:#fdecea; color:#c0392b; padding:0.75rem 1rem; border-radius:8px; font-size:0.9rem; margin-bottom:1rem;">
          ✕ <?= htmlspecialchars($error) ?>
        </div>
      <?php endif; ?>

      <form class="auth-form" method="POST" action="login.php">
        <div class="form-group">
          <label for="email">Adresă email</label>
          <input type="email" id="email" name="email" placeholder="adresa@email.ro" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" />
        </div>
        <div class="form-group">
          <label for="password">Parolă</label>
          <input type="password" id="password" name="password" placeholder="••••••••" />
        </div>

        <label style="display:flex; align-items:center; gap:0.5rem; font-size:0.88rem; color:var(--gray); cursor:pointer;">
          <input type="checkbox" name="remember" style="accent-color:var(--accent);" />
          Ține-mă minte 30 de zile
        </label>

        <button type="submit" class="btn btn-primary">Intră în cont</button>
      </form>

      <p class="auth-switch">Nu ai cont? <a href="register.php">Înregistrează-te gratuit</a></p>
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
