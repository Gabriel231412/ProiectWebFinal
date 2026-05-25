<?php
// Determina pagina activa
$pagina = basename($_SERVER['PHP_SELF']);
?>
<nav class="navbar">
  <a href="index.php" class="nav-logo">Gavel</a>

  <ul class="nav-links">
    <li><a href="index.php" <?= $pagina === 'index.php' ? 'class="active"' : '' ?>>Acasă</a></li>
    <li><a href="products.php" <?= $pagina === 'products.php' ? 'class="active"' : '' ?>>Produse</a></li>
    <?php if (isset($_SESSION['user_id'])): ?>
      <li><a href="profil.php" <?= $pagina === 'profil.php' ? 'class="active"' : '' ?>>
        👤 <?= htmlspecialchars($_SESSION['user_nume']) ?>
      </a></li>
      <li><a href="logout.php" style="color:var(--accent);">Logout</a></li>
    <?php else: ?>
      <li><a href="login.php" <?= $pagina === 'login.php' ? 'class="active"' : '' ?>>Login</a></li>
      <li><a href="register.php" <?= $pagina === 'register.php' ? 'class="active"' : '' ?>>Înregistrare</a></li>
    <?php endif; ?>
  </ul>

  <div class="nav-actions">
    <a href="cart.php">
      <button class="btn-icon" aria-label="Cart">
        🛒
        <span class="cart-badge">0</span>
      </button>
    </a>
    <button class="hamburger" aria-label="Menu">
      <span></span><span></span><span></span>
    </button>
  </div>
</nav>

<div class="mobile-nav">
  <a href="index.php">Acasă</a>
  <a href="products.php">Produse</a>
  <?php if (isset($_SESSION['user_id'])): ?>
    <a href="profil.php">👤 <?= htmlspecialchars($_SESSION['user_nume']) ?></a>
    <a href="logout.php" style="color:var(--accent);">Logout</a>
  <?php else: ?>
    <a href="login.php">Login</a>
    <a href="register.php">Înregistrare</a>
  <?php endif; ?>
  <a href="cart.php">Coș 🛒</a>
</div>
