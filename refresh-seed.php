<?php
/* Refresh-seed Sindu Trans — perbarui isi ARTIKEL BLOG di database
   dari seed/seed_content.php (mis. setelah menambah gambar di artikel).
   Buka https://domain-anda.com/refresh-seed.php SEKALI, cek hasilnya,
   lalu HAPUS file ini dari server.
   Catatan: body artikel di database DITIMPA versi seed —
   edit yang Anda lakukan manual di admin untuk artikel lama akan diganti. */
declare(strict_types=1);
define('BASE_PATH', __DIR__);
require __DIR__ . '/config.php';
require __DIR__ . '/inc/helpers.php';

$log = [];
$done = false;
$fail = '';

try {
    $pdo = db();

    $seedFile = __DIR__ . '/seed/seed_content.php';
    if (!is_file($seedFile)) throw new RuntimeException('seed/seed_content.php tidak ditemukan di server.');
    $seed = require $seedFile;
    $rows = $seed['articles'] ?? [];
    if (!$rows) throw new RuntimeException('Tidak ada artikel di seed.');

    $sel = $pdo->prepare('SELECT id FROM articles WHERE slug = ?');
    $upd = $pdo->prepare('UPDATE articles SET body = ?, excerpt = ?, published = 1 WHERE slug = ?');
    $ins = $pdo->prepare('INSERT INTO articles (slug, title, excerpt, body, published) VALUES (?,?,?,?,1)');

    $nUpd = 0; $nIns = 0;
    foreach ($rows as $r) {
        $sel->execute([$r['slug']]);
        if ($sel->fetchColumn()) {
            $upd->execute([$r['body'], $r['excerpt'], $r['slug']]);
            $nUpd++;
            $log[] = 'Diperbarui: <b>' . e($r['title']) . '</b> <small>(' . e($r['slug']) . ')</small>';
        } else {
            $ins->execute([$r['slug'], $r['title'], $r['excerpt'], $r['body']]);
            $nIns++;
            $log[] = 'Ditambahkan: <b>' . e($r['title']) . '</b> <small>(' . e($r['slug']) . ')</small>';
        }
    }
    $log[] = 'Total: ' . $nUpd . ' artikel diperbarui, ' . $nIns . ' artikel baru.';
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
<title>Refresh Artikel — Sindu Trans</title>
<meta name="robots" content="noindex,nofollow">
<link rel="icon" href="<?= e($fav) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/admin.css">
</head>
<body class="login-body">
<div class="login-card" style="width:min(560px,94%)">
  <div class="login-brand">
    <h1>Refresh Artikel Blog <small><?= $done ? 'berhasil' : 'gagal' ?></small></h1>
  </div>
  <?php if ($fail): ?>
    <div class="alert err">Gagal: <code><?= e($fail) ?></code></div>
    <p style="font-size:.9rem">Pastikan <code>seed/seed_content.php</code> ikut ter-upload dan <code>config.php</code> benar.</p>
  <?php else: ?>
    <div class="alert ok">Isi artikel blog di database sudah disinkronkan dengan paket terbaru (termasuk gambar di artikel).</div>
    <ul style="font-size:.9rem;margin:0 0 14px 18px">
      <?php foreach ($log as $l): ?><li><?= $l ?></li><?php endforeach; ?>
    </ul>
    <ol style="font-size:.9rem;margin:0 0 16px 18px">
      <li>Periksa hasilnya di halaman <a href="index.php">artikel situs</a>.</li>
      <li><b style="color:#b91c1c">HAPUS FILE refresh-seed.php DARI SERVER</b> setelah selesai.</li>
    </ol>
    <div style="display:flex;gap:10px;flex-wrap:wrap">
      <a class="btn btn-primary" href="index.php">Lihat Situs</a>
      <a class="btn mini" href="admin.php">Masuk Admin Panel</a>
    </div>
  <?php endif; ?>
</div>
</body>
</html>
