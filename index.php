<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="ro">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Gavel – Magazin Online</title>
  <link rel="stylesheet" href="css/style.css" />
  <link rel="stylesheet" href="css/home.css" />
</head>
<body>

  <?php include 'includes/navbar.php'; ?>

  <section class="hero">
    <div class="hero-inner">
      <div class="hero-content">
        <span class="hero-tag">✦ Colecția Nouă 2025</span>
        <h1>Calitate la un <em>click</em> distanță</h1>
        <p>Descoperă produse atent selecționate pentru oameni cu gust. Calitate premium, livrare rapidă, satisfacție garantată.</p>
        <div class="hero-actions">
          <a href="products.php" class="btn btn-primary">Descoperă produsele</a>
          <?php if (!isset($_SESSION['user_id'])): ?>
            <a href="register.php" class="btn btn-outline">Creează cont</a>
          <?php else: ?>
            <a href="profil.php" class="btn btn-outline">Profilul meu</a>
          <?php endif; ?>
        </div>
      </div>
      <div class="hero-img">
        <img src="images/principal.png" alt="Hero" />
      </div>
    </div>
  </section>

  <div class="categories-bar">
    <div class="categories-inner">
      <a href="products.php" class="cat-pill active">✦ Toate</a>
      <a href="products.php" class="cat-pill"> Modă</a>
      <a href="products.php" class="cat-pill"> Casă & Deco</a>
      <a href="products.php" class="cat-pill"> Beauty</a>
      <a href="products.php" class="cat-pill"> Accesorii</a>
      <a href="products.php" class="cat-pill"> Tech</a>
      <a href="products.php" class="cat-pill"> Sport</a>
    </div>
  </div>

  <section class="section featured-section">
    <div class="container">
      <h2 class="section-title">Produse Recomandate</h2>
      <p class="section-subtitle">Selecția editorului – alegerile săptămânii</p>
      <div class="grid-4" id="featured-grid">
        <!-- Populat AJAX -->
      </div>
      <div style="text-align:center;margin-top:2.5rem;">
        <a href="products.php" class="btn btn-outline">Vezi toate produsele →</a>
      </div>
    </div>
  </section>

  <section class="banner-strip">
    <div class="banner-inner">
      <div class="banner-text">
        <span>Ofertă Limitată</span>
        <h2>Reduceri de până la 40% la colecția de vară</h2>
        <p>Nu rata ocazia! Stocuri limitate. Livrare gratuită la comenzi peste 200 RON.</p>
        <a href="products.php" class="btn btn-accent">Profită acum</a>
      </div>
      <div class="banner-img">
        <img src="images/vara.jpg" alt="Banner vara" />
      </div>
    </div>
  </section>

  <section class="trust-section">
    <div class="trust-inner">
      <div class="trust-item"><div class="trust-icon">🚚</div><h4>Livrare Rapidă</h4><p>Comenzile ajung în 1-3 zile lucrătoare</p></div>
      <div class="trust-item"><div class="trust-icon">🔄</div><h4>Retur 30 zile</h4><p>Retururi simple, fără bătăi de cap</p></div>
      <div class="trust-item"><div class="trust-icon">🔒</div><h4>Plată Securizată</h4><p>Tranzacții protejate SSL 256-bit</p></div>
      <div class="trust-item"><div class="trust-icon">💬</div><h4>Suport 24/7</h4><p>Suntem mereu disponibili pentru tine</p></div>
    </div>
  </section>

  <section class="section newsletter">
    <div class="newsletter-inner">
      <h2 class="section-title">Fii primul la oferte</h2>
      <p>Abonează-te la newsletter și primești 10% reducere la prima comandă.</p>
      <form class="newsletter-form">
        <input type="email" placeholder="adresa@email.ro" required />
        <button type="submit" class="btn btn-accent">Abonează-te</button>
      </form>
    </div>
  </section>

  <?php include 'includes/footer.php'; ?>

  <script src="js/main.js"></script>
  <script src="js/home.js"></script>
  <script>
    // Incarca 4 produse recomandate pe home
    fetch('api/produse.php?sort=id')
      .then(r => r.json())
      .then(data => {
        if (!data.success) return;
        const produse = data.produse.slice(0, 4);
        const grid = document.getElementById('featured-grid');
        const catMap = { moda: 'Modă', casa: 'Casă & Deco', beauty: 'Beauty', accesorii: 'Accesorii', tech: 'Tech', sport: 'Sport' };
        grid.innerHTML = produse.map(p => `
          <div class="product-card">
            <div class="product-card-img" style="${p.imagine ? `background-image:url('${p.imagine}');background-size:cover;background-position:center;` : 'background-color:var(--light-gray);display:flex;align-items:center;justify-content:center;font-size:3rem;'}">
              ${p.imagine ? '' : '📦'}
            </div>
            <div class="product-card-body">
              <span class="product-card-category">${catMap[p.categorie] || p.categorie}</span>
              <h3 class="product-card-name">${p.nume}</h3>
              <p class="product-card-price">${parseFloat(p.pret).toFixed(2)} RON</p>
            </div>
            <div class="product-card-footer">
              <button class="btn btn-primary add-to-cart" style="width:100%" onclick="addToCartHome(${p.id}, '${p.nume.replace(/'/g, "\\'")}')">Adaugă în coș</button>
            </div>
          </div>
        `).join('');
      });

    function addToCartHome(produs_id, nume) {
  fetch('api/cos.php?action=adauga', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ produs_id })
  })
    .then(r => r.json())
    .then(data => {
      if (data.success) {
        fetch('/api/cos.php')
          .then(r => r.json())
          .then(d => {
            if (d.success && d.items) {
              const total = d.items.reduce((s, i) => s + parseInt(i.cantitate), 0);
              updateCartBadge(total);
            }
          });
        showNotification(`"${nume}" adăugat în coș! 🛒`, 'success');
      } else {
        showNotification(data.message, 'error');
      }
    })
    .catch(() => showNotification('Eroare de rețea.', 'error'));
}
  </script>
</body>
</html>
