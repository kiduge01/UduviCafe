<?php
// ─── UduviCafe Session Helper ─────────────────────────────────────
if (session_status() === PHP_SESSION_NONE) session_start();

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}
function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}
function requireLogin($redirect = 'index.php') {
    if (!isLoggedIn()) {
        header("Location: $redirect");
        exit;
    }
}
function requireAdmin($redirect = 'index.php') {
    if (!isAdmin()) {
        header("Location: $redirect");
        exit;
    }
}
function flash($msg, $type = 'success') {
    $_SESSION['flash'] = ['msg' => $msg, 'type' => $type];
}
function getFlash() {
    if (isset($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $f;
    }
    return null;
}
function cartCount() {
    return isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'qty')) : 0;
}
?>
