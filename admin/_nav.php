<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>UduviCafe Admin – <?= $pageTitle ?? 'Dashboard' ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
:root{
  --cream:#fdf6ec;--brown:#3b1f0e;--espresso:#1a0a02;
  --amber:#d97706;--gold:#f59e0b;--warm:#7c3f1e;
  --muted:#9c7b65;--card:#fffaf4;--border:#e8ddd3;
  --green:#16a34a;--red:#dc2626;--blue:#2563eb;
  --sidebar:#1c0f07; --sidebar-w:230px;
}
*{margin:0;padding:0;box-sizing:border-box;}
body{font-family:'DM Sans',sans-serif;background:#f5ede3;color:var(--brown);display:flex;min-height:100vh;}

/* ── Sidebar ── */
.sidebar {
  width:var(--sidebar-w); background:var(--sidebar);
  display:flex; flex-direction:column;
  position:fixed; top:0; left:0; bottom:0; z-index:50;
  overflow-y:auto;
}
.sidebar-brand {
  padding:1.5rem 1.2rem 1rem;
  border-bottom:1px solid rgba(255,255,255,0.07);
}
.sidebar-brand-name {
  font-family:'Playfair Display',serif;
  font-size:1.3rem; font-weight:800;
  background:linear-gradient(135deg,#f59e0b,#fde68a);
  -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text;
}
.sidebar-brand-sub { font-size:.72rem; color:rgba(255,255,255,0.35); letter-spacing:2px; text-transform:uppercase; margin-top:2px; }
.sidebar-nav { flex:1; padding:.8rem 0; }
.nav-section-label { font-size:.68rem; text-transform:uppercase; letter-spacing:1.5px; color:rgba(255,255,255,0.25); padding:.8rem 1.2rem .4rem; }
.sidebar-link {
  display:flex; align-items:center; gap:10px;
  padding:.65rem 1.2rem; color:rgba(255,255,255,0.6);
  text-decoration:none; font-size:.88rem; font-weight:500;
  transition:all .2s; border-left:3px solid transparent;
  margin:1px 0;
}
.sidebar-link i { width:18px; text-align:center; font-size:.85rem; }
.sidebar-link:hover { background:rgba(255,255,255,0.05); color:rgba(255,255,255,0.9); }
.sidebar-link.active { background:rgba(245,158,11,0.12); color:var(--gold); border-left-color:var(--gold); }
.sidebar-footer {
  padding:1rem 1.2rem;
  border-top:1px solid rgba(255,255,255,0.07);
}
.sidebar-user { display:flex; align-items:center; gap:.6rem; color:rgba(255,255,255,0.6); font-size:.82rem; margin-bottom:.7rem; }
.sidebar-user i { color:var(--gold); }
.logout-link {
  display:flex; align-items:center; gap:6px;
  color:rgba(255,255,255,0.4); text-decoration:none;
  font-size:.82rem; transition:color .2s;
}
.logout-link:hover { color:#fca5a5; }

/* ── Main area ── */
.main { margin-left:var(--sidebar-w); flex:1; display:flex; flex-direction:column; }
.topbar {
  background:white; padding:.85rem 1.8rem;
  display:flex; align-items:center; justify-content:space-between;
  border-bottom:1px solid var(--border);
  box-shadow:0 1px 8px rgba(0,0,0,0.04);
  position:sticky; top:0; z-index:40;
}
.topbar-title { font-family:'Playfair Display',serif; font-size:1.3rem; font-weight:700; color:var(--brown); }
.topbar-right { display:flex; align-items:center; gap:1rem; }
.topbar-badge {
  background:var(--amber); color:white;
  padding:.25rem .7rem; border-radius:50px;
  font-size:.75rem; font-weight:600;
}
.page-content { padding:1.8rem; flex:1; }

/* ── Utilities ── */
.flash { padding:.75rem 1.2rem; border-radius:10px; font-size:.88rem; margin-bottom:1.2rem; display:flex; align-items:center; gap:8px; }
.flash.success { background:#f0fdf4; color:var(--green); border:1px solid #bbf7d0; }
.flash.error   { background:#fff1f0; color:var(--red);   border:1px solid #fecaca; }
.flash.info    { background:#eff6ff; color:var(--blue);  border:1px solid #bfdbfe; }
.btn { display:inline-flex; align-items:center; gap:6px; padding:.5rem 1.1rem; border-radius:9px; font-family:'DM Sans',sans-serif; font-size:.85rem; font-weight:500; cursor:pointer; border:none; transition:all .2s; text-decoration:none; }
.btn-primary { background:var(--amber); color:white; }
.btn-primary:hover { background:#b45309; }
.btn-danger  { background:var(--red); color:white; }
.btn-danger:hover  { background:#b91c1c; }
.btn-success { background:var(--green); color:white; }
.btn-success:hover { background:#15803d; }
.btn-outline { background:transparent; color:var(--brown); border:1.5px solid var(--border); }
.btn-outline:hover { border-color:var(--amber); color:var(--amber); }
.btn-sm { padding:.3rem .7rem; font-size:.78rem; }
.status-badge { padding:.25rem .75rem; border-radius:50px; font-size:.75rem; font-weight:600; text-transform:uppercase; letter-spacing:.4px; }
.status-pending   { background:#fef9c3; color:#854d0e; }
.status-confirmed { background:#dbeafe; color:#1d4ed8; }
.status-preparing { background:#fce7f3; color:#9d174d; }
.status-ready     { background:#dcfce7; color:#166534; }
.status-delivered { background:#f0fdf4; color:#15803d; }
.status-cancelled { background:#fee2e2; color:#991b1b; }
table { width:100%; border-collapse:collapse; }
th { background:var(--cream); font-size:.8rem; text-transform:uppercase; letter-spacing:.5px; color:var(--muted); padding:.7rem 1rem; text-align:left; border-bottom:1.5px solid var(--border); }
td { padding:.7rem 1rem; border-bottom:1px solid var(--border); font-size:.88rem; vertical-align:middle; }
tr:hover td { background:#fdf3e8; }
.card { background:white; border-radius:14px; border:1px solid var(--border); overflow:hidden; }
.card-header { padding:1rem 1.3rem; border-bottom:1px solid var(--border); display:flex; align-items:center; justify-content:space-between; }
.card-header h3 { font-family:'Playfair Display',serif; font-size:1.1rem; font-weight:700; }
.card-body { padding:1.2rem; }
</style>
</head>
<body>

<!-- ── Sidebar ── -->
<aside class="sidebar">
  <div class="sidebar-brand">
    <div class="sidebar-brand-name">UduviCafe</div>
    <div class="sidebar-brand-sub">Admin Panel</div>
  </div>
  <nav class="sidebar-nav">
    <div class="nav-section-label">Main</div>
    <a href="dashboard.php" class="sidebar-link <?= $currentPage==='dashboard.php'?'active':'' ?>">
      <i class="fas fa-gauge-high"></i> Dashboard
    </a>
    <a href="orders.php" class="sidebar-link <?= $currentPage==='orders.php'?'active':'' ?>">
      <i class="fas fa-receipt"></i> Orders
    </a>
    <div class="nav-section-label">Catalogue</div>
    <a href="menu.php" class="sidebar-link <?= $currentPage==='menu.php'?'active':'' ?>">
      <i class="fas fa-utensils"></i> Menu Items
    </a>
    <a href="categories.php" class="sidebar-link <?= $currentPage==='categories.php'?'active':'' ?>">
      <i class="fas fa-tags"></i> Categories
    </a>
    <div class="nav-section-label">People</div>
    <a href="customers.php" class="sidebar-link <?= $currentPage==='customers.php'?'active':'' ?>">
      <i class="fas fa-users"></i> Customers
    </a>
  </nav>
  <div class="sidebar-footer">
    <div class="sidebar-user"><i class="fas fa-crown"></i><?= htmlspecialchars($_SESSION['user_name'] ?? 'Admin') ?></div>
    <a href="../logout.php" class="logout-link"><i class="fas fa-sign-out-alt"></i> Sign Out</a>
  </div>
</aside>

<!-- ── Main ── -->
<div class="main">
  <div class="topbar">
    <div class="topbar-title"><?= $pageTitle ?? 'Dashboard' ?></div>
    <div class="topbar-right">
      <span class="topbar-badge"><i class="fas fa-crown"></i> Admin</span>
    </div>
  </div>
  <div class="page-content">
<?php
$flash = getFlash();
if ($flash): ?>
<div class="flash <?= $flash['type'] ?>">
  <i class="fas fa-<?= $flash['type']==='success'?'check-circle':'exclamation-circle' ?>"></i>
  <?= htmlspecialchars($flash['msg']) ?>
</div>
<?php endif; ?>
