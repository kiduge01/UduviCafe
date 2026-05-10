<?php
require_once '../db.php';
require_once '../session.php';
requireLogin('../index.php');
requireAdmin('../index.php');

$pageTitle = 'Menu Items';

// ── Actions ──────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add' || $action === 'edit') {
        $name   = trim($_POST['name']);
        $desc   = trim($_POST['description']);
        $price  = (float)$_POST['price'];
        $cat    = (int)$_POST['category_id'];
        $img    = trim($_POST['image_url']);
        $avail  = isset($_POST['available']) ? 1 : 0;

        if ($action === 'add') {
            $s = $conn->prepare("INSERT INTO menu_items (name, description, price, category_id, image_url, available) VALUES (?,?,?,?,?,?)");
            $s->bind_param('ssdisi', $name, $desc, $price, $cat, $img, $avail);
            $s->execute();
            flash('Menu item added!');
        } else {
            $id = (int)$_POST['item_id'];
            $s  = $conn->prepare("UPDATE menu_items SET name=?, description=?, price=?, category_id=?, image_url=?, available=? WHERE id=?");
            $s->bind_param('ssdisii', $name, $desc, $price, $cat, $img, $avail, $id);
            $s->execute();
            flash('Menu item updated!');
        }
    }
    if ($action === 'delete') {
        $id = (int)$_POST['item_id'];
        $conn->query("DELETE FROM menu_items WHERE id=$id");
        flash('Item deleted.', 'info');
    }
    if ($action === 'toggle') {
        $id = (int)$_POST['item_id'];
        $conn->query("UPDATE menu_items SET available = NOT available WHERE id=$id");
        flash('Availability toggled.', 'info');
    }
    header('Location: menu.php');
    exit;
}

$items = $conn->query("SELECT m.*, c.name AS cat_name FROM menu_items m LEFT JOIN categories c ON m.category_id=c.id ORDER BY c.name, m.name");
$cats  = $conn->query("SELECT * FROM categories ORDER BY name");

// Edit pre-fill
$editItem = null;
if (isset($_GET['edit'])) {
    $editItem = $conn->query("SELECT * FROM menu_items WHERE id=" . (int)$_GET['edit'])->fetch_assoc();
}

include '_nav.php';
?>

