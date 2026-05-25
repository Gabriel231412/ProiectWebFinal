// ===== PRODUCTS PAGE JS - AJAX =====

document.addEventListener('DOMContentLoaded', () => {
  loadProducts();
  loadCartCount();

  // Category pills
  const pills = document.querySelectorAll('.cat-pill');
  pills.forEach(pill => {
    pill.addEventListener('click', () => {
      pills.forEach(p => p.classList.remove('active'));
      pill.classList.add('active');
      loadProducts();
    });
  });

  // Sort
  const sortSelect = document.querySelector('.sort-select');
  if (sortSelect) {
    sortSelect.addEventListener('change', loadProducts);
  }

  // Filtre pret (radio)
  const priceRadios = document.querySelectorAll('.filter-group input[type="radio"]');
  priceRadios.forEach(radio => {
    radio.addEventListener('change', loadProducts);
  });

  // Filtre categorie (checkbox)
  const filterCheckboxes = document.querySelectorAll('.filter-group input[type="checkbox"]');
  filterCheckboxes.forEach(cb => {
    cb.addEventListener('change', loadProducts);
  });

  // Reset
  const resetBtn = document.querySelector('.filters-panel .btn-outline');
  if (resetBtn) {
    resetBtn.addEventListener('click', () => {
      priceRadios[0].checked = true;
      filterCheckboxes.forEach(cb => cb.checked = false);
      filterCheckboxes[0].checked = true;
      document.querySelectorAll('.cat-pill').forEach(p => p.classList.remove('active'));
      document.querySelector('.cat-pill').classList.add('active');
      loadProducts();
      showNotification('Filtrele au fost resetate', 'success');
    });
  }
});

// ===== LOAD CART COUNT =====
function loadCartCount() {
  fetch('api/cos.php')
    .then(r => r.json())
    .then(data => {
      if (data.success) {
        const total = data.items.reduce((s, i) => s + parseInt(i.cantitate), 0);
        updateCartBadge(total);
      }
    })
    .catch(() => {});
}

// ===== LOAD PRODUCTS =====
function loadProducts() {
  const activePill = document.querySelector('.cat-pill.active');
  const pillText   = activePill ? activePill.textContent.trim().toLowerCase() : 'toate';
  const sortSelect = document.querySelector('.sort-select');
  const sortVal    = sortSelect ? sortSelect.value : 'id';

  const sortMap = {
    'recomandate': 'id',
    'preț crescător': 'pret_asc',
    'preț descrescător': 'pret_desc',
    'cele mai noi': 'nou',
  };

  const categorie = getCategoryFromPill(pillText);
  const sort      = sortMap[sortVal.toLowerCase()] || 'id';

  fetch(`api/produse.php?categorie=${categorie}&sort=${sort}`)
    .then(r => r.json())
    .then(data => {
      if (data.success) {
        let produse = data.produse;

        // Filtru pret
        const activePrice = document.querySelector('.filter-group input[type="radio"]:checked');
        if (activePrice) {
          const label = activePrice.parentElement.textContent.trim();
          if (label.includes('Sub 100'))        produse = produse.filter(p => p.pret < 100);
          else if (label.includes('100–300'))   produse = produse.filter(p => p.pret >= 100 && p.pret <= 300);
          else if (label.includes('300–600'))   produse = produse.filter(p => p.pret >= 300 && p.pret <= 600);
          else if (label.includes('Peste 600')) produse = produse.filter(p => p.pret > 600);
        }

        // Filtru checkbox categorie
        const checkedCats = [...document.querySelectorAll('.filter-group input[type="checkbox"]:checked')]
          .map(cb => cb.parentElement.textContent.trim().toLowerCase())
          .filter(t => !t.includes('toate'));

        if (checkedCats.length > 0) {
          produse = produse.filter(p => {
            return checkedCats.some(c =>
              (c.includes('modă') && p.categorie === 'moda') ||
              (c.includes('casă') && p.categorie === 'casa') ||
              (c.includes('beauty') && p.categorie === 'beauty') ||
              (c.includes('accesorii') && p.categorie === 'accesorii') ||
              (c.includes('tech') && p.categorie === 'tech') ||
              (c.includes('sport') && p.categorie === 'sport')
            );
          });
        }

        renderProducts(produse);
      }
    })
    .catch(err => console.error('Eroare AJAX:', err));
}

function getCategoryFromPill(text) {
  if (text.includes('modă') || text.includes('moda')) return 'moda';
  if (text.includes('casă') || text.includes('casa')) return 'casa';
  if (text.includes('beauty')) return 'beauty';
  if (text.includes('accesorii')) return 'accesorii';
  if (text.includes('tech')) return 'tech';
  if (text.includes('sport')) return 'sport';
  return 'toate';
}

function renderProducts(produse) {
  const grid  = document.querySelector('.grid-3');
  const count = document.querySelector('.products-count');

  if (count) count.textContent = produse.length + ' produse găsite';

  if (!produse.length) {
    grid.innerHTML = `<div style="grid-column:1/-1;text-align:center;padding:3rem;color:var(--gray);">Niciun produs găsit.</div>`;
    return;
  }

  grid.innerHTML = produse.map(p => `
    <div class="product-card" data-category="${p.categorie}">
      <div class="product-card-img" style="${p.imagine ? `background-image:url('${p.imagine}');background-size:cover;background-position:center;` : 'background-color:var(--light-gray);display:flex;align-items:center;justify-content:center;font-size:3rem;'}">
        ${p.imagine ? '' : '📦'}
      </div>
      <div class="product-card-body">
        <span class="product-card-category">${formatCategory(p.categorie)}</span>
        <h3 class="product-card-name">${p.nume}</h3>
        <p class="product-card-price">${parseFloat(p.pret).toFixed(2)} RON</p>
      </div>
      <div class="product-card-footer">
        <button class="btn btn-primary" style="width:100%" onclick="addToCart(${p.id}, '${escHtml(p.nume)}')">
          Adaugă în coș
        </button>
      </div>
    </div>
  `).join('');
}

function formatCategory(cat) {
  const map = { moda: 'Modă', casa: 'Casă & Deco', beauty: 'Beauty', accesorii: 'Accesorii', tech: 'Tech', sport: 'Sport' };
  return map[cat] || cat;
}

function escHtml(str) {
  return String(str || '').replace(/'/g, "\\'");
}

// ===== ADD TO CART =====
function addToCart(produs_id, nume) {
  fetch('api/cos.php?action=adauga', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ produs_id })
  })
    .then(r => r.json())
    .then(data => {
      if (data.success) {
        loadCartCount();
        showNotification(`"${nume}" adăugat în coș! 🛒`, 'success');
      } else {
        showNotification(data.message, 'error');
      }
    })
    .catch(() => showNotification('Eroare de rețea.', 'error'));
}