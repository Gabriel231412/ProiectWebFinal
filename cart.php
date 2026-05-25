<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="ro">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Coșul meu – Gavel</title>
  <link rel="stylesheet" href="css/style.css" />
</head>
<body>

  <?php include 'includes/navbar.php'; ?>

  <div class="page-header">
    <h1>Coșul meu</h1>
    <p>Verifică produsele alese și finalizează comanda</p>
  </div>

  <div class="cart-layout">

    <div>
      <div class="cart-items">

        

      </div>

      <div style="background:var(--white);border-radius:var(--radius);box-shadow:var(--shadow);padding:1.25rem;margin-top:1rem;display:flex;gap:0.75rem;">
        <input class="coupon-input" type="text" placeholder="Cod de reducere" style="flex:1;padding:0.65rem 1rem;border:1.5px solid var(--light-gray);border-radius:var(--radius);font-family:var(--font-body);font-size:0.9rem;outline:none;" />
        <button class="btn btn-outline btn-coupon" style="white-space:nowrap;">Aplică</button>
      </div>

      <div style="margin-top:1.25rem;">
        <a href="products.php" class="btn btn-outline">← Continuă cumpărăturile</a>
      </div>
    </div>

    <div class="cart-summary">
      <h3>Sumar comandă</h3>
      <div class="summary-row"><span>Subtotal</span><span id="subtotal"></span></div>
      <div class="summary-row"><span>Transport</span><span id="shipping">15.00 RON</span></div>
      <div class="summary-row"><span>Reducere</span><span id="reducere">'0.00 RON</span></div>
      <div class="summary-row total"><span>Total</span><span id="total"></span></div>

      <button class="btn btn-accent btn-checkout" style="width:100%;margin-top:1rem;padding:0.9rem;">
        Finalizează comanda →
      </button>

      <?php if (!isset($_SESSION['user_id'])): ?>
        <div style="margin-top:1rem;text-align:center;">
          <a href="login.php" style="font-size:0.85rem;color:var(--gray);">
            Ai deja cont? <span style="color:var(--accent);">Autentifică-te</span>
          </a>
        </div>
      <?php endif; ?>

      <div style="margin-top:1.5rem;padding-top:1.25rem;border-top:1px solid var(--light-gray);display:flex;flex-direction:column;gap:0.5rem;">
        <div style="display:flex;align-items:center;gap:0.5rem;font-size:0.82rem;color:var(--gray);">🔒 <span>Plată securizată SSL</span></div>
        <div style="display:flex;align-items:center;gap:0.5rem;font-size:0.82rem;color:var(--gray);">🔄 <span>Retur gratuit în 30 zile</span></div>
        <div style="display:flex;align-items:center;gap:0.5rem;font-size:0.82rem;color:var(--gray);">🚚 <span>Livrare în 1-3 zile lucrătoare</span></div>
      </div>

      <div style="margin-top:1.25rem;display:flex;gap:0.5rem;flex-wrap:wrap;">
        <span style="background:var(--bg);border:1px solid var(--light-gray);border-radius:4px;padding:0.3rem 0.6rem;font-size:0.75rem;color:var(--gray);">💳 Visa</span>
        <span style="background:var(--bg);border:1px solid var(--light-gray);border-radius:4px;padding:0.3rem 0.6rem;font-size:0.75rem;color:var(--gray);">💳 Mastercard</span>
        <span style="background:var(--bg);border:1px solid var(--light-gray);border-radius:4px;padding:0.3rem 0.6rem;font-size:0.75rem;color:var(--gray);">🏦 Transfer</span>
        <span style="background:var(--bg);border:1px solid var(--light-gray);border-radius:4px;padding:0.3rem 0.6rem;font-size:0.75rem;color:var(--gray);">💵 Ramburs</span>
      </div>
    </div>

  </div>

  <?php include 'includes/footer.php'; ?>

  <script src="js/main.js"></script>
  <script src="js/cart.js"></script>
</body>
</html>
