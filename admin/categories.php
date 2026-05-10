<?php
require_once '../db.php';
require_once '../session.php';
requireLogin('../index.php');
requireAdmin('../index.php');

$pageTitle = 'Categories';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
        $name = trim($_POST['name']);
        $icon = trim($_POST['icon']);
        $conn->prepare("INSERT INTO categories (name, icon) VALUES (?,?)")->execute() ||
        (function() use ($conn,$name,$icon){ $s=$conn->prepare("INSERT INTO categories (name,icon) VALUES (?,?)"); $s->bind_param('ss',$name,$icon); $s->execute(); })();
        $s = $conn->prepare("INSERT INTO categories (name, icon) VALUES (?,?)");
        $s->bind_param('ss', $name, $icon); $s->execute();
        flash('Category added!');
    }
    if ($action === 'delete') {
        $id = (int)$_POST['cat_id'];
        $conn->query("DELETE FROM categories WHERE id=$id");
        flash('Category deleted.','info');
    }
    header('Location: categories.php'); exit;
}

$cats = $conn->query("SELECT c.*, COUNT(m.id) AS item_count FROM categories c LEFT JOIN menu_items m ON m.category_id=c.id GROUP BY c.id ORDER BY c.name");

include '_nav.php';
?>
<style>
.layout2{display:grid;grid-template-columns:1fr 300px;gap:1.5rem;align-items:start;}
@media(max-width:800px){.layout2{grid-template-columns:1fr;}}
.form-group{margin-bottom:1rem;}
.form-group label{display:block;font-size:.82rem;font-weight:500;color:var(--brown);margin-bottom:5px;}
.form-group input{width:100%;padding:.6rem .85rem;border:1.5px solid var(--border);border-radius:9px;font-family:'DM Sans',sans-serif;font-size:.88rem;color:var(--brown);outline:none;transition:border-color .2s;}
.form-group input:focus{border-color:var(--amber);}
.cat-icon-big{font-size:2rem;width:50px;height:50px;display:flex;align-items:center;justify-content:center;background:var(--cream);border-radius:12px;}
</style>
<div class="layout2">
  <div class="card">
    <div class="card-header"><h3><i class="fas fa-tags" style="color:var(--amber)"></i> Categories</h3></div>
    <table>
      <thead><tr><th>Icon</th><th>Name</th><th>Items</th><th>Actions</th></tr></thead>
      <tbody>
        <?php while($c=$cats->fetch_assoc()): ?>
        <tr>
          <td><div class="cat-icon-big"><?= $c['icon'] ?></div></td>
          <td><strong><?= htmlspecialchars($c['name']) ?></strong></td>
          <td><?= $c['item_count'] ?> items</td>
          <td>
            <form method="POST" onsubmit="return confirm('Delete category?')">
              <input type="hidden" name="action" value="delete">
              <input type="hidden" name="cat_id" value="<?= $c['id'] ?>">
              <button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
            </form>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
  <div class="card">
    <div class="card-header"><h3><i class="fas fa-plus" style="color:var(--amber)"></i> New Category</h3></div>
    <div class="card-body">
      <form method="POST">
        <input type="hidden" name="action" value="add">
        <div class="form-group">
          <label>Category Name</label>
          <input type="text" name="name" placeholder="e.g. Sushi" required>
        </div>
        <div class="form-group">
          <label>Emoji Icon</label>
          <input type="text" name="icon" placeholder="🍣" maxlength="4">
        </div>
        <button type="submit" class="btn btn-primary"><i class="fas fa-plus"></i> Add Category</button>
      </form>
    </div>
  </div>
</div>
  </div>
</div>
</body>
</html>
