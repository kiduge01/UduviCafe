<?php
require_once '../db.php';
require_once '../session.php';
requireLogin('../index.php');
requireAdmin('../index.php');

$pageTitle = 'Dashboard';

// ── Stats ────────────────────────────────────────────────────────
$totalOrders   = $conn->query("SELECT COUNT(*) c FROM orders")->fetch_assoc()['c'];
$todayOrders   = $conn->query("SELECT COUNT(*) c FROM orders WHERE DATE(created_at)=CURDATE()")->fetch_assoc()['c'];
$totalRevenue  = $conn->query("SELECT COALESCE(SUM(total),0) s FROM orders WHERE status!='cancelled'")->fetch_assoc()['s'];
$totalItems    = $conn->query("SELECT COUNT(*) c FROM menu_items WHERE available=1")->fetch_assoc()['c'];
$totalCustomers= $conn->query("SELECT COUNT(*) c FROM users WHERE role='client'")->fetch_assoc()['c'];
$pendingOrders = $conn->query("SELECT COUNT(*) c FROM orders WHERE status='pending'")->fetch_assoc()['c'];

// Recent orders
$recent = $conn->query("SELECT o.*, u.name AS client_name FROM orders o JOIN users u ON o.user_id=u.id ORDER BY o.created_at DESC LIMIT 8");

// Popular items
$popular = $conn->query("SELECT m.name, m.image_url, SUM(oi.quantity) AS sold
  FROM order_items oi JOIN menu_items m ON oi.menu_item_id=m.id
  GROUP BY oi.menu_item_id ORDER BY sold DESC LIMIT 5");

include '_nav.php';
?>

<style>
.stats-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(180px,1fr)); gap:1rem; margin-bottom:2rem; }
.stat-card {
  background:white; border-radius:14px;
  padding:1.2rem 1.3rem; border:1px solid var(--border);
  display:flex; flex-direction:column; gap:.4rem;
  transition:transform .2s, box-shadow .2s;
}
.stat-card:hover { transform:translateY(-3px); box-shadow:0 8px 20px rgba(0,0,0,0.08); }
.stat-icon {
  width:40px; height:40px; border-radius:10px;
  display:flex; align-items:center; justify-content:center;
  font-size:1rem; margin-bottom:.3rem;
}
.stat-icon.orange { background:#fef3c7; color:var(--amber); }
.stat-icon.green  { background:#dcfce7; color:var(--green); }
.stat-icon.blue   { background:#dbeafe; color:var(--blue); }
.stat-icon.red    { background:#fee2e2; color:var(--red); }
.stat-icon.purple { background:#f3e8ff; color:#7c3aed; }
.stat-icon.teal   { background:#ccfbf1; color:#0f766e; }
.stat-val { font-size:1.6rem; font-weight:800; font-family:'Playfair Display',serif; color:var(--brown); line-height:1; }
.stat-label { font-size:.78rem; color:var(--muted); font-weight:500; }

.dashboard-grid { display:grid; grid-template-columns:1fr 320px; gap:1.5rem; }
@media(max-width:1000px){ .dashboard-grid { grid-template-columns:1fr; } }

.popular-item { display:flex; align-items:center; gap:.8rem; padding:.6rem 0; border-bottom:1px solid var(--border); }
.popular-item:last-child { border-bottom:none; }
.pop-img { width:44px; height:44px; border-radius:8px; object-fit:cover; flex-shrink:0; }
.pop-name { flex:1; font-size:.88rem; font-weight:500; }
.pop-sold { font-size:.82rem; color:var(--amber); font-weight:700; }
</style>

<!-- Stats -->
<div class="stats-grid">
  <div class="stat-card">
    <div class="stat-icon orange"><i class="fas fa-receipt"></i></div>
    <div class="stat-val"><?= $totalOrders ?></div>
    <div class="stat-label">Total Orders</div>
  </div>
  <div class="stat-card">
    <div class="stat-icon blue"><i class="fas fa-calendar-day"></i></div>
    <div class="stat-val"><?= $todayOrders ?></div>
    <div class="stat-label">Today's Orders</div>
  </div>
  <div class="stat-card">
    <div class="stat-icon green"><i class="fas fa-dollar-sign"></i></div>
    <div class="stat-val">$<?= number_format($totalRevenue,0) ?></div>
    <div class="stat-label">Total Revenue</div>
  </div>
  <div class="stat-card">
    <div class="stat-icon red"><i class="fas fa-clock"></i></div>
    <div class="stat-val"><?= $pendingOrders ?></div>
    <div class="stat-label">Pending Orders</div>
  </div>
  <div class="stat-card">
    <div class="stat-icon purple"><i class="fas fa-users"></i></div>
    <div class="stat-val"><?= $totalCustomers ?></div>
    <div class="stat-label">Customers</div>
  </div>
  <div class="stat-card">
    <div class="stat-icon teal"><i class="fas fa-utensils"></i></div>
    <div class="stat-val"><?= $totalItems ?></div>
    <div class="stat-label">Active Items</div>
  </div>
</div>

<div class="dashboard-grid">
  <!-- Recent Orders -->
  <div class="card">
    <div class="card-header">
      <h3><i class="fas fa-receipt" style="color:var(--amber)"></i> Recent Orders</h3>
      <a href="orders.php" class="btn btn-outline btn-sm">View All</a>
    </div>
    <div style="overflow-x:auto">
      <table>
        <thead>
          <tr><th>#ID</th><th>Customer</th><th>Total</th><th>Status</th><th>Time</th><th></th></tr>
        </thead>
        <tbody>
          <?php while($r=$recent->fetch_assoc()): ?>
          <tr>
            <td><strong>#<?= $r['id'] ?></strong></td>
            <td><?= htmlspecialchars($r['client_name']) ?></td>
            <td style="color:var(--amber);font-weight:700">$<?= number_format($r['total'],2) ?></td>
            <td><span class="status-badge status-<?= $r['status'] ?>"><?= ucfirst($r['status']) ?></span></td>
            <td style="color:var(--muted);font-size:.8rem"><?= date('M j, g:i A', strtotime($r['created_at'])) ?></td>
            <td><a href="orders.php?id=<?= $r['id'] ?>" class="btn btn-outline btn-sm">View</a></td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Popular Items -->
  <div class="card">
    <div class="card-header">
      <h3><i class="fas fa-fire" style="color:var(--red)"></i> Popular Items</h3>
    </div>
    <div class="card-body">
      <?php if ($popular->num_rows === 0): ?>
      <p style="color:var(--muted);font-size:.88rem;text-align:center;padding:1rem">No order data yet.</p>
      <?php else: while($p=$popular->fetch_assoc()): ?>
      <div class="popular-item">
        <img class="pop-img" src="<?= htmlspecialchars($p['image_url']) ?>" alt="">
        <div class="pop-name"><?= htmlspecialchars($p['name']) ?></div>
        <div class="pop-sold"><i class="fas fa-bag-shopping"></i> <?= $p['sold'] ?></div>
      </div>
      <?php endwhile; endif; ?>
    </div>
  </div>
</div>

  </div><!-- page-content -->
</div><!-- main -->
</body>
</html>
