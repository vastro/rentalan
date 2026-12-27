<?php
/* Login admin — Sindu Trans */
declare(strict_types=1);
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}
define('BASE_PATH', __DIR__);
require __DIR__ . '/config.php';
require __DIR__ . '/inc/helpers.php';

if (!empty($_SESSION['admin_logged'])) { header('Location: admin.php'); exit; }

if (!db_has_tables()) { header('Location: install.php'); exit; }

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $u = trim((string) ($_POST['username'] ?? ''));
    $p = (string) ($_POST['password'] ?? '');
    $fails = $_SESSION['login_fails'] ?? 0;
    if ($fails >= 8) { $err = 'Terlalu banyak percobaan gagal. Muat ulang halaman dan coba lagi beberapa saat.'; }
    else {
        $st = db()->prepare('SELECT * FROM admins WHERE username = ? LIMIT 1');
        $st->execute([$u]);
        $row = $st->fetch();
        if ($row && password_verify($p, $row['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['admin_logged'] = true;
            $_SESSION['admin_user'] = $row['username'];
            $_SESSION['login_fails'] = 0;
            header('Location: admin.php'); exit;
        }
        $_SESSION['login_fails'] = $fails + 1;
        sleep(1);
        $err = 'Username atau password salah.';
    }
}
$fav = s('favicon');
?><!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login Admin — Sindu Trans</title>
<meta name="robots" content="noindex,nofollow">
<link rel="icon" href="<?= e(img($fav)) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(url('assets/css/admin.css')) ?>">
</head>
<body class="login-body">
<div class="login-card">
  <div class="login-brand">
    <img src="<?= e(img(s('logo'))) ?>" alt="Logo Sindu Trans" onerror="this.style.display='none'">
    <h1>Sindu Trans <small>Admin Panel</small></h1>
  </div>
  <?php if ($err): ?><div class="alert err"><?= e($err) ?></div><?php endif; ?>
  <form method="post" action="login.php">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <label>Username
      <input type="text" name="username" required autofocus autocomplete="username">
    </label>
    <label>Password
      <input type="password" name="password" required autocomplete="current-password">
    </label>
    <button class="btn btn-primary" type="submit">Masuk</button>
  </form>
  <p class="hint">Login pertama: <b>admin</b> / <b>SinduTrans2025</b> (segera ganti di menu Pengaturan → Ganti Password).</p>
  <p class="back"><a href="<?= e(url('')) ?>">← Kembali ke situs</a></p>
</div>
</body>
</html>
