<?php
require_once '../db.php';
require_once '../session.php';
requireLogin('../index.php');
if (isAdmin()) { header('Location: ../admin/dashboard.php'); exit; }

$pageTitle = 'Menu';

// ── Cart actions ─────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $itemId = (int)$_POST['item_id'];
    $qty    = max(1, (int)($_POST['qty'] ?? 1));

    if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

    if (isset($_SESSION['cart'][$itemId])) {
        $_SESSION['cart'][$itemId]['qty'] += $qty;
    } else {
        $r = $conn->query("SELECT id, name, price FROM menu_items WHERE id=$itemId AND available=1");
        if ($item = $r->fetch_assoc()) {
            $_SESSION['cart'][$itemId] = ['name'=>$item['name'], 'price'=>$item['price'], 'qty'=>$qty];
        }
    }
    flash($qty . 'x item added to cart!');
    header('Location: menu.php');
    exit;
}

// ── Filter ───────────────────────────────────────────────────────
$catFilter = isset($_GET['cat']) ? (int)$_GET['cat'] : 0;
$search    = trim($_GET['q'] ?? '');

$where = "WHERE m.available=1";
if ($catFilter > 0) $where .= " AND m.category_id=$catFilter";
if ($search !== '') {
    $s = $conn->real_escape_string($search);
    $where .= " AND (m.name LIKE '%$s%' OR m.description LIKE '%$s%')";
}

