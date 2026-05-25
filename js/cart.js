// ===== CART JS - conectat la DB =====
let reducereProcent = 0;
document.addEventListener('DOMContentLoaded', () => {
  renderCart();

  // Checkout
  const checkoutBtn = document.querySelector('.btn-checkout');
if (checkoutBtn) {
  checkoutBtn.addEventListener('click', () => {
    const items = document.querySelectorAll('.cart-item');
    if (!items.length) {
      showNotification('Coșul tău este gol!', 'error');
      return;
    }

   fetch('api/comanda.php', {
  method: 'POST',
  headers: { 'Content-Type': 'application/json' },
  body: JSON.stringify({ reducere: reducereProcent })
})
      .then(r => r.json())
      .then(data => {
        if (data.success) {
          showNotification('Comandă plasată cu succes! Mulțumim 🎉', 'success');
          console.log('[CHECKOUT] Comanda #' + data.comanda_id + ' plasată. Total: ' + data.total + ' RON');
          setTimeout(() => renderCart(), 500);
          updateCartBadge(0);
        } else {
          showNotification(data.message, 'error');
        }
      })
      .catch(() => showNotification('Eroare de rețea.', 'error'));
  });
}

  // Coupon
  

const couponBtn = document.querySelector('.btn-coupon');
if (couponBtn) {
  couponBtn.addEventListener('click', () => {
    const input = document.querySelector('.coupon-input');
    const cod   = input?.value?.trim();
    if (!cod) { showNotification('Introdu un cod de reducere.', 'error'); return; }

    fetch('api/cupon.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ cod })
    })
      .then(r => r.json())
      .then(data => {
        if (data.success) {
          reducereProcent = data.procent;
          showNotification(data.message, 'success');
          recalculeazaTotals();
          input.disabled = true;
          couponBtn.disabled = true;
        } else {
          showNotification(data.message, 'error');
        }
      })
      .catch(() => showNotification('Eroare de rețea.', 'error'));
  });
}
});

// ===== RENDER CART =====
function renderCart() {
  const container = document.querySelector('.cart-items');
  if (!container) return;

  fetch('api/cos.php')
    .then(r => r.json())
    .then(data => {
      if (!data.success || !data.items.length) {
        container.innerHTML = `
          <div class="cart-empty">
            <div class="empty-icon">🛒</div>
            <h3>Coșul tău este gol</h3>
            <p>Adaugă produse pentru a continua.</p>
            <a href="products.php" class="btn btn-primary" style="margin-top:1rem;display:inline-flex;">Descoperă produsele</a>
          </div>`;
        updateTotals(0);
        updateCartBadge(0);
        return;
      }

      container.innerHTML = data.items.map(item => `
        <div class="cart-item" data-id="${item.id}">
          <div class="cart-item-img">
            ${item.imagine ? `<img src="${item.imagine}" alt="${item.nume}" />` : '📦'}
          </div>
          <div class="cart-item-info">
            <div class="cart-item-name">${item.nume}</div>
            <div class="cart-item-meta">${item.categorie}</div>
            <div class="qty-control">
              <button class="qty-btn minus" onclick="changeQty(${item.id}, ${item.cantitate}, -1)">−</button>
              <span class="qty-display">${item.cantitate}</span>
              <button class="qty-btn plus" onclick="changeQty(${item.id}, ${item.cantitate}, 1)">+</button>
            </div>
          </div>
          <div class="cart-item-right">
            <button class="remove-btn" onclick="removeItem(${item.id})">✕</button>
            <span class="cart-item-price">${(item.pret * item.cantitate).toFixed(2)} RON</span>
          </div>
        </div>
      `).join('');

      const subtotal = data.items.reduce((s, i) => s + i.pret * i.cantitate, 0);
      const totalQty = data.items.reduce((s, i) => s + parseInt(i.cantitate), 0);
      updateTotals(subtotal);
      updateCartBadge(totalQty);
    })
    .catch(() => showNotification('Eroare la încărcarea coșului.', 'error'));
}

// ===== CHANGE QTY =====
function changeQty(cos_id, current, delta) {
  const new_qty = parseInt(current) + delta;
  if (new_qty < 1) return;

  fetch('api/cos.php?action=cantitate', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ produs_id: cos_id, cantitate: new_qty })
  })
    .then(r => r.json())
    .then(data => {
      if (data.success) renderCart();
    });
}

// ===== REMOVE ITEM =====
function removeItem(cos_id) {
  fetch('api/cos.php?action=sterge', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ produs_id: cos_id })
  })
    .then(r => r.json())
    .then(data => {
      if (data.success) {
        renderCart();
        showNotification('Produs eliminat din coș.', 'success');
      }
    });
}

// ===== TOTALS =====
function updateTotals(subtotal) {
  const shipping  = subtotal > 0 ? 15 : 0;
  const reducere  = subtotal * (reducereProcent / 100);
  const total     = subtotal + shipping - reducere;

  const subtotalEl = document.getElementById('subtotal');
  const totalEl    = document.getElementById('total');
  const reducereEl = document.getElementById('reducere');
  const shippingEl = document.getElementById('shipping');

  if (subtotalEl) subtotalEl.textContent = subtotal.toFixed(2) + ' RON';
  if (shippingEl) shippingEl.textContent = shipping.toFixed(2) + ' RON';
  if (reducereEl) reducereEl.textContent = '– ' + reducere.toFixed(2) + ' RON';
  if (totalEl)    totalEl.textContent    = total.toFixed(2) + ' RON';
}

function recalculeazaTotals() {
  fetch('api/cos.php')
    .then(r => r.json())
    .then(data => {
      if (data.success) {
        const subtotal = data.items.reduce((s, i) => s + i.pret * i.cantitate, 0);
        updateTotals(subtotal);
      }
    });
}