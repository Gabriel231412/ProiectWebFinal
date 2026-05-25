<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="ro">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Produse – Gavel</title>
  <link rel="stylesheet" href="css/style.css" />
  <link rel="stylesheet" href="css/home.css" />
</head>
<body>

  <?php include 'includes/navbar.php'; ?>

  <div class="page-header">
    <h1>Produsele Noastre</h1>
    <p>O selecție atentă de produse premium pentru tine</p>
  </div>

  <div class="categories-bar" style="border-top:1px solid var(--light-gray);">
    <div class="categories-inner">
      <button class="cat-pill active">✦ Toate</button>
      <button class="cat-pill"> Modă</button>
      <button class="cat-pill"> Casă & Deco</button>
      <button class="cat-pill"> Beauty</button>
      <button class="cat-pill"> Accesorii</button>
      <button class="cat-pill"> Tech</button>
      <button class="cat-pill"> Sport</button>
    </div>
  </div>

  <div class="products-layout">

    <aside class="filters-panel">
      <h3>Filtrează</h3>
      <div class="filter-group">
        <h4>Categorie</h4>
        <label class="filter-option"><input type="checkbox" checked /> Toate</label>
        <label class="filter-option"><input type="checkbox" /> Modă</label>
        <label class="filter-option"><input type="checkbox" /> Casă & Deco</label>
        <label class="filter-option"><input type="checkbox" /> Beauty</label>
        <label class="filter-option"><input type="checkbox" /> Accesorii</label>
        <label class="filter-option"><input type="checkbox" /> Tech</label>
        <label class="filter-option"><input type="checkbox" /> Sport</label>
      </div>
      <div class="filter-group">
        <h4>Preț</h4>
        <label class="filter-option"><input type="radio" name="price" checked /> Toate prețurile</label>
        <label class="filter-option"><input type="radio" name="price" /> Sub 100 RON</label>
        <label class="filter-option"><input type="radio" name="price" /> 100–300 RON</label>
        <label class="filter-option"><input type="radio" name="price" /> 300–600 RON</label>
        <label class="filter-option"><input type="radio" name="price" /> Peste 600 RON</label>
      </div>
      <button class="btn btn-outline" style="width:100%;margin-top:0.5rem;font-size:0.85rem;">Resetează filtrele</button>
    </aside>

    <div>
      <div class="products-header">
        <span class="products-count">Se încarcă...</span>
        <select class="sort-select">
          <option>Recomandate</option>
          <option>Preț crescător</option>
          <option>Preț descrescător</option>
          <option>Cele mai noi</option>
        </select>
      </div>
      <div class="grid-3" id="products-grid">
        <!-- Populat prin AJAX -->
      </div>
    </div>

  </div>

  <?php include 'includes/footer.php'; ?>

  <script src="js/main.js"></script>
  <script src="js/products.js"></script>
</body>
</html>
