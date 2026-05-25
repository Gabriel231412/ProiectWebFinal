// ===== HOME PAGE JS =====

document.addEventListener('DOMContentLoaded', () => {

  // Newsletter form
  const newsletterForm = document.querySelector('.newsletter-form');
  if (newsletterForm) {
    newsletterForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const email = newsletterForm.querySelector('input').value;
      if (email) {
        showNotification('Subscribed successfully! Welcome 🎉', 'success');
        newsletterForm.reset();
      }
    });
  }

  // Category pills active state
  const pills = document.querySelectorAll('.cat-pill');
  pills.forEach(pill => {
    pill.addEventListener('click', () => {
      pills.forEach(p => p.classList.remove('active'));
      pill.classList.add('active');
    });
  });

});
