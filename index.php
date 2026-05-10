<?php
require_once 'db.php';
require_once 'session.php';

// Redirect if already logged in
if (isLoggedIn()) {
    header('Location: ' . (isAdmin() ? 'admin/dashboard.php' : 'client/menu.php'));
    exit;
}

$error = '';
$tab = $_GET['tab'] ?? 'login';

// ── Handle Login ─────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $pass  = $_POST['password'];
    $stmt  = $conn->prepare("SELECT id, name, password, role FROM users WHERE email = ?");
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        if (password_verify($pass, $row['password'])) {
            $_SESSION['user_id']   = $row['id'];
            $_SESSION['user_name'] = $row['name'];
            $_SESSION['role']      = $row['role'];
            header('Location: ' . ($row['role'] === 'admin' ? 'admin/dashboard.php' : 'client/menu.php'));
            exit;
        }
    }
    $error = 'Invalid email or password.';
    $tab   = 'login';
}

// ── Handle Register ──────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    $name  = trim($_POST['reg_name']);
    $email = trim($_POST['reg_email']);
    $phone = trim($_POST['reg_phone']);
    $pass  = password_hash($_POST['reg_password'], PASSWORD_DEFAULT);

    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->bind_param('s', $email);
    $check->execute();
    if ($check->get_result()->num_rows > 0) {
        $error = 'Email already registered.';
        $tab   = 'register';
    } else {
        $ins = $conn->prepare("INSERT INTO users (name, email, phone, password, role) VALUES (?,?,?,?,'client')");
        $ins->bind_param('ssss', $name, $email, $phone, $pass);
        $ins->execute();
        $_SESSION['user_id']   = $conn->insert_id;
        $_SESSION['user_name'] = $name;
        $_SESSION['role']      = 'client';
        header('Location: client/menu.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>UduviCafe – Sign In</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
  :root {
    --cream: #fdf6ec;
    --brown: #3b1f0e;
    --espresso: #1a0a02;
    --amber: #d97706;
    --gold: #f59e0b;
    --warm: #7c3f1e;
    --muted: #9c7b65;
    --card: #fffaf4;
  }
  * { margin:0; padding:0; box-sizing:border-box; }
  body {
    min-height:100vh;
    background: var(--espresso);
    display:flex;
    font-family:'DM Sans', sans-serif;
    overflow:hidden;
  }

  /* ── Left Panel ─────────────────────────── */
  .left-panel {
    width:55%;
    position:relative;
    overflow:hidden;
    display:flex;
    align-items:center;
    justify-content:center;
  }
  .left-panel img.bg {
    position:absolute; inset:0;
    width:100%; height:100%;
    object-fit:cover;
    filter:brightness(0.35) saturate(1.2);
  }
  .left-panel::after {
    content:'';
    position:absolute; inset:0;
    background: linear-gradient(135deg, rgba(26,10,2,0.5) 0%, rgba(217,119,6,0.15) 100%);
  }
  .brand {
    position:relative; z-index:2;
    text-align:center; color:white;
    padding:2rem;
  }
  .brand-logo {
    font-family:'Playfair Display', serif;
    font-size:3.8rem;
    font-weight:800;
    letter-spacing:-1px;
    line-height:1;
    background: linear-gradient(135deg, #f59e0b, #fde68a, #f59e0b);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
    background-clip:text;
  }
  .brand-logo span { display:block; font-size:1.4rem; font-weight:600; letter-spacing:6px; margin-top:4px; }
  .brand-tagline {
    margin-top:1.5rem;
    font-size:1.05rem;
    color:rgba(255,255,255,0.75);
    font-weight:300;
    letter-spacing:0.5px;
    line-height:1.7;
  }
  .brand-badges {
    margin-top:2.5rem;
    display:flex; gap:1rem; justify-content:center; flex-wrap:wrap;
  }
  .badge {
    background:rgba(255,255,255,0.1);
    border:1px solid rgba(245,158,11,0.3);
    color:rgba(255,255,255,0.85);
    padding:0.5rem 1rem;
    border-radius:50px;
    font-size:0.82rem;
    backdrop-filter:blur(4px);
  }
  .badge i { color:var(--gold); margin-right:5px; }

  /* ── Right Panel ────────────────────────── */
  .right-panel {
    width:45%;
    background:var(--cream);
    display:flex;
    align-items:center;
    justify-content:center;
    padding:3rem 2.5rem;
    overflow-y:auto;
  }
  .auth-box { width:100%; max-width:400px; }

  .auth-header { margin-bottom:2rem; }
  .auth-header h2 {
    font-family:'Playfair Display', serif;
    font-size:2rem;
    color:var(--brown);
    font-weight:800;
  }
  .auth-header p { color:var(--muted); font-size:0.9rem; margin-top:4px; }

  /* tabs */
  .tabs {
    display:flex; gap:0;
    background:#efe8df;
    border-radius:12px;
    padding:4px;
    margin-bottom:2rem;
  }
  .tab-btn {
    flex:1; padding:0.65rem;
    border:none; background:transparent;
    border-radius:9px; cursor:pointer;
    font-family:'DM Sans', sans-serif;
    font-size:0.9rem; font-weight:500;
    color:var(--muted);
    transition:all .25s;
  }
  .tab-btn.active {
    background:white;
    color:var(--brown);
    box-shadow:0 2px 8px rgba(0,0,0,0.1);
  }

  /* form */
  .form-group { margin-bottom:1.2rem; }
  .form-group label {
    display:block;
    font-size:0.82rem;
    font-weight:500;
    color:var(--brown);
    margin-bottom:6px;
    letter-spacing:0.3px;
  }
  .input-wrap { position:relative; }
  .input-wrap i {
    position:absolute; left:14px; top:50%; transform:translateY(-50%);
    color:var(--muted); font-size:0.85rem;
  }
  .form-group input {
    width:100%; padding:0.75rem 1rem 0.75rem 2.5rem;
    border:1.5px solid #e8ddd3;
    border-radius:10px;
    font-family:'DM Sans', sans-serif;
    font-size:0.92rem;
    color:var(--brown);
    background:white;
    outline:none;
    transition:border-color .2s, box-shadow .2s;
  }
  .form-group input:focus {
    border-color:var(--amber);
    box-shadow:0 0 0 3px rgba(217,119,6,0.12);
  }
  .btn-submit {
    width:100%; padding:0.9rem;
    background: linear-gradient(135deg, var(--amber), #b45309);
    color:white; border:none;
    border-radius:12px;
    font-family:'DM Sans', sans-serif;
    font-size:1rem; font-weight:500;
    cursor:pointer;
    transition:transform .15s, box-shadow .15s;
    margin-top:0.5rem;
    letter-spacing:0.3px;
  }
  .btn-submit:hover {
    transform:translateY(-2px);
    box-shadow:0 6px 20px rgba(217,119,6,0.4);
  }
  .btn-submit:active { transform:translateY(0); }

  .error-msg {
    background:#fff1f0; border:1px solid #fca5a5;
    color:#b91c1c; padding:0.7rem 1rem;
    border-radius:9px; font-size:0.87rem;
    margin-bottom:1.2rem;
    display:flex; align-items:center; gap:8px;
  }

  .admin-hint {
    margin-top:1.5rem;
    background:#fef3c7; border:1px solid #fcd34d;
    border-radius:10px; padding:0.8rem 1rem;
    font-size:0.82rem; color:#78350f;
    line-height:1.5;
  }
  .admin-hint i { color:var(--amber); margin-right:5px; }

  .tab-content { display:none; }
  .tab-content.active { display:block; }

  @media(max-width:768px){
    body { flex-direction:column; overflow:auto; }
    .left-panel { width:100%; height:220px; }
    .right-panel { width:100%; padding:2rem 1.5rem; }
    .brand-logo { font-size:2.5rem; }
    .brand-badges { display:none; }
  }
</style>
</head>
<body>

<!-- ── Left Panel ──────────────────────────────────────────────── -->
<div class="left-panel">
  <img class="bg" src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=1200&q=80" alt="cafe">
  <div class="brand">
    <div class="brand-logo">
      UduviCafe
      <span>☕ EST. 2024</span>
    </div>
    <p class="brand-tagline">
      Crafted with love, delivered with care.<br>
      Your favourite meals, just a click away.
    </p>
    <div class="brand-badges">
      <span class="badge"><i class="fas fa-bolt"></i> Fast Delivery</span>
      <span class="badge"><i class="fas fa-star"></i> Fresh Daily</span>
      <span class="badge"><i class="fas fa-shield-halved"></i> Secure Orders</span>
    </div>
  </div>
</div>

<!-- ── Right Panel ─────────────────────────────────────────────── -->
<div class="right-panel">
  <div class="auth-box">

    <div class="auth-header">
      <h2>Welcome back 👋</h2>
      <p>Sign in to your account or create a new one.</p>
    </div>

    <?php if ($error): ?>
    <div class="error-msg"><i class="fas fa-circle-exclamation"></i><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <!-- Tabs -->
    <div class="tabs">
      <button class="tab-btn <?= $tab==='login'?'active':'' ?>" onclick="switchTab('login')">Sign In</button>
      <button class="tab-btn <?= $tab==='register'?'active':'' ?>" onclick="switchTab('register')">Create Account</button>
    </div>

    <!-- LOGIN -->
    <div class="tab-content <?= $tab==='login'?'active':'' ?>" id="tab-login">
      <form method="POST">
        <div class="form-group">
          <label>Email Address</label>
          <div class="input-wrap">
            <i class="fas fa-envelope"></i>
            <input type="email" name="email" placeholder="you@example.com" required>
          </div>
        </div>
        <div class="form-group">
          <label>Password</label>
          <div class="input-wrap">
            <i class="fas fa-lock"></i>
            <input type="password" name="password" placeholder="••••••••" required>
          </div>
        </div>
        <button type="submit" name="login" class="btn-submit">
          <i class="fas fa-arrow-right-to-bracket" style="margin-right:8px"></i>Sign In
        </button>
      </form>
      <div class="admin-hint">
        <i class="fas fa-crown"></i>
        <strong>Admin demo:</strong> admin@uduvicafe.com / admin123
      </div>
    </div>

    <!-- REGISTER -->
    <div class="tab-content <?= $tab==='register'?'active':'' ?>" id="tab-register">
      <form method="POST">
        <div class="form-group">
          <label>Full Name</label>
          <div class="input-wrap">
            <i class="fas fa-user"></i>
            <input type="text" name="reg_name" placeholder="Jane Doe" required>
          </div>
        </div>
        <div class="form-group">
          <label>Email Address</label>
          <div class="input-wrap">
            <i class="fas fa-envelope"></i>
            <input type="email" name="reg_email" placeholder="you@example.com" required>
          </div>
        </div>
        <div class="form-group">
          <label>Phone Number</label>
          <div class="input-wrap">
            <i class="fas fa-phone"></i>
            <input type="text" name="reg_phone" placeholder="+255 712 000 000">
          </div>
        </div>
        <div class="form-group">
          <label>Password</label>
          <div class="input-wrap">
            <i class="fas fa-lock"></i>
            <input type="password" name="reg_password" placeholder="Min. 6 characters" minlength="6" required>
          </div>
        </div>
        <button type="submit" name="register" class="btn-submit">
          <i class="fas fa-user-plus" style="margin-right:8px"></i>Create Account
        </button>
      </form>
    </div>

  </div>
</div>

<script>
function switchTab(tab) {
  document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
  document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
  document.getElementById('tab-' + tab).classList.add('active');
  event.target.classList.add('active');
}
</script>
</body>
</html>
