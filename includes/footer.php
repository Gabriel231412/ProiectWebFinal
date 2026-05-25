<footer>
  <div class="footer-inner">
    <div class="footer-brand">
      <div class="nav-logo">Gavel</div>
      <p>Magazin online cu produse premium atent selecționate. Calitate și stil pentru fiecare zi.</p>
    </div>
    <div class="footer-col">
      <h4>Navigare</h4>
      <a href="index.php">Acasă</a>
      <a href="products.php">Produse</a>
      <a href="cart.php">Coș</a>
    </div>
    <div class="footer-col">
      <h4>Cont</h4>
      <?php if (isset($_SESSION['user_id'])): ?>
        <a href="profil.php">Profilul meu</a>
        <a href="logout.php">Deconectare</a>
      <?php else: ?>
        <a href="login.php">Login</a>
        <a href="register.php">Înregistrare</a>
      <?php endif; ?>
      <a href="#">Contact</a>
    </div>
  </div>
  <div class="footer-bottom">
    © 2025 Gavel. Toate drepturile rezervate.
  </div>
</footer>
