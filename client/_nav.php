<?php
// shared client nav — include at top of each client page
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>UduviCafe – <?= $pageTitle ?? 'Menu' ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
:root {
  --cream:#fdf6ec; --brown:#3b1f0e; --espresso:#1a0a02;
  --amber:#d97706; --gold:#f59e0b; --warm:#7c3f1e;
  --muted:#9c7b65; --card:#fffaf4; --border:#e8ddd3;
  --green:#16a34a; --red:#dc2626; --blue:#2563eb;
}
*{margin:0;padding:0;box-sizing:border-box;}
body{font-family:'DM Sans',sans-serif;background:var(--cream);color:var(--brown);min-height:100vh;}

/* ── Navbar ── */
.navbar {
  background:var(--espresso);
  padding:0 2rem;
  display:flex; align-items:center; justify-content:space-between;
  height:64px; position:sticky; top:0; z-index:100;
  box-shadow:0 2px 20px rgba(0,0,0,0.4);
}
.nav-brand {
  font-family:'Playfair Display',serif;
  font-size:1.5rem; font-weight:800;
  background:linear-gradient(135deg,#f59e0b,#fde68a);
  -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text;
  text-decoration:none;
}
.nav-links { display:flex; align-items:center; gap:0.25rem; }
.nav-link {
  padding:0.5rem 1rem; border-radius:8px;
  color:rgba(255,255,255,0.7); text-decoration:none;
  font-size:0.9rem; font-weight:500;
  transition:all .2s; display:flex; align-items:center; gap:6px;
}
.nav-link:hover, .nav-link.active {
  background:rgba(245,158,11,0.15);
  color:var(--gold);
}
.nav-right { display:flex; align-items:center; gap:1rem; }
.cart-btn {
  position:relative; background:var(--amber);
  color:white; border:none; cursor:pointer;
  width:42px; height:42px; border-radius:10px;
  font-size:1rem; transition:transform .15s, box-shadow .15s;
  display:flex; align-items:center; justify-content:center;
}
.cart-btn:hover { transform:translateY(-2px); box-shadow:0 4px 12px rgba(217,119,6,0.5); }
.cart-badge {
  position:absolute; top:-6px; right:-6px;
  background:var(--red); color:white;
  font-size:0.65rem; font-weight:700;
  width:18px; height:18px; border-radius:50%;
  display:flex; align-items:center; justify-content:center;
  border:2px solid var(--espresso);
}
.user-info { color:rgba(255,255,255,0.8); font-size:0.85rem; display:flex; align-items:center; gap:6px; }
.user-info i { color:var(--gold); }
.logout-btn {
  padding:0.4rem 0.9rem; background:rgba(255,255,255,0.08);
  color:rgba(255,255,255,0.7); border:1px solid rgba(255,255,255,0.15);
  border-radius:8px; font-size:0.82rem; text-decoration:none;
  transition:all .2s;
}
.logout-btn:hover { background:rgba(220,38,38,0.2); color:#fca5a5; border-color:rgba(220,38,38,0.3); }

/* ── Flash ── */
.flash {
  padding:0.85rem 1.5rem; font-size:0.9rem;
  display:flex; align-items:center; gap:10px;
  border-bottom:1px solid var(--border);
}
.flash.success { background:#f0fdf4; color:var(--green); }
.flash.error   { background:#fff1f0; color:var(--red); }
.flash.info    { background:#eff6ff; color:var(--blue); }

/* ── Page wrapper ── */
.page-wrap { max-width:1200px; margin:0 auto; padding:2rem 1.5rem; }

/* ── Buttons ── */
.btn { display:inline-flex; align-items:center; gap:6px; padding:0.55rem 1.2rem; border-radius:9px; font-family:'DM Sans',sans-serif; font-size:0.88rem; font-weight:500; cursor:pointer; border:none; transition:all .2s; text-decoration:none; }
.btn-primary { background:var(--amber); color:white; }
.btn-primary:hover { background:#b45309; box-shadow:0 4px 12px rgba(217,119,6,0.35); transform:translateY(-1px); }
.btn-outline { background:transparent; color:var(--brown); border:1.5px solid var(--border); }
.btn-outline:hover { border-color:var(--amber); color:var(--amber); }
.btn-danger  { background:var(--red); color:white; }
.btn-danger:hover  { background:#b91c1c; }
.btn-success { background:var(--green); color:white; }
.btn-success:hover { background:#15803d; }
.btn-sm { padding:0.35rem 0.75rem; font-size:0.8rem; }
</style>
</head>
<body>

<nav class="navbar">
  <a href="../client/menu.php" class="nav-brand">UduviCafe</a>
  <div class="nav-links">
    <a href="menu.php" class="nav-link <?= $currentPage==='menu.php'?'active':'' ?>">
      <i class="fas fa-utensils"></i> Menu
    </a>
    <a href="cart.php" class="nav-link <?= $currentPage==='cart.php'?'active':'' ?>">
      <i class="fas fa-shopping-bag"></i> Cart
    </a>
    <a href="orders.php" class="nav-link <?= $currentPage==='orders.php'?'active':'' ?>">
      <i class="fas fa-receipt"></i> My Orders
    </a>
  </div>
  <div class="nav-right">
    <a href="cart.php" class="cart-btn">
      <i class="fas fa-shopping-bag"></i>
      <?php $cc = cartCount(); if($cc>0): ?>
      <span class="cart-badge"><?= $cc ?></span>
      <?php endif; ?>
    </a>
    <span class="user-info"><i class="fas fa-user-circle"></i><?= htmlspecialchars($_SESSION['user_name'] ?? 'Guest') ?></span>
    <a href="../logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
  </div>
</nav>

<?php
$flash = getFlash();
if ($flash): ?>
<div class="flash <?= $flash['type'] ?>">
  <i class="fas fa-<?= $flash['type']==='success'?'check-circle':'exclamation-circle' ?>"></i>
  <?= htmlspecialchars($flash['msg']) ?>
</div>
<?php endif; ?>
