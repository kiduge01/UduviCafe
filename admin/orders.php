<?php
require_once '../db.php';
require_once '../session.php';
requireLogin('../index.php');
requireAdmin('../index.php');

$pageTitle = 'Orders';

// ── Update status ─────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $id     = (int)$_POST['order_id'];
    $status = $conn->real_escape_string($_POST['status']);
    $allowed = ['pending','confirmed','preparing','ready','delivered','cancelled'];
    if (in_array($status, $allowed)) {
        $conn->query("UPDATE orders SET status='$status' WHERE id=$id");
        flash("Order #$id status updated to $status.");
    }
    header('Location: orders.php');
    exit;
}

// ── Detail view ──────────────────────────────────────────────────
$detailOrder = null;
if (isset($_GET['id'])) {
    $detailOrder = $conn->query("SELECT o.*, u.name AS client_name, u.email, u.phone FROM orders o JOIN users u ON o.user_id=u.id WHERE o.id=" . (int)$_GET['id'])->fetch_assoc();
}

// ── List ─────────────────────────────────────────────────────────
$filterStatus = $_GET['status'] ?? '';
$where = $filterStatus ? "WHERE o.status='$filterStatus'" : '';
$orders = $conn->query("SELECT o.*, u.name AS client_name FROM orders o JOIN users u ON o.user_id=u.id $where ORDER BY o.created_at DESC");

include '_nav.php';
?>

<style>
.filter-bar { display:flex; gap:.5rem; flex-wrap:wrap; margin-bottom:1.5rem; }
.filter-btn {
  padding:.4rem .9rem; border-radius:50px; text-decoration:none;
  font-size:.82rem; font-weight:500; border:1.5px solid var(--border);
  color:var(--muted); transition:all .2s;
}
.filter-btn:hover, .filter-btn.active { background:var(--amber); border-color:var(--amber); color:white; }
.detail-panel {
  background:white; border-radius:14px; border:1px solid var(--border);
  padding:1.5rem; margin-bottom:1.5rem;
}
.detail-header { display:flex; align-items:flex-start; justify-content:space-between; flex-wrap:wrap; gap:1rem; margin-bottom:1.2rem; }
.detail-header h3 { font-family:'Playfair Display',serif; font-size:1.3rem; }
.info-row { display:flex; gap:.5rem; font-size:.88rem; margin-bottom:.4rem; color:var(--muted); }
.info-row i { color:var(--amber); width:16px; }
.info-row span { color:var(--brown); font-weight:500; }
.status-form { display:flex; gap:.6rem; align-items:center; flex-wrap:wrap; margin-top:1rem; }
.status-form select {
  padding:.45rem .8rem; border:1.5px solid var(--border); border-radius:9px;
  font-family:'DM Sans',sans-serif; font-size:.88rem; color:var(--brown); outline:none;
}
.status-form select:focus { border-color:var(--amber); }
.di-table th { background:#fef6ec; }
.di-img { width:38px; height:38px; border-radius:6px; object-fit:cover; }
.page-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:1.2rem; }
.page-header h2 { font-family:'Playfair Display',serif; font-size:1.4rem; }
</style>

