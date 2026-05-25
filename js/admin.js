// ===== ADMIN JS - conectat la API =====

let editingId = null;

document.addEventListener('DOMContentLoaded', () => {
  loadProducts();

  document.getElementById('productForm').addEventListener('submit', handleSubmit);
  document.getElementById('cancelEdit').addEventListener('click', cancelEdit);
  document.getElementById('searchInput').addEventListener('input', loadProducts);
  document.getElementById('filterCategory').addEventListener('change', loadProducts);
});

// ===== LOAD PRODUCTS (AJAX) =====
function loadProducts() {
  const search = document.getElementById('searchInput').value;
  const cat    = document.getElementById('filterCategory').value;

  fetch(`api/produse.php?categorie=${cat}&search=${encodeURIComponent(search)}`)
    .then(r => r.json())
    .then(data => {
      if (data.success) {
        renderTable(data.produse);
        renderStats(data.produse);
      }
    })
    .catch(() => showNotification('Eroare la încărcarea produselor.', 'error'));
}

// ===== RENDER TABLE =====
function renderTable(produse) {
  const tbody = document.getElementById('productsTable');

  if (!produse.length) {
    tbody.innerHTML = `<tr><td colspan="5" style="text-align:center;padding:2rem;color:var(--gray);">Niciun produs găsit.</td></tr>`;
    return;
  }

  tbody.innerHTML = produse.map(p => `
    <tr>
      <td>
        <div class="table-product-img">
          ${p.imagine ? `<img src="${p.imagine}" alt="${p.nume}" />` : '📦'}
        </div>
      </td>
      <td>
        <div class="table-product-name">${p.nume}</div>
        <div class="table-product-id">#${p.id}</div>
      </td>
      <td><span class="category-badge cat-${p.categorie}">${formatCategory(p.categorie)}</span></td>
      <td><strong>${parseFloat(p.pret).toFixed(2)} RON</strong></td>
      <td>
        <div class="table-actions">
          <button class="btn-table-edit" onclick="startEdit(${p.id}, '${escHtml(p.nume)}', ${p.pret}, '${p.categorie}', '${escHtml(p.imagine)}')">✏️ Editează</button>
          <button class="btn-table-delete" onclick="deleteProduct(${p.id}, '${escHtml(p.nume)}')">🗑️ Șterge</button>
        </div>
      </td>
    </tr>
  `).join('');
}

// ===== STATS =====
function renderStats(produse) {
  document.getElementById('statTotal').textContent = produse.length;
  document.getElementById('statModa').textContent  = produse.filter(p => p.categorie === 'moda').length;
  document.getElementById('statTech').textContent  = produse.filter(p => p.categorie === 'tech').length;
  const avg = produse.length
    ? Math.round(produse.reduce((s, p) => s + parseFloat(p.pret), 0) / produse.length)
    : 0;
  document.getElementById('statAvg').textContent = avg + ' RON';
}

function formatCategory(cat) {
  const map = { moda: 'Modă', casa: 'Casă & Deco', beauty: 'Beauty', accesorii: 'Accesorii', tech: 'Tech', sport: 'Sport' };
  return map[cat] || cat;
}

function escHtml(str) {
  return String(str || '').replace(/'/g, "\\'");
}

// ===== CREATE / UPDATE =====
function handleSubmit(e) {
  e.preventDefault();

  const nume      = document.getElementById('inputName').value.trim();
  const pret      = parseFloat(document.getElementById('inputPrice').value);
  const categorie = document.getElementById('inputCategory').value;
  const imagine   = document.getElementById('inputImage').value.trim();

  if (!nume || !pret || !categorie) {
    showNotification('Completează toate câmpurile obligatorii.', 'error');
    return;
  }

  const url  = editingId ? 'api/edit-product.php' : 'api/add-product.php';
  const body = editingId
    ? { id: editingId, nume, pret, categorie, imagine }
    : { nume, pret, categorie, imagine };

  fetch(url, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(body)
  })
    .then(r => r.json())
    .then(data => {
      if (data.success) {
        showNotification(data.message, 'success');
        cancelEdit();
        loadProducts();
      } else {
        showNotification(data.message, 'error');
      }
    })
    .catch(() => showNotification('Eroare de rețea.', 'error'));
}

// ===== EDIT =====
function startEdit(id, nume, pret, categorie, imagine) {
  editingId = id;
  document.getElementById('inputName').value     = nume;
  document.getElementById('inputPrice').value    = pret;
  document.getElementById('inputCategory').value = categorie;
  document.getElementById('inputImage').value    = imagine;
  document.getElementById('formTitle').textContent    = 'Editează Produs';
  document.getElementById('submitBtn').textContent    = 'Salvează modificările';
  document.getElementById('cancelEdit').style.display = 'inline-flex';
  document.getElementById('productForm').scrollIntoView({ behavior: 'smooth' });
}

function cancelEdit() {
  editingId = null;
  document.getElementById('productForm').reset();
  document.getElementById('formTitle').textContent    = 'Adaugă Produs Nou';
  document.getElementById('submitBtn').textContent    = 'Adaugă produs';
  document.getElementById('cancelEdit').style.display = 'none';
}

// ===== DELETE =====
function deleteProduct(id, nume) {
  if (!confirm(`Ești sigur că vrei să ștergi "${nume}"?`)) return;

  fetch('api/delete-product.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ id })
  })
    .then(r => r.json())
    .then(data => {
      if (data.success) {
        showNotification(data.message, 'success');
        loadProducts();
      } else {
        showNotification(data.message, 'error');
      }
    })
    .catch(() => showNotification('Eroare de rețea.', 'error'));
}

// ===== NOTIFICATION =====
function showNotification(message, type = 'success') {
  let notif = document.getElementById('notification');
  if (!notif) {
    notif = document.createElement('div');
    notif.id = 'notification';
    notif.className = 'notification';
    notif.innerHTML = `<span class="notif-icon"></span><span class="notif-msg"></span>`;
    document.body.appendChild(notif);
  }
  notif.querySelector('.notif-icon').textContent = type === 'success' ? '✓' : '✕';
  notif.querySelector('.notif-msg').textContent  = message;
  notif.className = `notification ${type} show`;
  setTimeout(() => notif.classList.remove('show'), 3000);
}