<style>
.layout { display:grid; grid-template-columns:1fr 340px; gap:1.5rem; align-items:start; }
@media(max-width:1000px){ .layout { grid-template-columns:1fr; } }
.form-group { margin-bottom:1rem; }
.form-group label { display:block; font-size:.82rem; font-weight:500; color:var(--brown); margin-bottom:5px; }
.form-group input, .form-group select, .form-group textarea {
  width:100%; padding:.6rem .85rem;
  border:1.5px solid var(--border); border-radius:9px;
  font-family:'DM Sans',sans-serif; font-size:.88rem; color:var(--brown);
  outline:none; transition:border-color .2s;
}
.form-group input:focus, .form-group select:focus, .form-group textarea:focus { border-color:var(--amber); }
.toggle-avail {
  display:inline-flex; align-items:center; gap:6px;
  font-size:.82rem; cursor:pointer; color:var(--muted);
}
.item-img-thumb { width:44px; height:44px; border-radius:8px; object-fit:cover; }
.avail-badge { font-size:.75rem; padding:.2rem .6rem; border-radius:50px; font-weight:600; }
.avail-yes { background:#dcfce7; color:var(--green); }
.avail-no  { background:#fee2e2; color:var(--red); }
</style>

<div class="layout">
  <!-- Table -->
  <div class="card">
    <div class="card-header"><h3><i class="fas fa-utensils" style="color:var(--amber)"></i> Menu Items (<?= $items->num_rows ?>)</h3></div>
    <div style="overflow-x:auto">
      <table>
        <thead><tr><th></th><th>Name</th><th>Category</th><th>Price</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
          <?php while($it=$items->fetch_assoc()): ?>
          <tr>
            <td><img class="item-img-thumb" src="<?= htmlspecialchars($it['image_url'] ?: 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=80') ?>" alt=""></td>
            <td>
              <strong><?= htmlspecialchars($it['name']) ?></strong><br>
              <span style="font-size:.78rem;color:var(--muted)"><?= htmlspecialchars(substr($it['description'],0,50)) ?>…</span>
            </td>
            <td style="color:var(--muted);font-size:.85rem"><?= htmlspecialchars($it['cat_name'] ?? '–') ?></td>
            <td style="font-weight:700;color:var(--amber)">$<?= number_format($it['price'],2) ?></td>
            <td><span class="avail-badge <?= $it['available']?'avail-yes':'avail-no' ?>"><?= $it['available']?'Active':'Off' ?></span></td>
            <td style="display:flex;gap:.35rem;flex-wrap:wrap">
              <a href="menu.php?edit=<?= $it['id'] ?>" class="btn btn-outline btn-sm"><i class="fas fa-pen"></i></a>
              <form method="POST" style="display:inline">
                <input type="hidden" name="action" value="toggle">
                <input type="hidden" name="item_id" value="<?= $it['id'] ?>">
                <button class="btn btn-outline btn-sm" title="Toggle"><i class="fas fa-power-off"></i></button>
              </form>
              <form method="POST" style="display:inline" onsubmit="return confirm('Delete this item?')">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="item_id" value="<?= $it['id'] ?>">
                <button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
              </form>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Add/Edit Form -->
  <div class="card">
    <div class="card-header"><h3><?= $editItem ? '<i class="fas fa-pen" style="color:var(--amber)"></i> Edit Item' : '<i class="fas fa-plus" style="color:var(--amber)"></i> Add Item' ?></h3></div>
    <div class="card-body">
      <form method="POST">
        <input type="hidden" name="action" value="<?= $editItem ? 'edit' : 'add' ?>">
        <?php if($editItem): ?>
        <input type="hidden" name="item_id" value="<?= $editItem['id'] ?>">
        <?php endif; ?>
        <div class="form-group">
          <label>Item Name</label>
          <input type="text" name="name" value="<?= htmlspecialchars($editItem['name'] ?? '') ?>" required>
        </div>
        <div class="form-group">
          <label>Category</label>
          <select name="category_id">
            <option value="">— Select —</option>
            <?php $cats->data_seek(0); while($c=$cats->fetch_assoc()): ?>
            <option value="<?= $c['id'] ?>" <?= ($editItem['category_id']??'')==$c['id']?'selected':'' ?>>
              <?= $c['icon'] ?> <?= htmlspecialchars($c['name']) ?>
            </option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="form-group">
          <label>Price ($)</label>
          <input type="number" name="price" step="0.01" min="0" value="<?= $editItem['price'] ?? '' ?>" required>
        </div>
        <div class="form-group">
          <label>Image URL</label>
          <input type="url" name="image_url" value="<?= htmlspecialchars($editItem['image_url'] ?? '') ?>" placeholder="https://…">
        </div>
        <div class="form-group">
          <label>Description</label>
          <textarea name="description" rows="3"><?= htmlspecialchars($editItem['description'] ?? '') ?></textarea>
        </div>
        <label class="toggle-avail">
          <input type="checkbox" name="available" <?= ($editItem['available']??1)?'checked':'' ?>>
          Available / Visible on menu
        </label>
        <br><br>
        <div style="display:flex;gap:.6rem">
          <button type="submit" class="btn btn-primary">
            <i class="fas fa-<?= $editItem?'save':'plus' ?>"></i> <?= $editItem?'Save Changes':'Add Item' ?>
          </button>
          <?php if($editItem): ?>
          <a href="menu.php" class="btn btn-outline"><i class="fas fa-xmark"></i> Cancel</a>
          <?php endif; ?>
        </div>
      </form>
    </div>
  </div>
</div>

  </div>
</div>
</body>
</html>
