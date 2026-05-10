<?php
require_once '../db.php';
require_once '../session.php';
requireLogin('../index.php');
requireAdmin('../index.php');

$pageTitle = 'Customers';

$customers = $conn->query("SELECT u.*, COUNT(o.id) AS order_count, COALESCE(SUM(o.total),0) AS total_spent
  FROM users u LEFT JOIN orders o ON o.user_id=u.id
  WHERE u.role='client'
  GROUP BY u.id ORDER BY u.created_at DESC");

include '_nav.php';
?>
<style>
.avatar{width:36px;height:36px;border-radius:50%;background:var(--amber);color:white;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.9rem;flex-shrink:0;}
</style>
<div class="card">
  <div class="card-header"><h3><i class="fas fa-users" style="color:var(--amber)"></i> Customers (<?= $customers->num_rows ?>)</h3></div>
  <div style="overflow-x:auto">
    <table>
      <thead><tr><th></th><th>Name</th><th>Email</th><th>Phone</th><th>Orders</th><th>Spent</th><th>Joined</th></tr></thead>
      <tbody>
        <?php while($c=$customers->fetch_assoc()): ?>
        <tr>
          <td><div class="avatar"><?= strtoupper(substr($c['name'],0,1)) ?></div></td>
          <td><strong><?= htmlspecialchars($c['name']) ?></strong></td>
          <td style="color:var(--muted)"><?= htmlspecialchars($c['email']) ?></td>
          <td style="color:var(--muted)"><?= htmlspecialchars($c['phone'] ?: '–') ?></td>
          <td><strong><?= $c['order_count'] ?></strong></td>
          <td style="color:var(--amber);font-weight:700">$<?= number_format($c['total_spent'],2) ?></td>
          <td style="color:var(--muted);font-size:.82rem"><?= date('M j, Y', strtotime($c['created_at'])) ?></td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>
  </div>
</div>
</body>
</html>
