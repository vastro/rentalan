<?php
/* =====================================================================
   PERBAIKI & SINKRONKAN SITUS SINDU TRANS — alat perbaikan sekali-pakai.
   Buka https://rentalanjogja.com/refresh-seed.php SEKALI di browser:
   1) Sinkronkan isi artikel blog di database dengan paket terbaru
      (termasuk gambar di dalam artikel);
   2) Periksa kelengkapan berkas situs di server (admin, helper, CSS)
      + apakah folder uploads/ bisa menenerima unggahan gambar dari admin.
   Setelah semua beres: HAPUS file ini dari server.
   Catatan: body artikel seed di database DITIMPA versi seed —
   edit manual Anda untuk 10 artikel bawaan akan diganti.
   ===================================================================== */
declare(strict_types=1);
define('BASE_PATH', __DIR__);
require __DIR__ . '/config.php';
require __DIR__ . '/inc/helpers.php';

$log = [];
$done = false;
$fail = '';
$missingImg = [];
$uploadsOk = null;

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
        /* kumpulkan gambar yang dirujuk artikel untuk dicek keberadaan filenya */
        if (preg_match_all('#<img[^>]*?src="([^"]+)"#i', (string) $r['body'], $mm)) {
            foreach ($mm[1] as $src) {
                if (preg_match('~^(https?://|/)~i', $src)) continue;
                if (!is_file(BASE_PATH . '/' . ltrim($src, '/'))) $missingImg[] = $src;
            }
        }
    }
    $log[] = 'Total: ' . $nUpd . ' artikel diperbarui, ' . $nIns . ' artikel baru.';
    $done = true;

    /* folder uploads (tempat gambar yang diunggah dari admin) */
    $upDir = BASE_PATH . '/uploads';
    if (!is_dir($upDir)) @mkdir($upDir, 0755, true);
    $uploadsOk = is_dir($upDir) && is_writable($upDir);
} catch (Throwable $e) {
    $fail = $e->getMessage();
}

/* Pemeriksaan kelengkapan berkas situs di server */
$fileChecks = [
    'inc/helpers.php'            => 'Fungsi inti (img, url, article_body_html)',
    'inc/render.php'             => 'Template front + skrip halaman',
    'inc/render-detail.php'      => 'Template halaman detail',
    'admin.php'                  => 'Admin panel + tombol upload gambar editor',
    'assets/css/style.css'       => 'CSS utama',
    'assets/css/style-extra.css' => 'CSS tambahan (gambar artikel, lipatan)',
    'assets/css/admin.css'       => 'CSS admin (toolbar editor)',
    'seed/seed_content.php'      => 'Isi artikel bawaan',
];
$fileRows = [];
foreach ($fileChecks as $path => $ket) {
    $full = BASE_PATH . '/' . $path;
    $ok = is_file($full);
    $when = $ok ? date('d M Y H:i', (int) filemtime($full)) : '—';
    $fileRows[] = [$path, $ket, $ok, $when];
}
$fav = function_exists('s') ? s('favicon') : '';
?><!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Perbaiki &amp; Sinkronkan Situs — Sindu Trans</title>
<meta name="robots" content="noindex,nofollow">
<link rel="icon" href="<?= e($fav) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/admin.css">
</head>
<body class="login-body">
<div class="login-card" style="width:min(640px,96%)">
  <div class="login-brand">
    <h1>Perbaiki &amp; Sinkronkan Situs <small><?= $done ? 'berhasil' : 'gagal' ?></small></h1>
  </div>
  <?php if ($fail): ?>
    <div class="alert err">Gagal: <code><?= e($fail) ?></code></div>
    <p style="font-size:.9rem">Pastikan <code>seed/seed_content.php</code> ikut ter-upload dan <code>config.php</code> benar.</p>
  <?php else: ?>
    <div class="alert ok">Isi artikel blog di database sudah disinkronkan dengan paket terbaru (termasuk gambar di artikel).</div>
    <ul style="font-size:.9rem;margin:0 0 14px 18px">
      <?php foreach ($log as $l): ?><li><?= $l ?></li><?php endforeach; ?>
    </ul>

    <h3 style="margin:18px 0 8px">Pemeriksaan berkas situs</h3>
    <table class="tbl" style="font-size:.85rem">
      <thead><tr><th>Berkas</th><th>Fungsi</th><th>Status</th><th>Terakhir diubah</th></tr></thead>
      <tbody>
        <?php foreach ($fileRows as [$path, $ket, $ok, $when]): ?>
        <tr>
          <td><code><?= e($path) ?></code></td>
          <td><?= e($ket) ?></td>
          <td><?= $ok ? '<b style="color:#15803d">✓ ada</b>' : '<b style="color:#b91c1c">✗ TIDAK ADA</b>' ?></td>
          <td><?= e($when) ?></td>
        </tr>
        <?php endforeach; ?>
        <tr>
          <td><code>uploads/</code></td>
          <td>Folder gambar unggahan admin</td>
          <td><?= $uploadsOk ? '<b style="color:#15803d">✓ bisa ditulis</b>' : '<b style="color:#b91c1c">⚠ tidak bisa ditulis (chmod 755)</b>' ?></td>
          <td>—</td>
        </tr>
      </tbody>
    </table>
    <?php if ($missingImg): ?>
      <div class="alert err" style="margin-top:12px">Gambar berikut dirujuk artikel tetapi filenya tidak ada di server:<br>
        <?php foreach (array_unique($missingImg) as $m): ?><code><?= e($m) ?></code> <?php endforeach; ?>
        <br>Upload folder <code>assets/img/</code> dari paket terbaru.</div>
    <?php endif; ?>

    <ol style="font-size:.9rem;margin:16px 0 16px 18px">
      <li>Periksa hasilnya di halaman <a href="index.php" target="_blank">artikel situs</a> (tekan Ctrl+F5 agar cache browser segar).</li>
      <li><b style="color:#b91c1c">HAPUS FILE refresh-seed.php DARI SERVER</b> setelah selesai.</li>
    </ol>
    <div style="display:flex;gap:10px;flex-wrap:wrap">
      <a class="btn btn-primary" href="index.php" target="_blank">Lihat Situs</a>
      <a class="btn mini" href="admin.php" target="_blank">Masuk Admin Panel</a>
    </div>
  <?php endif; ?>
</div>
</body>
</html>
