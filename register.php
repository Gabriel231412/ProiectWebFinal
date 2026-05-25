<?php
require_once 'config.php';


$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nume  = trim($_POST['name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $parola = $_POST['password'] ?? '';
  $confirm = $_POST['confirm'] ?? '';

  // Validare
  if (!$nume || !$email || !$parola || !$confirm) {
    $error = 'Completează toate câmpurile.';
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = 'Adresa de email nu este validă.';
  } elseif (strlen($parola) < 8) {
    $error = 'Parola trebuie să aibă minim 8 caractere.';
  } elseif ($parola !== $confirm) {
    $error = 'Parolele nu coincid.';
  } else {
    // Verificam daca emailul exista deja
    $stmt = $conn->prepare("SELECT id FROM useri WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
      $error = 'Acest email este deja înregistrat.';
    } else {
      // Hash parola
      $parola_hash = password_hash($parola, PASSWORD_BCRYPT);

      // Generam token pentru verificare email
      $token = bin2hex(random_bytes(32));

      // Inseram userul
      $stmt2 = $conn->prepare("INSERT INTO useri (nume, email, parola, token, verificat) VALUES (?, ?, ?, ?, 0)");
      $stmt2->bind_param("ssss", $nume, $email, $parola_hash, $token);

      if ($stmt2->execute()) {
        // Trimitem emailul de verificare
        $link = "http://shop.test/verify-email.php?token=" . $token;
        $subject = "Verifică contul tău Gavel";
        $message = "Salut $nume,\n\nApasă pe link pentru a-ți verifica contul:\n$link\n\nMultumim!";
        $headers = "From: noreply@gavel.test";

        mail($email, $subject, $message, $headers);

        $success = "Cont creat cu succes! Verifică emailul pentru a activa contul.";
      } else {
        $error = 'A apărut o eroare. Încearcă din nou.';
      }
    }
    $stmt->close();
  }
}
?>
<?php include 'includes/navbar.php'; ?>
<!DOCTYPE html>
<html lang="ro">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Înregistrare – Gavel</title>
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
      <h2>Creează cont</h2>
      <p class="subtitle">Alătură-te comunității Gavel</p>

      <?php if ($error): ?>
        <div style="background:#fdecea; color:#c0392b; padding:0.75rem 1rem; border-radius:8px; font-size:0.9rem; margin-bottom:1rem;">
          ✕ <?= htmlspecialchars($error) ?>
        </div>
      <?php endif; ?>

      <?php if ($success): ?>
        <div style="background:#e8f5e9; color:#2e7d32; padding:0.75rem 1rem; border-radius:8px; font-size:0.9rem; margin-bottom:1rem;">
          ✓ <?= htmlspecialchars($success) ?>
        </div>
      <?php endif; ?>

      <form class="auth-form" method="POST" action="register.php">
        <div class="form-group">
          <label for="name">Nume complet</label>
          <input type="text" id="name" name="name" placeholder="Ion Ionescu" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" />
        </div>
        <div class="form-group">
          <label for="email">Adresă email</label>
          <input type="email" id="email" name="email" placeholder="adresa@email.ro" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" />
        </div>
        <div class="form-group">
          <label for="password">Parolă</label>
          <input type="password" id="password" name="password" placeholder="Minim 8 caractere" />
        </div>
        <div class="form-group">
          <label for="confirm">Confirmă parola</label>
          <input type="password" id="confirm" name="confirm" placeholder="Repetă parola" />
        </div>
        <button type="submit" class="btn btn-accent">Creează cont gratuit</button>
      </form>

      <p class="auth-switch">Ai deja cont? <a href="login.php">Intră în cont</a></p>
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
