<?php
require_once '../db.php';
require_once '../session.php';
requireLogin('../index.php');
if (isAdmin()) { header('Location: ../admin/dashboard.php'); exit; }

$pageTitle = 'My Orders';

$uid = $_SESSION['user_id'];
$orders = $conn->query("SELECT * FROM orders WHERE user_id=$uid ORDER BY created_at DESC");

include '_nav.php';
?>

<style>
.orders-header { margin-bottom:1.8rem; }
.orders-header h1 { font-family:'Playfair Display',serif; font-size:1.9rem; font-weight:700; }
.orders-header p { color:var(--muted); font-size:.92rem; margin-top:4px; }

.order-card {
  background:white; border-radius:16px;
  border:1px solid var(--border);
  margin-bottom:1.2rem;
  overflow:hidden;
  transition:box-shadow .2s;
}
.order-card:hover { box-shadow:0 6px 24px rgba(0,0,0,0.08); }

.order-head {
  display:flex; align-items:center; justify-content:space-between;
  padding:1.1rem 1.4rem;
  border-bottom:1px solid var(--border);
  flex-wrap:wrap; gap:.5rem;
}
.order-id { font-weight:700; color:var(--brown); font-size:1rem; }
.order-meta { display:flex; align-items:center; gap:1.2rem; flex-wrap:wrap; }
.order-date { font-size:.83rem; color:var(--muted); }
.order-total { font-weight:700; color:var(--amber); font-size:1.05rem; }

/* status badge */
.status-badge {
  padding:.3rem .85rem; border-radius:50px;
  font-size:.78rem; font-weight:600; text-transform:uppercase; letter-spacing:.5px;
}
.status-pending   { background:#fef9c3; color:#854d0e; }
.status-confirmed { background:#dbeafe; color:#1d4ed8; }
.status-preparing { background:#fce7f3; color:#9d174d; }
.status-ready     { background:#dcfce7; color:#166534; }
.status-delivered { background:#f0fdf4; color:#15803d; border:1px solid #bbf7d0; }
.status-cancelled { background:#fee2e2; color:#991b1b; }

/* order items */
.order-items { padding:1rem 1.4rem; }
.order-item-row {
  display:flex; align-items:center; gap:.8rem;
  padding:.5rem 0; border-bottom:1px solid #f3ede6;
}
.order-item-row:last-child { border-bottom:none; }
.oi-img { width:48px; height:48px; border-radius:8px; object-fit:cover; flex-shrink:0; }
.oi-name { flex:1; font-size:.9rem; font-weight:500; color:var(--brown); }
.oi-qty { font-size:.83rem; color:var(--muted); }
.oi-price { font-weight:600; color:var(--amber); font-size:.9rem; }

/* timeline */
.status-timeline {
  display:flex; gap:0; padding:1rem 1.4rem;
  background:var(--cream); overflow-x:auto;
}
.tl-step {
  flex:1; text-align:center; position:relative;
  min-width:80px;
}
.tl-step::before {
  content:''; position:absolute;
  top:14px; left:50%; right:-50%;
  height:2px; background:var(--border); z-index:0;
}
.tl-step:last-child::before { display:none; }
.tl-dot {
  width:28px; height:28px; border-radius:50%;
  background:var(--border); border:2px solid white;
  display:flex; align-items:center; justify-content:center;
  margin:0 auto 6px;
  font-size:.75rem; color:white; position:relative; z-index:1;
}
.tl-dot.done { background:var(--green); }
.tl-dot.active { background:var(--amber); box-shadow:0 0 0 4px rgba(217,119,6,0.2); }
.tl-label { font-size:.7rem; color:var(--muted); white-space:nowrap; }
.tl-step.done .tl-label, .tl-step.active .tl-label { color:var(--brown); font-weight:500; }

.delivery-info { padding:.8rem 1.4rem; font-size:.85rem; color:var(--muted); border-top:1px solid var(--border); }
.delivery-info i { color:var(--amber); margin-right:5px; }

.no-orders { text-align:center; padding:5rem 2rem; }
.no-orders i { font-size:3.5rem; color:var(--border); margin-bottom:1rem; display:block; }
.no-orders h3 { font-family:'Playfair Display',serif; color:var(--brown); margin-bottom:.5rem; }
.no-orders p { color:var(--muted); }
</style>

<div class="page-wrap">
  <div class="orders-header">
    <h1><i class="fas fa-receipt" style="color:var(--amber)"></i> My Orders</h1>
    <p>Track all your UduviCafe orders in real time.</p>
  </div>

  <?php
  $steps = ['pending','confirmed','preparing','ready','delivered'];
  $stepIcons = ['clock','check','fire','bell','house'];

  if ($orders->num_rows === 0): ?>
  <div class="no-orders">
    <i class="fas fa-bag-shopping"></i>
    <h3>No orders yet</h3>
    <p>Place your first order and it'll show up here!</p>
    <a href="menu.php" class="btn btn-primary" style="margin-top:1.2rem">
      <i class="fas fa-utensils"></i> Start Ordering
    </a>
  </div>
  <?php else: while($order = $orders->fetch_assoc()):
    $ois = $conn->query("SELECT oi.*, m.name, m.image_url FROM order_items oi JOIN menu_items m ON oi.menu_item_id=m.id WHERE oi.order_id={$order['id']}");
    $statusIdx = array_search($order['status'], $steps);
  ?>
  <div class="order-card">
    <div class="order-head">
      <div>
        <div class="order-id"><i class="fas fa-hashtag" style="color:var(--amber)"></i> Order #<?= $order['id'] ?></div>
        <div class="order-date"><i class="fas fa-calendar"></i> <?= date('D, M j Y · g:i A', strtotime($order['created_at'])) ?></div>
      </div>
      <div class="order-meta">
        <span class="order-total">$<?= number_format($order['total'],2) ?></span>
        <span class="status-badge status-<?= $order['status'] ?>"><?= ucfirst($order['status']) ?></span>
      </div>
    </div>

    <?php if ($order['status'] !== 'cancelled'): ?>
    <!-- Timeline -->
    <div class="status-timeline">
      <?php foreach($steps as $i => $step): 
        $cls = '';
        if ($statusIdx !== false) {
          if ($i < $statusIdx) $cls = 'done';
          elseif ($i === $statusIdx) $cls = 'active';
        }
      ?>
      <div class="tl-step <?= $cls ?>">
        <div class="tl-dot <?= $cls ?>">
          <i class="fas fa-<?= $stepIcons[$i] ?>" style="font-size:.6rem"></i>
        </div>
        <div class="tl-label"><?= ucfirst($step) ?></div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <!-- Items -->
    <div class="order-items">
      <?php while($oi = $ois->fetch_assoc()): ?>
      <div class="order-item-row">
        <img class="oi-img" src="<?= htmlspecialchars($oi['image_url']) ?>" alt="">
        <div class="oi-name"><?= htmlspecialchars($oi['name']) ?></div>
        <div class="oi-qty">×<?= $oi['quantity'] ?></div>
        <div class="oi-price">$<?= number_format($oi['unit_price']*$oi['quantity'],2) ?></div>
      </div>
      <?php endwhile; ?>
    </div>

    <div class="delivery-info">
      <i class="fas fa-location-dot"></i>
      <?= htmlspecialchars($order['delivery_address'] ?: 'No address provided') ?>
      <?php if ($order['notes']): ?>
       &nbsp;·&nbsp; <i class="fas fa-note-sticky"></i> <?= htmlspecialchars($order['notes']) ?>
      <?php endif; ?>
    </div>
  </div>
  <?php endwhile; endif; ?>
</div>

</body>
</html>
