<?php
require_once '../db.php';
require_once '../session.php';
requireLogin('../index.php');
if (isAdmin()) { header('Location: ../admin/dashboard.php'); exit; }

$pageTitle = 'My Cart';

// ── Cart actions ─────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'update') {
        $id  = (int)$_POST['item_id'];
        $qty = (int)$_POST['qty'];
        if ($qty <= 0) {
            unset($_SESSION['cart'][$id]);
        } else {
            if (isset($_SESSION['cart'][$id])) $_SESSION['cart'][$id]['qty'] = $qty;
        }
    }
    if ($action === 'remove') {
        $id = (int)$_POST['item_id'];
        unset($_SESSION['cart'][$id]);
        flash('Item removed from cart.', 'info');
    }
    if ($action === 'clear') {
        $_SESSION['cart'] = [];
        flash('Cart cleared.', 'info');
    }
    if ($action === 'checkout') {
        $cart    = $_SESSION['cart'] ?? [];
        $address = trim($_POST['delivery_address'] ?? '');
        $notes   = trim($_POST['notes'] ?? '');

        if (empty($cart)) {
            flash('Your cart is empty!', 'error');
        } elseif (empty($address)) {
            flash('Please enter a delivery address.', 'error');
        } else {
            $total = 0;
            foreach ($cart as $it) $total += $it['price'] * $it['qty'];

            $uid = $_SESSION['user_id'];
            $stmt = $conn->prepare("INSERT INTO orders (user_id, total, delivery_address, notes) VALUES (?,?,?,?)");
            $stmt->bind_param('idss', $uid, $total, $address, $notes);
            $stmt->execute();
            $orderId = $conn->insert_id;

            foreach ($cart as $itemId => $it) {
                $s = $conn->prepare("INSERT INTO order_items (order_id, menu_item_id, quantity, unit_price) VALUES (?,?,?,?)");
                $s->bind_param('iiid', $orderId, $itemId, $it['qty'], $it['price']);
                $s->execute();
            }
            $_SESSION['cart'] = [];
            flash("Order #$orderId placed successfully! 🎉");
            header('Location: orders.php');
            exit;
        }
    }
    header('Location: cart.php');
    exit;
}

$cart  = $_SESSION['cart'] ?? [];
$total = 0;
foreach ($cart as $it) $total += $it['price'] * $it['qty'];

$delivery = 2.50;
$grandTotal = $total + ($total > 0 ? $delivery : 0);

// Fetch user address
$u = $conn->query("SELECT address, phone FROM users WHERE id=" . $_SESSION['user_id'])->fetch_assoc();

include '_nav.php';
?>

<style>
.cart-layout { display:grid; grid-template-columns:1fr 360px; gap:2rem; }
@media(max-width:900px){ .cart-layout { grid-template-columns:1fr; } }

.cart-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:1.5rem; }
.cart-header h1 { font-family:'Playfair Display',serif; font-size:1.8rem; font-weight:700; }

.cart-items { background:white; border-radius:16px; border:1px solid var(--border); overflow:hidden; }
.cart-item { display:flex; gap:1rem; padding:1.1rem 1.3rem; border-bottom:1px solid var(--border); align-items:center; }
.cart-item:last-child { border-bottom:none; }
.item-img { width:70px; height:70px; border-radius:10px; object-fit:cover; flex-shrink:0; }
.item-info { flex:1; }
.item-name { font-weight:600; font-size:.95rem; color:var(--brown); }
.item-price { color:var(--muted); font-size:.85rem; margin-top:2px; }
.qty-controls { display:flex; align-items:center; gap:8px; }
.qty-btn {
  width:28px; height:28px; border:1.5px solid var(--border);
  border-radius:6px; background:var(--cream); cursor:pointer;
  font-size:.9rem; display:flex; align-items:center; justify-content:center;
  transition:all .15s;
}
.qty-btn:hover { border-color:var(--amber); color:var(--amber); }
.qty-num { font-weight:600; min-width:24px; text-align:center; }
.item-total { font-weight:700; color:var(--amber); min-width:60px; text-align:right; }
.remove-btn { background:none; border:none; cursor:pointer; color:var(--muted); padding:4px; font-size:.9rem; transition:color .15s; }
.remove-btn:hover { color:var(--red); }

.empty-cart { text-align:center; padding:4rem 2rem; }
.empty-cart i { font-size:3.5rem; color:var(--border); margin-bottom:1rem; display:block; }
.empty-cart h3 { font-family:'Playfair Display',serif; color:var(--brown); margin-bottom:.5rem; }
.empty-cart p { color:var(--muted); font-size:.9rem; }