<!-- Order Detail -->
<?php if ($detailOrder): ?>
<div class="detail-panel">
  <div class="detail-header">
    <div>
      <h3>Order #<?= $detailOrder['id'] ?> &nbsp;<span class="status-badge status-<?= $detailOrder['status'] ?>"><?= ucfirst($detailOrder['status']) ?></span></h3>
      <div class="info-row" style="margin-top:.6rem"><i class="fas fa-user"></i><span><?= htmlspecialchars($detailOrder['client_name']) ?></span></div>
      <div class="info-row"><i class="fas fa-envelope"></i><span><?= htmlspecialchars($detailOrder['email']) ?></span></div>
      <?php if($detailOrder['phone']): ?><div class="info-row"><i class="fas fa-phone"></i><span><?= htmlspecialchars($detailOrder['phone']) ?></span></div><?php endif; ?>
      <div class="info-row"><i class="fas fa-location-dot"></i><span><?= htmlspecialchars($detailOrder['delivery_address']) ?></span></div>
      <?php if($detailOrder['notes']): ?><div class="info-row"><i class="fas fa-note-sticky"></i><span><?= htmlspecialchars($detailOrder['notes']) ?></span></div><?php endif; ?>
      <div class="info-row"><i class="fas fa-calendar"></i><span><?= date('D M j Y, g:i A', strtotime($detailOrder['created_at'])) ?></span></div>
    </div>
    <div>
      <div style="font-size:1.5rem;font-weight:800;color:var(--amber)">$<?= number_format($detailOrder['total'],2) ?></div>
      <form method="POST" class="status-form">
        <input type="hidden" name="order_id" value="<?= $detailOrder['id'] ?>">
        <select name="status">
          <?php foreach(['pending','confirmed','preparing','ready','delivered','cancelled'] as $s): ?>
          <option value="<?= $s ?>" <?= $detailOrder['status']===$s?'selected':'' ?>><?= ucfirst($s) ?></option>
          <?php endforeach; ?>
        </select>
        <button type="submit" name="update_status" class="btn btn-primary btn-sm">Update</button>
      </form>
    </div>
  </div>
  <?php
  $ois = $conn->query("SELECT oi.*, m.name, m.image_url FROM order_items oi JOIN menu_items m ON oi.menu_item_id=m.id WHERE oi.order_id={$detailOrder['id']}");
  ?>
  <table class="di-table">
    <thead><tr><th>Item</th><th>Name</th><th>Qty</th><th>Unit Price</th><th>Subtotal</th></tr></thead>
    <tbody>
      <?php while($oi=$ois->fetch_assoc()): ?>
      <tr>
        <td><img class="di-img" src="<?= htmlspecialchars($oi['image_url']) ?>" alt=""></td>
        <td><?= htmlspecialchars($oi['name']) ?></td>
        <td>×<?= $oi['quantity'] ?></td>
        <td>$<?= number_format($oi['unit_price'],2) ?></td>
        <td style="font-weight:700;color:var(--amber)">$<?= number_format($oi['unit_price']*$oi['quantity'],2) ?></td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
  <div style="text-align:right;margin-top:.8rem">
    <a href="orders.php" class="btn btn-outline btn-sm"><i class="fas fa-arrow-left"></i> Back to list</a>
  </div>
</div>
<?php endif; ?>

<!-- Filter -->
<div class="filter-bar">
  <?php foreach(['' => 'All', 'pending'=>'Pending','confirmed'=>'Confirmed','preparing'=>'Preparing','ready'=>'Ready','delivered'=>'Delivered','cancelled'=>'Cancelled'] as $v=>$l): ?>
  <a href="orders.php?status=<?= $v ?>" class="filter-btn <?= $filterStatus===$v?'active':'' ?>"><?= $l ?></a>
  <?php endforeach; ?>
</div>

<div class="card">
  <div style="overflow-x:auto">
    <table>
      <thead>
        <tr><th>#</th><th>Customer</th><th>Total</th><th>Status</th><th>Date</th><th>Actions</th></tr>
      </thead>
      <tbody>
        <?php if($orders->num_rows===0): ?>
        <tr><td colspan="6" style="text-align:center;padding:2rem;color:var(--muted)">No orders found.</td></tr>
        <?php else: while($o=$orders->fetch_assoc()): ?>
        <tr>
          <td><strong>#<?= $o['id'] ?></strong></td>
          <td><?= htmlspecialchars($o['client_name']) ?></td>
          <td style="color:var(--amber);font-weight:700">$<?= number_format($o['total'],2) ?></td>
          <td><span class="status-badge status-<?= $o['status'] ?>"><?= ucfirst($o['status']) ?></span></td>
          <td style="color:var(--muted);font-size:.82rem"><?= date('M j, g:i A', strtotime($o['created_at'])) ?></td>
          <td style="display:flex;gap:.4rem;flex-wrap:wrap">
            <a href="orders.php?id=<?= $o['id'] ?>" class="btn btn-outline btn-sm"><i class="fas fa-eye"></i></a>
            <form method="POST" style="display:inline">
              <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
              <input type="hidden" name="status" value="<?php
                $next=['pending'=>'confirmed','confirmed'=>'preparing','preparing'=>'ready','ready'=>'delivered'];
                echo $next[$o['status']] ?? $o['status'];
              ?>">
              <?php if(isset($next[$o['status']])): ?>
              <button type="submit" name="update_status" class="btn btn-success btn-sm">
                <i class="fas fa-arrow-right"></i> <?= ucfirst($next[$o['status']]) ?>
              </button>
              <?php endif; ?>
            </form>
          </td>
        </tr>
        <?php endwhile; endif; ?>
      </tbody>
    </table>
  </div>
</div>

  </div>
</div>
</body>
</html>
