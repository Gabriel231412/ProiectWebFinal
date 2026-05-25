// ===== AUTH JS =====

document.addEventListener('DOMContentLoaded', () => {

  // LOGIN FORM
  const loginForm = document.getElementById('loginForm');
  if (loginForm) {
    loginForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const email = loginForm.querySelector('#email').value;
      const password = loginForm.querySelector('#password').value;

      if (!email || !password) {
        showNotification('Please fill in all fields.', 'error');
        return;
      }

      // Simulate login success
      showNotification(`Autentificat cu succes! Bun venit 👋`, 'success');
      console.log('[LOGIN] Success:', { email });
    });
  }

  // REGISTER FORM
  const registerForm = document.getElementById('registerForm');
  if (registerForm) {
    registerForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const name = registerForm.querySelector('#name').value;
      const email = registerForm.querySelector('#email').value;
      const password = registerForm.querySelector('#password').value;
      const confirm = registerForm.querySelector('#confirm').value;

      if (!name || !email || !password || !confirm) {
        showNotification('Please fill in all fields.', 'error');
        return;
      }

      if (password !== confirm) {
        showNotification('Passwords do not match.', 'error');
        return;
      }

      // Simulate registration success
      showNotification(`Cont creat cu succes! Bun venit, ${name}! 🎉`, 'success');
      console.log('[REGISTER] Success:', { name, email });
    });
  }

});
