// ===== SHARED JS =====

// Hamburger menu
const hamburger = document.querySelector('.hamburger');
const mobileNav = document.querySelector('.mobile-nav');

if (hamburger && mobileNav) {
  hamburger.addEventListener('click', () => {
    mobileNav.classList.toggle('open');
  });
  document.addEventListener('click', (e) => {
    if (!hamburger.contains(e.target) && !mobileNav.contains(e.target)) {
      mobileNav.classList.remove('open');
    }
  });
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

// ===== CART BADGE =====
function updateCartBadge(count) {
  const badge = document.querySelector('.cart-badge');
  if (badge) {
    badge.textContent = count;
    badge.style.display = count > 0 ? 'flex' : 'none';
  }
}

// La incarcare pagina actualizeaza badge-ul din DB
document.addEventListener('DOMContentLoaded', () => {
  fetch('api/cos.php')
    .then(r => r.json())
    .then(data => {
      if (data.success && data.items) {
        const total = data.items.reduce((s, i) => s + parseInt(i.cantitate), 0);
        updateCartBadge(total);
      }
    })
    .catch(() => {});
});