/* summary panel */
.summary-card {
  background:white; border-radius:16px;
  border:1px solid var(--border); padding:1.5rem;
  position:sticky; top:80px;
}
.summary-card h2 { font-family:'Playfair Display',serif; font-size:1.3rem; margin-bottom:1.3rem; }
.summary-row { display:flex; justify-content:space-between; font-size:.9rem; margin-bottom:.6rem; color:var(--muted); }
.summary-row.total { font-weight:700; font-size:1.1rem; color:var(--brown); border-top:1.5px solid var(--border); padding-top:.8rem; margin-top:.8rem; }
.form-field { margin-top:1rem; }
.form-field label { display:block; font-size:.82rem; font-weight:500; color:var(--brown); margin-bottom:5px; }
.form-field textarea, .form-field input {
  width:100%; padding:.65rem .85rem;
  border:1.5px solid var(--border); border-radius:9px;
  font-family:'DM Sans',sans-serif; font-size:.88rem; color:var(--brown);
  outline:none; resize:vertical;
  transition:border-color .2s;
}
.form-field textarea:focus, .form-field input:focus { border-color:var(--amber); }
.checkout-btn {
  width:100%; padding:.85rem;
  background:linear-gradient(135deg,var(--amber),#b45309);
  color:white; border:none; border-radius:12px;
  font-family:'DM Sans',sans-serif; font-size:1rem; font-weight:500;
  cursor:pointer; margin-top:1.2rem; transition:all .2s;
  display:flex; align-items:center; justify-content:center; gap:8px;
}
.checkout-btn:hover { transform:translateY(-2px); box-shadow:0 6px 18px rgba(217,119,6,0.4); }
.checkout-btn:disabled { opacity:.5; cursor:not-allowed; transform:none; box-shadow:none; }
.delivery-note { font-size:.78rem; color:var(--muted); text-align:center; margin-top:.6rem; }
</style>

<div class="page-wrap">
  <div class="cart-header">
    <h1><i class="fas fa-shopping-bag" style="color:var(--amber)"></i> Your Cart</h1>
    <?php if (!empty($cart)): ?>
    <form method="POST">
      <input type="hidden" name="action" value="clear">
      <button class="btn btn-outline btn-sm" onclick="return confirm('Clear cart?')">
        <i class="fas fa-trash"></i> Clear All
      </button>
    </form>
    <?php endif; ?>
  </div>

  <?php if (empty($cart)): ?>
  <div class="empty-cart">
    <i class="fas fa-shopping-basket"></i>
    <h3>Your cart is empty</h3>
    <p>Browse our menu and add something delicious!</p>
    <a href="menu.php" class="btn btn-primary" style="margin-top:1.2rem">
      <i class="fas fa-utensils"></i> Browse Menu
    </a>
  </div>
  <?php else: ?>
  <form method="POST" id="cartForm">
    <div class="cart-layout">
      <!-- Items -->
      <div>
        <div class="cart-items">
          <?php foreach($cart as $itemId => $it): ?>
          <div class="cart-item" id="row-<?= $itemId ?>">
            <?php
            $imgRow = $conn->query("SELECT image_url FROM menu_items WHERE id=$itemId");
            $imgData = $imgRow ? $imgRow->fetch_assoc() : null;
            $imgUrl  = $imgData['image_url'] ?? 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=200&q=60';
            ?>
            <img class="item-img" src="<?= htmlspecialchars($imgUrl) ?>" alt="">
            <div class="item-info">
              <div class="item-name"><?= htmlspecialchars($it['name']) ?></div>
              <div class="item-price">$<?= number_format($it['price'],2) ?> each</div>
            </div>
            <div class="qty-controls">
              <button type="button" class="qty-btn" onclick="changeQty(<?= $itemId ?>, -1)">−</button>
              <span class="qty-num" id="qty-<?= $itemId ?>"><?= $it['qty'] ?></span>
              <button type="button" class="qty-btn" onclick="changeQty(<?= $itemId ?>, 1)">+</button>
            </div>
            <div class="item-total" id="sub-<?= $itemId ?>">$<?= number_format($it['price']*$it['qty'],2) ?></div>
            <form method="POST" style="display:inline">
              <input type="hidden" name="action" value="remove">
              <input type="hidden" name="item_id" value="<?= $itemId ?>">
              <button type="submit" class="remove-btn" title="Remove">
                <i class="fas fa-times"></i>
              </button>
            </form>
          </div>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Summary -->
      <div>
        <div class="summary-card">
          <h2>Order Summary</h2>
          <div class="summary-row"><span>Subtotal</span><span>$<?= number_format($total,2) ?></span></div>
          <div class="summary-row"><span>Delivery fee</span><span>$<?= number_format($delivery,2) ?></span></div>
          <div class="summary-row total"><span>Total</span><span>$<?= number_format($grandTotal,2) ?></span></div>

          <input type="hidden" name="action" value="checkout">
          <div class="form-field">
            <label><i class="fas fa-location-dot" style="color:var(--amber)"></i> Delivery Address *</label>
            <textarea name="delivery_address" rows="2" placeholder="e.g. 12 Samora Ave, Dar es Salaam" required><?= htmlspecialchars($u['address'] ?? '') ?></textarea>
          </div>
          <div class="form-field">
            <label><i class="fas fa-note-sticky" style="color:var(--amber)"></i> Special Instructions</label>
            <textarea name="notes" rows="2" placeholder="Allergies, extra sauce, ring doorbell…"></textarea>
          </div>
          <button type="submit" class="checkout-btn">
            <i class="fas fa-check-circle"></i> Place Order · $<?= number_format($grandTotal,2) ?>
          </button>
          <p class="delivery-note"><i class="fas fa-clock"></i> Estimated delivery 30–45 mins</p>
        </div>
      </div>
    </div>
  </form>
  <?php endif; ?>
</div>

<script>
const prices = <?= json_encode(array_map(fn($v)=>$v['price'], $cart)) ?>;

function changeQty(id, delta) {
  const el  = document.getElementById('qty-' + id);
  let qty   = parseInt(el.textContent) + delta;
  if (qty < 1) qty = 1;
  el.textContent = qty;
  const sub = document.getElementById('sub-' + id);
  if (sub && prices[id]) {
    sub.textContent = '$' + (prices[id] * qty).toFixed(2);
  }
  // Submit update quietly
  const f = document.createElement('form');
  f.method = 'POST'; f.style.display = 'none';
  f.innerHTML = `<input name="action" value="update"><input name="item_id" value="${id}"><input name="qty" value="${qty}">`;
  document.body.appendChild(f);
  f.submit();
}
</script>

</body>
</html>