$items = $conn->query("SELECT m.*, c.name AS cat_name, c.icon AS cat_icon
  FROM menu_items m LEFT JOIN categories c ON m.category_id=c.id
  $where ORDER BY c.id, m.name");

$cats = $conn->query("SELECT * FROM categories ORDER BY name");

include '_nav.php';
?>

<style>
.menu-hero {
  background: linear-gradient(135deg, var(--espresso) 0%, var(--warm) 100%);
  padding: 3rem 1.5rem;
  text-align: center;
  position: relative;
  overflow: hidden;
}
.menu-hero::before {
  content:'';
  position:absolute; inset:0;
  background:url('https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?w=1400&q=60') center/cover;
  opacity:.12;
}
.menu-hero h1 {
  font-family:'Playfair Display',serif;
  font-size:2.8rem; font-weight:800;
  color:white; position:relative;
}
.menu-hero p { color:rgba(255,255,255,0.7); margin-top:.5rem; position:relative; font-size:1.05rem; }

/* search bar */
.search-bar {
  position:relative; max-width:480px; margin:1.5rem auto 0;
}
.search-bar i { position:absolute; left:16px; top:50%; transform:translateY(-50%); color:var(--muted); }
.search-bar input {
  width:100%; padding:.8rem 1rem .8rem 2.8rem;
  border:none; border-radius:50px;
  font-family:'DM Sans',sans-serif; font-size:.95rem;
  background:white; outline:none;
  box-shadow:0 4px 20px rgba(0,0,0,0.2);
}

/* categories */
.cat-strip { display:flex; gap:.6rem; flex-wrap:wrap; margin-bottom:2rem; }
.cat-pill {
  padding:.45rem 1.1rem; border-radius:50px;
  font-size:.85rem; font-weight:500; cursor:pointer;
  text-decoration:none; display:flex; align-items:center; gap:5px;
  border:1.5px solid var(--border); color:var(--muted);
  background:white; transition:all .2s;
}
.cat-pill:hover, .cat-pill.active {
  background:var(--amber); border-color:var(--amber); color:white;
}

/* grid */
.menu-grid {
  display:grid;
  grid-template-columns:repeat(auto-fill, minmax(270px, 1fr));
  gap:1.5rem;
}
.menu-card {
  background:white; border-radius:16px;
  overflow:hidden; box-shadow:0 2px 12px rgba(0,0,0,0.06);
  transition:transform .25s, box-shadow .25s;
  border:1px solid var(--border);
}
.menu-card:hover { transform:translateY(-5px); box-shadow:0 12px 30px rgba(0,0,0,0.12); }
.card-img { width:100%; height:190px; object-fit:cover; display:block; }
.card-body { padding:1rem 1.2rem 1.2rem; }
.card-cat { font-size:.75rem; color:var(--amber); font-weight:500; text-transform:uppercase; letter-spacing:.5px; }
.card-name { font-family:'Playfair Display',serif; font-size:1.15rem; font-weight:600; margin:.2rem 0 .5rem; color:var(--brown); }
.card-desc { font-size:.83rem; color:var(--muted); line-height:1.5; min-height:42px; }
.card-footer { display:flex; align-items:center; justify-content:space-between; margin-top:1rem; }
.price { font-size:1.2rem; font-weight:700; color:var(--amber); }
.qty-row { display:flex; align-items:center; gap:6px; }
.qty-row input {
  width:44px; text-align:center; padding:.35rem;
  border:1.5px solid var(--border); border-radius:7px;
  font-family:'DM Sans',sans-serif; font-size:.9rem; color:var(--brown);
}
.add-btn {
  padding:.45rem .9rem; background:var(--amber); color:white;
  border:none; border-radius:9px; cursor:pointer; font-size:.82rem; font-weight:500;
  display:flex; align-items:center; gap:5px; transition:all .2s;
}
.add-btn:hover { background:#b45309; transform:translateY(-1px); }
.no-items { text-align:center; padding:4rem 1rem; color:var(--muted); }
.no-items i { font-size:3rem; margin-bottom:1rem; opacity:.4; display:block; }
.section-title {
  font-family:'Playfair Display',serif;
  font-size:1.6rem; font-weight:700; color:var(--brown);
  margin-bottom:1.2rem;
  display:flex; align-items:center; gap:10px;
}
</style>

<!-- Hero -->
<div class="menu-hero">
  <h1>What are you craving? 🍴</h1>
  <p>Fresh ingredients, bold flavours — ordered in seconds.</p>
  <form method="GET" class="search-bar">
    <i class="fas fa-search"></i>
    <input type="text" name="q" placeholder="Search burgers, pizza, drinks…" value="<?= htmlspecialchars($search) ?>">
    <?php if($catFilter): ?><input type="hidden" name="cat" value="<?= $catFilter ?>"><?php endif; ?>
  </form>
</div>

<div class="page-wrap">
  <!-- Category Pills -->
  <div class="cat-strip">
    <a href="menu.php<?= $search?'?q='.urlencode($search):'' ?>" class="cat-pill <?= !$catFilter?'active':'' ?>">
      <i class="fas fa-border-all"></i> All
    </a>
    <?php $cats->data_seek(0); while($c = $cats->fetch_assoc()): ?>
    <a href="menu.php?cat=<?= $c['id'] ?><?= $search?'&q='.urlencode($search):'' ?>" class="cat-pill <?= $catFilter==$c['id']?'active':'' ?>">
      <?= $c['icon'] ?> <?= htmlspecialchars($c['name']) ?>
    </a>
    <?php endwhile; ?>
  </div>

  <?php
  $allItems = $items->fetch_all(MYSQLI_ASSOC);
  if (empty($allItems)):
  ?>
  <div class="no-items">
    <i class="fas fa-bowl-food"></i>
    No items found. Try a different search or category.
  </div>
  <?php else: ?>

  <?php
  // Group by category
  $grouped = [];
  foreach ($allItems as $it) {
      $grouped[$it['cat_name'] . '|' . $it['cat_icon']][] = $it;
  }
  foreach ($grouped as $catKey => $citems):
      [$catName, $catIcon] = explode('|', $catKey);
  ?>
  <div class="section-title"><?= $catIcon ?> <?= htmlspecialchars($catName) ?></div>
  <div class="menu-grid" style="margin-bottom:2.5rem">
    <?php foreach($citems as $item): ?>
    <div class="menu-card">
      <img class="card-img" src="<?= htmlspecialchars($item['image_url']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" loading="lazy">
      <div class="card-body">
        <div class="card-cat"><?= htmlspecialchars($item['cat_name']) ?></div>
        <div class="card-name"><?= htmlspecialchars($item['name']) ?></div>
        <div class="card-desc"><?= htmlspecialchars($item['description']) ?></div>
        <div class="card-footer">
          <span class="price">$<?= number_format($item['price'],2) ?></span>
          <form method="POST" style="display:flex;align-items:center;gap:6px">
            <input type="hidden" name="item_id" value="<?= $item['id'] ?>">
            <div class="qty-row">
              <input type="number" name="qty" value="1" min="1" max="20">
            </div>
            <button type="submit" class="add-btn">
              <i class="fas fa-plus"></i> Add
            </button>
          </form>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endforeach; ?>
  <?php endif; ?>
</div>

</body>
</html>
