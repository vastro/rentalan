<?php
/* Installer Sindu Trans — buat tabel + data awal + akun admin.
   Buka https://domain-anda.com/install.php SEKALI saja, lalu HAPUS file ini. */
declare(strict_types=1);
define('BASE_PATH', __DIR__);
require __DIR__ . '/config.php';
require __DIR__ . '/inc/helpers.php';

$log = [];
$done = false;
$fail = '';

try {
    $pdo = db();

    /* ---------- 1. Buat tabel ---------- */
    if (DB_DRIVER === 'sqlite') {
        $pdo->exec("CREATE TABLE IF NOT EXISTS settings (skey TEXT PRIMARY KEY, svalue TEXT)");
        $pdo->exec("CREATE TABLE IF NOT EXISTS services (
            id INTEGER PRIMARY KEY AUTOINCREMENT, slug TEXT UNIQUE, title TEXT,
            price_label TEXT DEFAULT '', excerpt TEXT DEFAULT '', image TEXT DEFAULT '',
            article TEXT DEFAULT '', sort_order INTEGER DEFAULT 0, published INTEGER DEFAULT 1)");
        $pdo->exec("CREATE TABLE IF NOT EXISTS vehicles (
            id INTEGER PRIMARY KEY AUTOINCREMENT, slug TEXT UNIQUE, name TEXT,
            category TEXT DEFAULT '', price_lepas INTEGER DEFAULT 0, price_driver INTEGER DEFAULT 0,
            seats TEXT DEFAULT '', transmission TEXT DEFAULT '', excerpt TEXT DEFAULT '',
            image TEXT DEFAULT '', article TEXT DEFAULT '', sort_order INTEGER DEFAULT 0, published INTEGER DEFAULT 1)");
        $pdo->exec("CREATE TABLE IF NOT EXISTS articles (
            id INTEGER PRIMARY KEY AUTOINCREMENT, slug TEXT UNIQUE, title TEXT,
            excerpt TEXT DEFAULT '', body TEXT DEFAULT '', published INTEGER DEFAULT 1)");
        $pdo->exec("CREATE TABLE IF NOT EXISTS admins (
            id INTEGER PRIMARY KEY AUTOINCREMENT, username TEXT UNIQUE, password_hash TEXT)");
    } else {
        $pdo->exec("CREATE TABLE IF NOT EXISTS settings (
            skey VARCHAR(64) NOT NULL PRIMARY KEY,
            svalue TEXT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        $pdo->exec("CREATE TABLE IF NOT EXISTS services (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
            slug VARCHAR(160) NOT NULL UNIQUE,
            title VARCHAR(180) NOT NULL,
            price_label VARCHAR(120) DEFAULT '',
            excerpt TEXT NULL,
            image VARCHAR(255) DEFAULT '',
            article LONGTEXT NULL,
            sort_order INT DEFAULT 0,
            published TINYINT(1) DEFAULT 1
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        $pdo->exec("CREATE TABLE IF NOT EXISTS vehicles (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
            slug VARCHAR(160) NOT NULL UNIQUE,
            name VARCHAR(180) NOT NULL,
            category VARCHAR(80) DEFAULT '',
            price_lepas INT UNSIGNED DEFAULT 0,
            price_driver INT UNSIGNED DEFAULT 0,
            seats VARCHAR(60) DEFAULT '',
            transmission VARCHAR(60) DEFAULT '',
            excerpt TEXT NULL,
            image VARCHAR(255) DEFAULT '',
            article LONGTEXT NULL,
            sort_order INT DEFAULT 0,
            published TINYINT(1) DEFAULT 1
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        $pdo->exec("CREATE TABLE IF NOT EXISTS articles (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
            slug VARCHAR(160) NOT NULL UNIQUE,
            title VARCHAR(180) NOT NULL,
            excerpt TEXT NULL,
            body LONGTEXT NULL,
            published TINYINT(1) DEFAULT 1
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        $pdo->exec("CREATE TABLE IF NOT EXISTS admins (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(60) NOT NULL UNIQUE,
            password_hash VARCHAR(255) NOT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    }
    $log[] = 'Tabel database siap (settings, services, vehicles, articles, admins).';

    /* ---------- 2. Akun admin ---------- */
    $n = (int) $pdo->query('SELECT COUNT(*) FROM admins')->fetchColumn();
    if ($n === 0) {
        $st = $pdo->prepare('INSERT INTO admins (username, password_hash) VALUES (?, ?)');
        $st->execute([ADMIN_DEFAULT_USER, password_hash(ADMIN_DEFAULT_PASS, PASSWORD_DEFAULT)]);
        $log[] = 'Akun admin dibuat: username <b>' . ADMIN_DEFAULT_USER . '</b>, password <b>' . ADMIN_DEFAULT_PASS . '</b> — SEGERA GANTI setelah login.';
    } else {
        $log[] = 'Akun admin sudah ada (tidak diubah).';
    }

    /* ---------- 3. Data awal ---------- */
    $seedFile = __DIR__ . '/seed/seed_content.php';
    if (is_file($seedFile)) $seed = require $seedFile; else $seed = [];

    if ((int) $pdo->query('SELECT COUNT(*) FROM settings')->fetchColumn() === 0) {
        $defaults = $seed['settings'] ?? [];
        $st = $pdo->prepare('INSERT INTO settings (skey, svalue) VALUES (?, ?)');
        foreach ($defaults as $k => $v) $st->execute([$k, (string) $v]);
        $log[] = 'Pengaturan situs terisi (logo, favicon, kontak, teks beranda).';
    } else {
        $log[] = 'Pengaturan situs sudah ada (tidak diubah).';
    }

    foreach ([['services', 'services'], ['vehicles', 'vehicles'], ['articles', 'articles']] as [$table, $key]) {
        $n = (int) $pdo->query("SELECT COUNT(*) FROM $table")->fetchColumn();
        if ($n > 0) { $log[] = "Tabel <b>$table</b> sudah terisi (" . number_format($n, 0, ',', '.') . " baris) — dilewati."; continue; }
        $rows = $seed[$key] ?? [];
        if ($table === 'services') {
            $st = $pdo->prepare('INSERT INTO services (slug, title, price_label, excerpt, image, article, sort_order, published) VALUES (?,?,?,?,?,?,?,?)');
            foreach ($rows as $r) $st->execute([$r['slug'], $r['title'], $r['price_label'], $r['excerpt'], $r['image'], $r['article'], $r['sort'] ?? 0, 1]);
        } elseif ($table === 'vehicles') {
            $st = $pdo->prepare('INSERT INTO vehicles (slug, name, category, price_lepas, price_driver, seats, transmission, excerpt, image, article, sort_order, published) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)');
            foreach ($rows as $r) $st->execute([$r['slug'], $r['name'], $r['category'], $r['price_lepas'], $r['price_driver'], $r['seats'], $r['transmission'], $r['excerpt'], $r['image'], $r['article'], $r['sort'] ?? 0, 1]);
        } else {
            $st = $pdo->prepare('INSERT INTO articles (slug, title, excerpt, body, published) VALUES (?,?,?,?,?)');
            foreach ($rows as $r) $st->execute([$r['slug'], $r['title'], $r['excerpt'], $r['body'], 1]);
        }
        $log[] = 'Tabel <b>' . $table . '</b> terisi ' . count($rows) . ' baris data awal.';
    }

    /* ---------- 4. Pastikan folder uploads ada ---------- */
    if (!is_dir(__DIR__ . '/uploads')) mkdir(__DIR__ . '/uploads', 0755, true);
    $log[] = 'Folder uploads/ siap menerima logo, favicon, dan foto.';

    $done = true;
} catch (Throwable $e) {
    $fail = $e->getMessage();
}
$fav = function_exists('s') ? s('favicon') : '';
?><!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Instalasi — Sindu Trans</title>
<meta name="robots" content="noindex,nofollow">
<link rel="icon" href="<?= e($fav) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/admin.css">
</head>
<body class="login-body">
<div class="login-card" style="width:min(560px,94%)">
  <div class="login-brand">
    <h1>Instalasi Sindu Trans <small><?= $done ? 'berhasil' : 'gagal' ?></small></h1>
  </div>
  <?php if ($fail): ?>
    <div class="alert err">Gagal terhubung ke database: <code><?= e($fail) ?></code></div>
    <p style="font-size:.9rem">Periksa kembali <code>config.php</code> (nama database, username, password dari hPanel) lalu muat ulang halaman ini.</p>
  <?php else: ?>
    <div class="alert ok">Instalasi selesai. Situs dan admin panel siap digunakan.</div>
    <ul style="font-size:.9rem;margin:0 0 14px 18px">
      <?php foreach ($log as $l): ?><li><?= $l ?></li><?php endforeach; ?>
    </ul>
    <ol style="font-size:.9rem;margin:0 0 16px 18px">
      <li>Buka <a href="admin.php"><b>admin panel</b></a> dan login dengan akun di atas.</li>
      <li><b>Segera ganti password</b> di menu Pengaturan Situs → Ganti Password.</li>
      <li>Upload logo &amp; favicon Anda di menu Pengaturan Situs.</li>
      <li><b style="color:#b91c1c">HAPUS FILE install.php DARI SERVER</b> demi keamanan.</li>
    </ol>
    <div style="display:flex;gap:10px;flex-wrap:wrap">
      <a class="btn btn-primary" href="admin.php">Masuk Admin Panel</a>
      <a class="btn mini" href="index.php">Lihat Situs</a>
    </div>
  <?php endif; ?>
</div>
</body>
</html>
