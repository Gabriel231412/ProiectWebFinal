<?php
require_once 'config.php';

// Protectie admin - doar userii logati
if (!isset($_SESSION['user_id'])) {
  header('Location: login.php');
  exit;
}

$stmt = $conn->prepare("SELECT rol FROM useri WHERE id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();

if ($row['rol'] !== 'admin') {
  header('Location: index.php');
  exit;
}
?>
<!DOCTYPE html>
<html lang="ro">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin – Gavel</title>
  <link rel="stylesheet" href="css/style.css" />
  <style>
    .admin-wrapper {
      max-width: 1200px;
      margin: 0 auto;
      padding: 2.5rem 2rem;
      display: grid;
      grid-template-columns: 360px 1fr;
      gap: 2rem;
      align-items: start;
    }
    .admin-stats {
      grid-column: 1 / -1;
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 1rem;
      margin-bottom: 0.5rem;
    }
    .stat-card { background: var(--white); border-radius: var(--radius); box-shadow: var(--shadow); padding: 1.25rem 1.5rem; }
    .stat-label { font-size: 0.8rem; text-transform: uppercase; letter-spacing: 1px; color: var(--gray); font-weight: 500; display: block; }
    .stat-value { font-family: var(--font-display); font-size: 1.8rem; color: var(--black); font-weight: 700; display: block; }
    .admin-form-panel { background: var(--white); border-radius: var(--radius); box-shadow: var(--shadow); padding: 1.75rem; position: sticky; top: 88px; }
    .admin-form-panel h2 { font-family: var(--font-display); font-size: 1.3rem; color: var(--black); margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 1px solid var(--light-gray); }
    .admin-form { display: flex; flex-direction: column; gap: 1.1rem; }
    .admin-form select { padding: 0.75rem 1rem; border: 1.5px solid var(--light-gray); border-radius: var(--radius); font-family: var(--font-body); font-size: 0.95rem; color: var(--text); background: var(--white); outline: none; cursor: pointer; transition: border-color var(--transition); }
    .admin-form select:focus { border-color: var(--accent); }
    .form-actions { display: flex; gap: 0.75rem; margin-top: 0.25rem; }
    .form-actions .btn { flex: 1; }
    #cancelEdit { display: none; }
    .admin-table-panel { background: var(--white); border-radius: var(--radius); box-shadow: var(--shadow); overflow: hidden; }
    .table-toolbar { padding: 1.25rem 1.5rem; display: flex; gap: 1rem; align-items: center; border-bottom: 1px solid var(--light-gray); flex-wrap: wrap; }
    .table-toolbar h2 { font-family: var(--font-display); font-size: 1.2rem; color: var(--black); flex: 1; }
    .search-input { padding: 0.6rem 1rem; border: 1.5px solid var(--light-gray); border-radius: var(--radius); font-family: var(--font-body); font-size: 0.9rem; outline: none; width: 200px; transition: border-color var(--transition); }
    .search-input:focus { border-color: var(--accent); }
    .filter-select { padding: 0.6rem 0.75rem; border: 1.5px solid var(--light-gray); border-radius: var(--radius); font-family: var(--font-body); font-size: 0.9rem; color: var(--text); background: var(--white); outline: none; cursor: pointer; }
    .products-table { width: 100%; border-collapse: collapse; }
    .products-table thead { background: var(--bg); }
    .products-table th { text-align: left; padding: 0.85rem 1.25rem; font-size: 0.78rem; text-transform: uppercase; letter-spacing: 1px; color: var(--gray); font-weight: 500; }
    .products-table td { padding: 1rem 1.25rem; border-top: 1px solid var(--light-gray); font-size: 0.9rem; vertical-align: middle; }
    .products-table tbody tr:hover { background: var(--bg); }
    .table-product-img { width: 52px; height: 52px; border-radius: 6px; background: var(--light-gray); display: flex; align-items: center; justify-content: center; font-size: 1.5rem; overflow: hidden; }
    .table-product-img img { width: 100%; height: 100%; object-fit: cover; }
    .table-product-name { font-weight: 500; color: var(--black); }
    .table-product-id { font-size: 0.78rem; color: var(--gray); margin-top: 2px; }
    .category-badge { display: inline-block; padding: 0.25rem 0.7rem; border-radius: 20px; font-size: 0.75rem; font-weight: 500; }
    .cat-moda      { background: #fce4ec; color: #c2185b; }
    .cat-casa      { background: #e8f5e9; color: #2e7d32; }
    .cat-beauty    { background: #fce4ec; color: #ad1457; }
    .cat-accesorii { background: #fff3e0; color: #e65100; }
    .cat-tech      { background: #e3f2fd; color: #1565c0; }
    .cat-sport     { background: #f3e5f5; color: #6a1b9a; }
    .table-actions { display: flex; gap: 0.5rem; }
    .btn-table-edit, .btn-table-delete { padding: 0.4rem 0.85rem; border-radius: var(--radius); font-size: 0.8rem; font-family: var(--font-body); cursor: pointer; border: 1.5px solid; font-weight: 500; transition: all var(--transition); }
    .btn-table-edit { border-color: var(--black); color: var(--black); background: transparent; }
    .btn-table-edit:hover { background: var(--black); color: var(--white); }
    .btn-table-delete { border-color: #e74c3c; color: #e74c3c; background: transparent; }
    .btn-table-delete:hover { background: #e74c3c; color: var(--white); }
    @media (max-width: 900px) {
      .admin-wrapper { grid-template-columns: 1fr; padding: 1.5rem 1rem; }
      .admin-stats { grid-template-columns: repeat(2, 1fr); }
      .admin-form-panel { position: static; }
      .search-input { width: 100%; }
      .table-toolbar { flex-direction: column; align-items: stretch; }
      .table-toolbar h2 { flex: unset; }
    }
    @media (max-width: 600px) {
      .admin-stats { grid-template-columns: 1fr 1fr; }
      .products-table th:nth-child(1), .products-table td:nth-child(1) { display: none; }
    }
  </style>
</head>
<body>

  <?php include 'includes/navbar.php'; ?>

  <div class="page-header">
    <h1>Panou Admin</h1>
    <p>Bun venit, <?= htmlspecialchars($_SESSION['user_nume']) ?>! Gestionează produsele magazinului.</p>
  </div>

  <div class="admin-wrapper">

    <div class="admin-stats">
      <div class="stat-card"><span class="stat-label">Total produse</span><span class="stat-value" id="statTotal">—</span></div>
      <div class="stat-card"><span class="stat-label">Modă</span><span class="stat-value" id="statModa">—</span></div>
      <div class="stat-card"><span class="stat-label">Tech</span><span class="stat-value" id="statTech">—</span></div>
      <div class="stat-card"><span class="stat-label">Preț mediu</span><span class="stat-value" id="statAvg">—</span></div>
    </div>

    <div class="admin-form-panel">
      <h2 id="formTitle">Adaugă Produs Nou</h2>
      <form class="admin-form" id="productForm">
        <div class="form-group">
          <label for="inputName">Nume produs *</label>
          <input type="text" id="inputName" placeholder="ex: Sneakers Urban Classic" />
        </div>
        <div class="form-group">
          <label for="inputPrice">Preț (RON) *</label>
          <input type="number" id="inputPrice" placeholder="ex: 349" min="1" />
        </div>
        <div class="form-group">
          <label for="inputCategory">Categorie *</label>
          <select id="inputCategory">
            <option value="">Selectează categoria</option>
            <option value="moda">Modă</option>
            <option value="casa">Casă & Deco</option>
            <option value="beauty">Beauty</option>
            <option value="accesorii">Accesorii</option>
            <option value="tech">Tech</option>
            <option value="sport">Sport</option>
          </select>
        </div>
        <div class="form-group">
          <label for="inputImage">URL Imagine (opțional)</label>
          <input type="text" id="inputImage" placeholder="images/produs.png" />
        </div>
        <div class="form-actions">
          <button type="submit" class="btn btn-accent" id="submitBtn">Adaugă produs</button>
          <button type="button" class="btn btn-outline" id="cancelEdit">Anulează</button>
        </div>
      </form>
    </div>

    <div class="admin-table-panel">
      <div class="table-toolbar">
        <h2>Produse</h2>
        <input class="search-input" id="searchInput" type="text" placeholder="🔍 Caută produs..." />
        <select class="filter-select" id="filterCategory">
          <option value="toate">Toate categoriile</option>
          <option value="moda">Modă</option>
          <option value="casa">Casă & Deco</option>
          <option value="beauty">Beauty</option>
          <option value="accesorii">Accesorii</option>
          <option value="tech">Tech</option>
          <option value="sport">Sport</option>
        </select>
      </div>
      <table class="products-table">
        <thead>
          <tr>
            <th>Imagine</th>
            <th>Produs</th>
            <th>Categorie</th>
            <th>Preț</th>
            <th>Acțiuni</th>
          </tr>
        </thead>
        <tbody id="productsTable"></tbody>
      </table>
    </div>

  </div>

  <?php include 'includes/footer.php'; ?>

  <script src="js/main.js"></script>
  <script src="js/admin.js"></script>
</body>
</html>
