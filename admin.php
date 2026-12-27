<?php
/* Admin Panel Sindu Trans — kelola pengaturan, layanan, armada, dan artikel. */
declare(strict_types=1);
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}
define('BASE_PATH', __DIR__);
require __DIR__ . '/config.php';
require __DIR__ . '/inc/helpers.php';

if (empty($_SESSION['admin_logged'])) { header('Location: login.php'); exit; }
if (!db_has_tables()) { header('Location: install.php'); exit; }

$user = $_SESSION['admin_user'] ?? 'admin';

/* ============================ PROSES AKSI POST ============================ */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = (string) ($_POST['action'] ?? '');

    /* Upload gambar dari editor artikel (AJAX) — balas JSON tanpa redirect.
       Berhasil → {ok:true, url:"/uploads/....jpg"} — path absolut, tampil di situs & admin. */
    if ($action === 'upload_image') {
        header('Content-Type: application/json; charset=utf-8');
        $p = handle_upload('image_file', ['png', 'jpg', 'jpeg', 'webp']);
        if ($p !== null) {
            echo json_encode(['ok' => true, 'url' => url($p)]);
        } else {
            http_response_code(400);
            echo json_encode(['ok' => false, 'err' => 'Upload gagal. Gunakan file PNG/JPG/WebP maksimal 3MB.']);
        }
        exit;
    }

    if ($action === 'save_settings') {
        foreach (['site_title', 'tagline', 'phone_display', 'whatsapp_number', 'email', 'address',
                  'hours', 'hero_title', 'hero_lead', 'about_article',
                  'meta_keywords', 'meta_description', 'schema_custom',
                  'lb_name', 'lb_type', 'lb_street', 'lb_city', 'lb_region', 'lb_postal',
                  'lb_lat', 'lb_lng', 'lb_price_range', 'lb_rating', 'lb_reviews'] as $k) {
            if (isset($_POST[$k])) save_setting($k, trim((string) $_POST[$k]));
        }
        foreach (['hide_site_name', 'hide_tagline'] as $k) save_setting($k, isset($_POST[$k]) ? '1' : '0');
        /* Ukuran logo: lebar 60–600, tinggi 20–120 — jaga agar layout tidak rusak */
        foreach ([['logo_width', 275, 60, 600], ['logo_height', 80, 20, 120],
                  ['footer_logo_width', 180, 60, 600], ['footer_logo_height', 55, 20, 120]] as [$k, $d, $min, $max]) {
            $v = (int) ($_POST[$k] ?? $d);
            if ($v < $min || $v > $max) $v = $d;
            save_setting($k, (string) $v);
        }
        /* Warna situs — divalidasi hex; nilai salah otomatis kembali ke bawaan */
        $def = default_settings();
        foreach (['color_accent', 'color_accent_dark', 'color_navy', 'color_navy_2', 'color_gold', 'color_bg'] as $k) {
            save_setting($k, norm_hex((string) ($_POST[$k] ?? ''), $def[$k]));
        }
        if ($p = handle_upload('logo_file', ['png', 'jpg', 'jpeg', 'webp', 'svg']))        save_setting('logo', $p);
        if ($p = handle_upload('footer_logo_file', ['png', 'jpg', 'jpeg', 'webp', 'svg'])) save_setting('footer_logo', $p);
        if ($p = handle_upload('favicon_file', ['png', 'ico', 'svg', 'webp']))             save_setting('favicon', $p);
        if ($p = handle_upload('hero_file', ['png', 'jpg', 'jpeg', 'webp']))               save_setting('hero_img', $p);
        flash('Pengaturan situs berhasil disimpan.');
        header('Location: admin.php?tab=settings&saved=1'); exit;
    }

    if ($action === 'save_service') {
        $id   = (int) ($_POST['id'] ?? 0);
        $title = trim((string) $_POST['title']);
        if ($title === '') { flash('Judul wajib diisi.', 'err'); header('Location: admin.php?tab=layanan'); exit; }
        $slug = trim((string) ($_POST['slug'] ?? ''));
        if ($slug === '') $slug = slugify($title);
        if (!str_ends_with(strtolower($slug), '.html')) $slug .= '.html';
        $slug = unique_slug('services', $slug, $id);
        $data = [$title, $slug, trim((string) ($_POST['price_label'] ?? '')),
                 trim((string) ($_POST['excerpt'] ?? '')), trim((string) ($_POST['article'] ?? '')),
                 isset($_POST['published']) ? 1 : 0, (int) ($_POST['sort_order'] ?? 0)];
        if ($id > 0) {
            $st = db()->prepare('UPDATE services SET title=?, slug=?, price_label=?, excerpt=?, article=?, published=?, sort_order=? WHERE id=?');
            $st->execute([...$data, $id]);
        } else {
            $st = db()->prepare('INSERT INTO services (title, slug, price_label, excerpt, article, published, sort_order) VALUES (?,?,?,?,?,?,?)');
            $st->execute($data);
            $id = (int) db()->lastInsertId();
        }
        if ($p = handle_upload('image_file', ['png', 'jpg', 'jpeg', 'webp'])) {
            $st = db()->prepare('UPDATE services SET image = ? WHERE id = ?');
            $st->execute([$p, $id]);
        }
        flash('Layanan berhasil disimpan.');
        header('Location: admin.php?tab=layanan&saved=1'); exit;
    }

    if ($action === 'delete_service') {
        db()->prepare('DELETE FROM services WHERE id = ?')->execute([(int) $_POST['id']]);
        flash('Layanan dihapus.');
        header('Location: admin.php?tab=layanan'); exit;
    }

    if ($action === 'save_vehicle') {
        $id   = (int) ($_POST['id'] ?? 0);
        $name = trim((string) ($_POST['name'] ?? ''));
        if ($name === '') { flash('Nama armada wajib diisi.', 'err'); header('Location: admin.php?tab=armada'); exit; }
        $slug = trim((string) ($_POST['slug'] ?? ''));
        if ($slug === '') $slug = slugify($name);
        if (!str_ends_with(strtolower($slug), '.html')) $slug .= '.html';
        $slug = unique_slug('vehicles', $slug, $id);
        $data = [$name, $slug, trim((string) ($_POST['category'] ?? '')),
                 max(0, (int) ($_POST['price_lepas'] ?? 0)), max(0, (int) ($_POST['price_driver'] ?? 0)),
                 trim((string) ($_POST['seats'] ?? '')), trim((string) ($_POST['transmission'] ?? '')),
                 trim((string) ($_POST['excerpt'] ?? '')), trim((string) ($_POST['article'] ?? '')),
                 isset($_POST['published']) ? 1 : 0, (int) ($_POST['sort_order'] ?? 0)];
        if ($id > 0) {
            $st = db()->prepare('UPDATE vehicles SET name=?, slug=?, category=?, price_lepas=?, price_driver=?, seats=?, transmission=?, excerpt=?, article=?, published=?, sort_order=? WHERE id=?');
            $st->execute([...$data, $id]);
        } else {
            $st = db()->prepare('INSERT INTO vehicles (name, slug, category, price_lepas, price_driver, seats, transmission, excerpt, article, published, sort_order) VALUES (?,?,?,?,?,?,?,?,?,?,?)');
            $st->execute($data);
            $id = (int) db()->lastInsertId();
        }
        if ($p = handle_upload('image_file', ['png', 'jpg', 'jpeg', 'webp'])) {
            $st = db()->prepare('UPDATE vehicles SET image = ? WHERE id = ?');
            $st->execute([$p, $id]);
        }
        flash('Armada berhasil disimpan.');
        header('Location: admin.php?tab=armada&saved=1'); exit;
    }

    if ($action === 'delete_vehicle') {
        db()->prepare('DELETE FROM vehicles WHERE id = ?')->execute([(int) $_POST['id']]);
        flash('Armada dihapus.');
        header('Location: admin.php?tab=armada'); exit;
    }

    if ($action === 'save_article') {
        $id    = (int) ($_POST['id'] ?? 0);
        $title = trim((string) ($_POST['title'] ?? ''));
        if ($title === '') { flash('Judul wajib diisi.', 'err'); header('Location: admin.php?tab=artikel'); exit; }
        $slug = trim((string) ($_POST['slug'] ?? ''));
        if ($slug === '') $slug = slugify($title);
        if (!str_ends_with(strtolower($slug), '.html')) $slug .= '.html';
        $slug = unique_slug('articles', $slug, $id);
        $data = [$title, $slug, trim((string) ($_POST['excerpt'] ?? '')),
                 trim((string) ($_POST['body'] ?? '')), isset($_POST['published']) ? 1 : 0];
        if ($id > 0) {
            $st = db()->prepare('UPDATE articles SET title=?, slug=?, excerpt=?, body=?, published=? WHERE id=?');
            $st->execute([...$data, $id]);
        } else {
            $st = db()->prepare('INSERT INTO articles (title, slug, excerpt, body, published) VALUES (?,?,?,?,?)');
            $st->execute($data);
        }
        flash('Artikel berhasil disimpan.');
        header('Location: admin.php?tab=artikel&saved=1'); exit;
    }

    if ($action === 'delete_article') {
        db()->prepare('DELETE FROM articles WHERE id = ?')->execute([(int) $_POST['id']]);
        flash('Artikel dihapus.');
        header('Location: admin.php?tab=artikel'); exit;
    }

    if ($action === 'change_password') {
        $cur = (string) ($_POST['current'] ?? '');
        $new = (string) ($_POST['new'] ?? '');
        $cfm = (string) ($_POST['confirm'] ?? '');
        $st = db()->prepare('SELECT * FROM admins WHERE username = ? LIMIT 1');
        $st->execute([$user]);
        $row = $st->fetch();
        if (!$row || !password_verify($cur, $row['password_hash'])) {
            flash('Password sekarang salah.', 'err');
        } elseif (strlen($new) < 8) {
            flash('Password baru minimal 8 karakter.', 'err');
        } elseif ($new !== $cfm) {
            flash('Konfirmasi password tidak sama.', 'err');
        } else {
            db()->prepare('UPDATE admins SET password_hash = ? WHERE id = ?')
                ->execute([password_hash($new, PASSWORD_DEFAULT), $row['id']]);
            flash('Password berhasil diganti.');
        }
        header('Location: admin.php?tab=password'); exit;
    }

    header('Location: admin.php'); exit;
}

/* ============================ AMBIL DATA ============================ */
/* Toolbar editor teks kaya ringan (tanpa CDN) — dipakai berulang */
function rt_toolbar(): void { ?>
<div class="rt-toolbar" role="toolbar">
  <button type="button" data-cmd="bold" title="Tebal"><b>B</b></button>
  <button type="button" data-cmd="italic" title="Miring"><i>I</i></button>
  <button type="button" data-cmd="formatBlock" data-val="h2" title="Judul besar">H2</button>
  <button type="button" data-cmd="formatBlock" data-val="h3" title="Sub-judul">H3</button>
  <button type="button" data-cmd="formatBlock" data-val="p" title="Paragraf">P</button>
  <button type="button" data-cmd="insertUnorderedList" title="Daftar poin">• List</button>
  <button type="button" data-cmd="insertOrderedList" title="Daftar bernomor">1. List</button>
  <button type="button" data-cmd="link" title="Sisipkan tautan">Tautan</button>
  <button type="button" class="rt-img" title="Upload gambar dari komputer & sisipkan ke artikel">Gambar</button>
  <input type="file" accept="image/png,image/jpeg,image/webp" class="rt-imgfile" hidden>
  <button type="button" data-cmd="removeFormat" title="Bersihkan format">✕ Fmt</button>
  <button type="button" data-cmd="undo" title="Urungkan">↶</button>
  <button type="button" data-cmd="redo" title="Ulangi">↷</button>
  <button type="button" class="rt-html" title="Edit kode HTML">HTML</button>
  <span class="rt-count"></span>
</div>
<?php }

$tab = (string) ($_GET['tab'] ?? 'dashboard');
$editId = (int) ($_GET['edit'] ?? ($_GET['id'] ?? 0)); /* tombol Edit mengirim &edit=<id> */

function cnt(string $t): int { return (int) db()->query("SELECT COUNT(*) FROM $t")->fetchColumn(); }

$f = flash();
$logo = s('logo'); $fav = s('favicon'); $hero = s('hero_img');
$flogoCur = s('footer_logo') !== '' ? s('footer_logo') : $logo;
?><!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Panel — Sindu Trans</title>
<meta name="robots" content="noindex,nofollow">
<link rel="icon" href="<?= e(img($fav)) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(url('assets/css/admin.css')) ?>">
</head>
<body class="admin-body">
<div class="topbar">
  <div class="topbar-in">
    <div class="tb-brand"><img src="<?= e(img($logo)) ?>" alt="Logo" onerror="this.style.display='none'"> Sindu Trans <b>Admin</b></div>
    <div class="tb-links">
      <a href="<?= e(url('')) ?>" target="_blank">Lihat Situs ↗</a>
      <span>Halo, <?= e($user) ?></span>
      <a href="logout.php" class="tb-out">Keluar</a>
    </div>
  </div>
</div>
<nav class="admin-nav">
  <div class="admin-nav-in">
    <a class="<?= $tab === 'dashboard' ? 'on' : '' ?>" href="admin.php?tab=dashboard">Dasbor</a>
    <a class="<?= str_starts_with($tab, 'settings') || $tab === 'password' ? 'on' : '' ?>" href="admin.php?tab=settings">Pengaturan Situs</a>
    <a class="<?= str_starts_with($tab, 'layanan') ? 'on' : '' ?>" href="admin.php?tab=layanan">Layanan</a>
    <a class="<?= str_starts_with($tab, 'armada') ? 'on' : '' ?>" href="admin.php?tab=armada">Armada</a>
    <a class="<?= str_starts_with($tab, 'artikel') ? 'on' : '' ?>" href="admin.php?tab=artikel">Artikel</a>
  </div>
</nav>
<main class="admin-main">
<?php if ($f): ?><div class="alert <?= $f['type'] === 'err' ? 'err' : 'ok' ?>"><?= e($f['msg']) ?></div><?php endif; ?>
<?php if (isset($_GET['saved'])): ?><div class="alert ok">Perubahan tersimpan.</div><?php endif; ?>

<?php /* ============================ DASBOR ============================ */
if ($tab === 'dashboard'): ?>
  <h2>Dasbor</h2>
  <div class="stat-cards">
    <div class="stat-c"><b><?= cnt('services') ?></b><span>Layanan</span><a href="admin.php?tab=layanan">Kelola →</a></div>
    <div class="stat-c"><b><?= cnt('vehicles') ?></b><span>Armada</span><a href="admin.php?tab=armada">Kelola →</a></div>
    <div class="stat-c"><b><?= cnt('articles') ?></b><span>Artikel</span><a href="admin.php?tab=artikel">Kelola →</a></div>
    <div class="stat-c"><b>✓</b><span>Logo &amp; Favicon</span><a href="admin.php?tab=settings">Ganti →</a></div>
  </div>
  <div class="panel">
    <h3>Cepat &amp; Praktis</h3>
    <ul class="tips">
      <li><b>Ganti Logo / Favicon / Logo Footer:</b> Pengaturan Situs → bagian <i>Logo &amp; Favicon</i>. Ukuran lebar × tinggi logo header &amp; footer juga bisa diatur di sana (pratinjau langsung) — logo utama memakai format wide 275×80. Format PNG/SVG/WebP/ICO.</li>
      <li><b>Sembunyikan nama situs / slogan:</b> Pengaturan Situs → <i>Tampilan Header</i> — bawaan sudah aktif, cocok saat logo sudah memuat nama usaha.</li>
      <li><b>Ubah Warna Situs:</b> Pengaturan Situs → <i>Warna Situs</i> — pilih warna utama, biru tua, emas, dan latar. Semua tombol, gradien, dan kartu ikut berubah otomatis.</li>
      <li><b>SEO &amp; Google:</b> Pengaturan Situs → <i>SEO Google &amp; LocalBusiness</i> — kata kunci, deskripsi default, data LocalBusiness (alamat, peta, rating) untuk schema JSON-LD otomatis.</li>
      <li><b>Ubah Nomor WhatsApp:</b> Pengaturan Situs → <i>Kontak</i>. Semua tombol WA di seluruh situs ikut berubah otomatis.</li>
      <li><b>Tambah Armada / Layanan baru:</b> klik tab Armada / Layanan → tombol <i>+ Tambah</i>. Halaman baru langsung punya URL slug sendiri.</li>
      <li><b>Keamanan:</b> hapus <code>install.php</code> dari server setelah instalasi, dan ganti password default di menu Pengaturan Situs → Ganti Password.</li>
    </ul>
  </div>

<?php /* ============================ PENGATURAN ============================ */
elseif ($tab === 'settings'): ?>
  <h2>Pengaturan Situs</h2>
  <form method="post" action="admin.php?tab=settings" enctype="multipart/form-data" class="panel">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <input type="hidden" name="action" value="save_settings">
    <h3>Logo &amp; Favicon</h3>
    <div class="grid-2">
      <div class="field">
        <label>Logo utama — format wide (tampil di navbar &amp; admin)</label>
        <div class="up-preview"><?php if ($logo): ?><img id="prevHeader" style="width:<?= px_setting('logo_width', 275, 60, 600) ?>px;height:<?= px_setting('logo_height', 80, 20, 120) ?>px;max-width:100%;object-fit:contain;border-radius:10px;padding:4px;background:repeating-conic-gradient(#dfe6f0 0 25%,#ffffff 0 50%) 0 0/12px 12px" src="<?= e(img($logo)) ?>" alt="logo"><?php endif; ?></div>
        <input type="file" name="logo_file" accept=".png,.jpg,.jpeg,.webp,.svg">
        <p class="mini-note">PNG/SVG/WebP latar transparan paling ideal, format wide (mis. 275×80). Pola kotak-kotak = area transparan; di situs logo tampil apa adanya tanpa latar putih. Saat ini: <code><?= e($logo ?: '(kosong — memakai ikon bawaan)') ?></code></p>
      </div>
      <div class="field">
        <label>Logo footer (kosongkan bila ingin memakai logo utama)</label>
        <div class="up-preview"><?php if ($flogoCur): ?><img id="prevFooter" style="width:<?= px_setting('footer_logo_width', 180, 60, 600) ?>px;height:<?= px_setting('footer_logo_height', 55, 20, 120) ?>px;max-width:100%;object-fit:contain;border-radius:10px;padding:4px;background:repeating-conic-gradient(#dfe6f0 0 25%,#ffffff 0 50%) 0 0/12px 12px" src="<?= e(img($flogoCur)) ?>" alt="logo footer"><?php endif; ?></div>
        <input type="file" name="footer_logo_file" accept=".png,.jpg,.jpeg,.webp,.svg">
        <p class="mini-note">Saat ini: <code><?= e(s('footer_logo') ?: '(kosong — memakai logo utama)') ?></code></p>
      </div>
    </div>
    <div class="grid-2">
      <div class="field">
        <label>Ukuran logo header — lebar × tinggi (px)</label>
        <div class="size-row">
          <input type="number" name="logo_width" id="wHeader" min="60" max="600" value="<?= e(s('logo_width') ?: '275') ?>" aria-label="Lebar logo header">
          <span class="size-x">×</span>
          <input type="number" name="logo_height" id="hHeader" min="20" max="120" value="<?= e(s('logo_height') ?: '80') ?>" aria-label="Tinggi logo header">
        </div>
        <p class="mini-note">Default wide <b>275 × 80</b>. Pratinjau logo utama di atas ikut menyesuaikan langsung. Di ponsel logo otomatis diperkecil agar navbar tetap rapi.</p>
      </div>
      <div class="field">
        <label>Ukuran logo footer — lebar × tinggi (px)</label>
        <div class="size-row">
          <input type="number" name="footer_logo_width" id="wFooter" min="60" max="600" value="<?= e(s('footer_logo_width') ?: '180') ?>" aria-label="Lebar logo footer">
          <span class="size-x">×</span>
          <input type="number" name="footer_logo_height" id="hFooter" min="20" max="120" value="<?= e(s('footer_logo_height') ?: '55') ?>" aria-label="Tinggi logo footer">
        </div>
        <p class="mini-note">Default wide <b>180 × 55</b>. Gambar tidak gepeng &amp; tidak terpotong (object-fit contain).</p>
      </div>
    </div>
    <div class="grid-2">
      <div class="field">
        <label>Favicon (ikon tab browser)</label>
        <div class="up-preview sm"><?php if ($fav): ?><img src="<?= e(img($fav)) ?>" alt="favicon"><?php endif; ?></div>
        <input type="file" name="favicon_file" accept=".png,.ico,.svg,.webp">
        <p class="mini-note">Ukuran persegi (mis. 64×64). Saat ini: <code><?= e($fav ?: '(kosong)') ?></code></p>
      </div>
    </div>
    <div class="field">
      <label>Gambar Hero beranda</label>
      <div class="up-preview wide"><?php if ($hero): ?><img src="<?= e(img($hero)) ?>" alt="hero"><?php endif; ?></div>
      <input type="file" name="hero_file" accept=".png,.jpg,.jpeg,.webp">
      <p class="mini-note">Foto utama di sisi kanan beranda. Saat ini: <code><?= e($hero ?: '(kosong)') ?></code></p>
    </div>
    <h3>Identitas &amp; Kontak</h3>
    <div class="grid-2">
      <div class="field"><label>Judul situs (tab browser / SEO)</label><input type="text" name="site_title" value="<?= e(s('site_title')) ?>"></div>
      <div class="field"><label>Tagline kecil di samping logo</label><input type="text" name="tagline" value="<?= e(s('tagline')) ?>"></div>
      <div class="field"><label>Nomor WhatsApp (format 62xxx)</label><input type="text" name="whatsapp_number" value="<?= e(s('whatsapp_number')) ?>"></div>
      <div class="field"><label>Nomor tampil di layar</label><input type="text" name="phone_display" value="<?= e(s('phone_display')) ?>"></div>
      <div class="field"><label>Email</label><input type="text" name="email" value="<?= e(s('email')) ?>"></div>
      <div class="field"><label>Alamat operasional</label><input type="text" name="address" value="<?= e(s('address')) ?>"></div>
      <div class="field"><label>Jam operasional</label><input type="text" name="hours" value="<?= e(s('hours')) ?>"></div>
    </div>
    <h3>Teks Beranda</h3>
    <div class="field"><label>Judul hero (boleh berisi tag &lt;em&gt; &amp; &lt;b&gt;)</label><input type="text" name="hero_title" value="<?= e(s('hero_title')) ?>"></div>
    <div class="field"><label>Paragraf hero (boleh berisi &lt;b&gt;)</label><textarea name="hero_lead" rows="3"><?= e(s('hero_lead')) ?></textarea></div>
    <h3>Tampilan Header</h3>
    <label class="chk"><input type="checkbox" name="hide_site_name" <?= s('hide_site_name') === '1' ? 'checked' : '' ?>> Sembunyikan nama situs di header &amp; footer (tampilkan logo saja)</label>
    <label class="chk"><input type="checkbox" name="hide_tagline" <?= s('hide_tagline') === '1' ? 'checked' : '' ?>> Sembunyikan slogan / tagline situs</label>
    <h3>Warna Situs</h3>
    <div class="grid-2">
      <div class="field"><label>Warna utama (tombol, aksen, harga)</label><div class="color-row"><input type="color" name="color_accent" value="<?= e(norm_hex(s('color_accent'), '#f97316')) ?>"><code><?= e(norm_hex(s('color_accent'), '#f97316')) ?></code></div></div>
      <div class="field"><label>Warna utama gelap (hover, teks aksen)</label><div class="color-row"><input type="color" name="color_accent_dark" value="<?= e(norm_hex(s('color_accent_dark'), '#ea580c')) ?>"><code><?= e(norm_hex(s('color_accent_dark'), '#ea580c')) ?></code></div></div>
      <div class="field"><label>Biru tua 1 (judul, gradien hero)</label><div class="color-row"><input type="color" name="color_navy" value="<?= e(norm_hex(s('color_navy'), '#0e2247')) ?>"><code><?= e(norm_hex(s('color_navy'), '#0e2247')) ?></code></div></div>
      <div class="field"><label>Biru tua 2 (gradien hero &amp; kontak)</label><div class="color-row"><input type="color" name="color_navy_2" value="<?= e(norm_hex(s('color_navy_2'), '#16336b')) ?>"><code><?= e(norm_hex(s('color_navy_2'), '#16336b')) ?></code></div></div>
      <div class="field"><label>Warna emas (bintang, sorotan hero)</label><div class="color-row"><input type="color" name="color_gold" value="<?= e(norm_hex(s('color_gold'), '#fbbf24')) ?>"><code><?= e(norm_hex(s('color_gold'), '#fbbf24')) ?></code></div></div>
      <div class="field"><label>Warna latar halaman</label><div class="color-row"><input type="color" name="color_bg" value="<?= e(norm_hex(s('color_bg'), '#f5f7fb')) ?>"><code><?= e(norm_hex(s('color_bg'), '#f5f7fb')) ?></code></div></div>
    </div>
    <button type="button" class="btn mini" id="resetColors">Kembalikan ke warna bawaan</button>
    <p class="mini-note">Warna berlaku di seluruh halaman setelah disimpan — termasuk tombol, gradien hero, footer, kartu, dan tint aksen. Kode hex juga bisa dibaca dari kotak kecil di samping pemilih warna.</p>
    <h3>SEO Google &amp; LocalBusiness</h3>
    <div class="field"><label>Kata kunci / meta keywords (pisahkan dengan koma)</label><textarea name="meta_keywords" rows="2" placeholder="sewa mobil jogja, rental mobil yogyakarta, sewa motor jogja, ..."><?= e(s('meta_keywords')) ?></textarea></div>
    <div class="field"><label>Meta description default (dipakai bila halaman tidak punya deskripsi khusus)</label><textarea name="meta_description" rows="2"><?= e(s('meta_description')) ?></textarea></div>
    <div class="grid-2">
      <div class="field"><label>Nama bisnis (schema LocalBusiness)</label><input type="text" name="lb_name" value="<?= e(s('lb_name')) ?>"></div>
      <div class="field"><label>Tipe bisnis (schema.org)</label>
        <select name="lb_type">
          <?php foreach (['AutoRental', 'TravelAgency', 'LocalBusiness', 'Store', 'Organization'] as $t): ?>
          <option value="<?= $t ?>" <?= s('lb_type') === $t ? 'selected' : '' ?>><?= $t ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="field"><label>Alamat jalan</label><input type="text" name="lb_street" value="<?= e(s('lb_street')) ?>" placeholder="Jl. Malioboro No. 1"></div>
      <div class="field"><label>Kota</label><input type="text" name="lb_city" value="<?= e(s('lb_city')) ?>"></div>
      <div class="field"><label>Provinsi</label><input type="text" name="lb_region" value="<?= e(s('lb_region')) ?>"></div>
      <div class="field"><label>Kode pos</label><input type="text" name="lb_postal" value="<?= e(s('lb_postal')) ?>"></div>
      <div class="field"><label>Latitude (opsional)</label><input type="text" name="lb_lat" value="<?= e(s('lb_lat')) ?>" placeholder="-7.7956"></div>
      <div class="field"><label>Longitude (opsional)</label><input type="text" name="lb_lng" value="<?= e(s('lb_lng')) ?>" placeholder="110.3695"></div>
      <div class="field"><label>Kisaran harga (priceRange)</label><input type="text" name="lb_price_range" value="<?= e(s('lb_price_range')) ?>" placeholder="Rp 70.000 - Rp 3.500.000"></div>
      <div class="field"><label>Rating 0–5 (opsional)</label><input type="text" name="lb_rating" value="<?= e(s('lb_rating')) ?>" placeholder="5.0"></div>
      <div class="field"><label>Jumlah ulasan (opsional)</label><input type="text" name="lb_reviews" value="<?= e(s('lb_reviews')) ?>" placeholder="mis. 120"></div>
    </div>
    <div class="field"><label>Schema JSON-LD kustom (opsional — menimpa schema otomatis; harus JSON valid)</label><textarea name="schema_custom" rows="6" placeholder='"@context":"https://schema.org", ...'><?= e(s('schema_custom')) ?></textarea></div>
    <p class="mini-note">JSON-LD <b>LocalBusiness/AutoRental + WebSite</b> otomatis ditambahkan di &lt;head&gt; setiap halaman dari data di atas. Rating &amp; ulasan hanya dipakai bila keduanya diisi.</p>
    <h3>Teks Profil (halaman Tentang Kami, bagian bawah)</h3>
    <div class="rt">
      <?php rt_toolbar(); ?>
      <div class="rt-view" contenteditable="true"></div>
      <textarea name="about_article" rows="10" class="rt-src" hidden><?= e(s('about_article')) ?></textarea>
    </div>
    <button class="btn btn-primary" type="submit">Simpan Pengaturan</button>
  </form>

  <h2 style="margin-top:34px">Ganti Password</h2>
  <form method="post" action="admin.php?tab=password" class="panel">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <input type="hidden" name="action" value="change_password">
    <div class="grid-2">
      <div class="field"><label>Password sekarang</label><input type="password" name="current" required></div>
      <div class="field"><label>Password baru (min. 8 karakter)</label><input type="password" name="new" required></div>
      <div class="field"><label>Konfirmasi password baru</label><input type="password" name="confirm" required></div>
    </div>
    <button class="btn btn-primary" type="submit">Ganti Password</button>
  </form>

<?php /* ============================ LAYANAN ============================ */
elseif ($tab === 'layanan' && !isset($_GET['edit'])): $rows = db()->query('SELECT * FROM services ORDER BY sort_order, id')->fetchAll(); ?>
  <div class="list-head"><h2>Layanan</h2><a class="btn btn-primary" href="admin.php?tab=layanan&edit=0">+ Tambah Layanan</a></div>
  <table class="tbl">
    <thead><tr><th>#</th><th>Judul</th><th>Slug URL</th><th>Harga</th><th>Tampil</th><th>Aksi</th></tr></thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td><?= (int) $r['sort_order'] ?></td>
        <td><b><?= e($r['title']) ?></b></td>
        <td><a href="<?= e(url($r['slug'])) ?>" target="_blank">/<?= e($r['slug']) ?> ↗</a></td>
        <td><?= e($r['price_label']) ?></td>
        <td><?= $r['published'] ? 'Ya' : 'Draf' ?></td>
        <td class="acts">
          <a class="btn mini" href="admin.php?tab=layanan&edit=<?= (int) $r['id'] ?>">Edit</a>
          <form method="post" onsubmit="return confirm('Hapus layanan ini?')">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="action" value="delete_service">
            <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
            <button class="btn mini danger">Hapus</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>

<?php elseif ($tab === 'layanan'): $r = $editId > 0 ? db()->query('SELECT * FROM services WHERE id=' . $editId)->fetch() : null; ?>
  <div class="list-head"><h2><?= $r ? 'Edit Layanan' : 'Tambah Layanan' ?></h2><a class="btn mini" href="admin.php?tab=layanan">← Kembali</a></div>
  <form method="post" enctype="multipart/form-data" class="panel">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <input type="hidden" name="action" value="save_service">
    <input type="hidden" name="id" value="<?= $r ? (int) $r['id'] : 0 ?>">
    <div class="grid-2">
      <div class="field"><label>Judul</label><input type="text" name="title" id="fTitle" required value="<?= e($r['title'] ?? '') ?>"></div>
      <div class="field"><label>Slug URL (otomatis jika kosong)</label><input type="text" name="slug" value="<?= e($r['slug'] ?? '') ?>" placeholder="sewa-mobil-jogja-lepas-kunci.html"></div>
      <div class="field"><label>Harga (teks pendek)</label><input type="text" name="price_label" value="<?= e($r['price_label'] ?? '') ?>" placeholder="Mulai Rp 250rb/hari"></div>
      <div class="field"><label>Urutan tampil</label><input type="number" name="sort_order" value="<?= (int) ($r['sort_order'] ?? 99) ?>"></div>
    </div>
    <div class="field"><label>Ringkasan (tampil di kartu &amp; meta Google)</label><textarea name="excerpt" rows="3"><?= e($r['excerpt'] ?? '') ?></textarea></div>
    <div class="field"><label>Gambar <?= $r ? '(biarkan kosong bila tetap pakai yang sekarang: <code>' . e($r['image'] ?: '-') . '</code>)' : '' ?></label>
      <input type="file" name="image_file" accept=".png,.jpg,.jpeg,.webp">
    </div>
    <div class="field"><label>Artikel lengkap — editor teks kaya</label>
      <div class="rt">
        <?php rt_toolbar(); ?>
        <div class="rt-view" contenteditable="true"></div>
        <textarea name="article" rows="24" class="rt-src" hidden><?= e($r['article'] ?? '') ?></textarea>
      </div>
    </div>
    <label class="chk"><input type="checkbox" name="published" <?= (!isset($r['published']) || $r['published']) ? 'checked' : '' ?>> Tampilkan di situs</label>
    <button class="btn btn-primary" type="submit">Simpan Layanan</button>
  </form>

<?php /* ============================ ARMADA ============================ */
elseif ($tab === 'armada' && !isset($_GET['edit'])): $rows = db()->query('SELECT * FROM vehicles ORDER BY sort_order, id')->fetchAll(); ?>
  <div class="list-head"><h2>Armada</h2><a class="btn btn-primary" href="admin.php?tab=armada&edit=0">+ Tambah Armada</a></div>
  <table class="tbl">
    <thead><tr><th>#</th><th>Unit</th><th>Slug URL</th><th>Lepas Kunci</th><th>Dengan Driver</th><th>Tampil</th><th>Aksi</th></tr></thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td><?= (int) $r['sort_order'] ?></td>
        <td><b><?= e($r['name']) ?></b><br><span class="mini-note"><?= e($r['category']) ?></span></td>
        <td><a href="<?= e(url($r['slug'])) ?>" target="_blank">/<?= e($r['slug']) ?> ↗</a></td>
        <td><?= (int) $r['price_lepas'] > 0 ? rp($r['price_lepas']) : '—' ?></td>
        <td><?= rp($r['price_driver']) ?></td>
        <td><?= $r['published'] ? 'Ya' : 'Draf' ?></td>
        <td class="acts">
          <a class="btn mini" href="admin.php?tab=armada&edit=<?= (int) $r['id'] ?>">Edit</a>
          <form method="post" onsubmit="return confirm('Hapus armada ini?')">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="action" value="delete_vehicle">
            <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
            <button class="btn mini danger">Hapus</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>

<?php elseif ($tab === 'armada'): $r = $editId > 0 ? db()->query('SELECT * FROM vehicles WHERE id=' . $editId)->fetch() : null; ?>
  <div class="list-head"><h2><?= $r ? 'Edit Armada' : 'Tambah Armada' ?></h2><a class="btn mini" href="admin.php?tab=armada">← Kembali</a></div>
  <form method="post" enctype="multipart/form-data" class="panel">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <input type="hidden" name="action" value="save_vehicle">
    <input type="hidden" name="id" value="<?= $r ? (int) $r['id'] : 0 ?>">
    <div class="grid-2">
      <div class="field"><label>Nama unit</label><input type="text" name="name" id="fTitle" required value="<?= e($r['name'] ?? '') ?>" placeholder="Toyota Avanza"></div>
      <div class="field"><label>Slug URL (otomatis jika kosong)</label><input type="text" name="slug" value="<?= e($r['slug'] ?? '') ?>" placeholder="sewa-avanza-jogja.html"></div>
      <div class="field"><label>Kategori</label><input type="text" name="category" value="<?= e($r['category'] ?? '') ?>" placeholder="MPV 7 Penumpang"></div>
      <div class="field"><label>Urutan tampil</label><input type="number" name="sort_order" value="<?= (int) ($r['sort_order'] ?? 99) ?>"></div>
      <div class="field"><label>Harga lepas kunci /hari (isi 0 bila hanya dengan driver)</label><input type="number" name="price_lepas" value="<?= (int) ($r['price_lepas'] ?? 0) ?>"></div>
      <div class="field"><label>Harga dengan driver /hari</label><input type="number" name="price_driver" value="<?= (int) ($r['price_driver'] ?? 0) ?>"></div>
      <div class="field"><label>Kapasitas</label><input type="text" name="seats" value="<?= e($r['seats'] ?? '') ?>" placeholder="7 penumpang"></div>
      <div class="field"><label>Transmisi</label><input type="text" name="transmission" value="<?= e($r['transmission'] ?? '') ?>" placeholder="Matic"></div>
    </div>
    <div class="field"><label>Ringkasan (tampil di kartu &amp; meta Google)</label><textarea name="excerpt" rows="3"><?= e($r['excerpt'] ?? '') ?></textarea></div>
    <div class="field"><label>Foto unit <?= $r ? '(biarkan kosong bila tetap pakai yang sekarang: <code>' . e($r['image'] ?: '-') . '</code>)' : '' ?></label>
      <input type="file" name="image_file" accept=".png,.jpg,.jpeg,.webp">
    </div>
    <div class="field"><label>Artikel lengkap — editor teks kaya</label>
      <div class="rt">
        <?php rt_toolbar(); ?>
        <div class="rt-view" contenteditable="true"></div>
        <textarea name="article" rows="24" class="rt-src" hidden><?= e($r['article'] ?? '') ?></textarea>
      </div>
    </div>
    <label class="chk"><input type="checkbox" name="published" <?= (!isset($r['published']) || $r['published']) ? 'checked' : '' ?>> Tampilkan di situs</label>
    <button class="btn btn-primary" type="submit">Simpan Armada</button>
  </form>

<?php /* ============================ ARTIKEL ============================ */
elseif ($tab === 'artikel' && !isset($_GET['edit'])): $rows = db()->query('SELECT * FROM articles ORDER BY id DESC')->fetchAll(); ?>
  <div class="list-head"><h2>Artikel</h2><a class="btn btn-primary" href="admin.php?tab=artikel&edit=0">+ Tambah Artikel</a></div>
  <table class="tbl">
    <thead><tr><th>Judul</th><th>Slug URL</th><th>Isi</th><th>Tampil</th><th>Aksi</th></tr></thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td><b><?= e($r['title']) ?></b></td>
        <td><a href="<?= e(url($r['slug'])) ?>" target="_blank">/<?= e($r['slug']) ?> ↗</a></td>
        <td><?= mb_strlen(trim((string) $r['body'])) > 40 ? '<b style="color:#15803d">✓ terisi</b>' : '<b style="color:#b91c1c">⚠ KOSONG</b>' ?></td>
        <td><?= $r['published'] ? 'Ya' : 'Draf' ?></td>
        <td class="acts">
          <a class="btn mini" href="admin.php?tab=artikel&edit=<?= (int) $r['id'] ?>">Edit</a>
          <form method="post" onsubmit="return confirm('Hapus artikel ini?')">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="action" value="delete_article">
            <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
            <button class="btn mini danger">Hapus</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>

<?php elseif ($tab === 'artikel'): $r = $editId > 0 ? db()->query('SELECT * FROM articles WHERE id=' . $editId)->fetch() : null; ?>
  <div class="list-head"><h2><?= $r ? 'Edit Artikel' : 'Tambah Artikel' ?></h2><a class="btn mini" href="admin.php?tab=artikel">← Kembali</a></div>
  <form method="post" class="panel">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <input type="hidden" name="action" value="save_article">
    <input type="hidden" name="id" value="<?= $r ? (int) $r['id'] : 0 ?>">
    <div class="grid-2">
      <div class="field"><label>Judul</label><input type="text" name="title" id="fTitle" required value="<?= e($r['title'] ?? '') ?>"></div>
      <div class="field"><label>Slug URL (otomatis jika kosong)</label><input type="text" name="slug" value="<?= e($r['slug'] ?? '') ?>"></div>
    </div>
    <div class="field"><label>Ringkasan</label><textarea name="excerpt" rows="3"><?= e($r['excerpt'] ?? '') ?></textarea></div>
    <div class="field"><label>Isi artikel — editor teks kaya</label>
      <div class="rt">
        <?php rt_toolbar(); ?>
        <div class="rt-view" contenteditable="true"></div>
        <textarea name="body" rows="24" class="rt-src" hidden><?= e($r['body'] ?? '') ?></textarea>
      </div>
    </div>
    <label class="chk"><input type="checkbox" name="published" <?= (!isset($r['published']) || $r['published']) ? 'checked' : '' ?>> Tampilkan di situs</label>
    <button class="btn btn-primary" type="submit">Simpan Artikel</button>
  </form>

<?php else: ?>
  <h2>Halaman tidak ditemukan</h2>
  <p><a class="btn mini" href="admin.php">← Kembali ke dasbor</a></p>
<?php endif; ?>
</main>
<script>
/* Editor teks kaya ringan tanpa CDN — menyimpan HTML ke textarea asli */
document.querySelectorAll('.rt').forEach(wrap => {
  const view  = wrap.querySelector('.rt-view');
  const src   = wrap.querySelector('.rt-src');
  const count = wrap.querySelector('.rt-count');
  const sync  = () => {
    src.value = view.innerHTML;
    if (count) count.textContent = '≈ ' + (view.textContent.trim().split(/\s+/).filter(Boolean).length) + ' kata';
  };
  view.innerHTML = src.value;
  view.addEventListener('input', sync);
  sync();
  wrap.querySelectorAll('[data-cmd]').forEach(b => {
    b.addEventListener('click', ev => {
      ev.preventDefault();
      view.focus();
      const c = b.dataset.cmd;
      if (c === 'formatBlock') document.execCommand('formatBlock', false, b.dataset.val || 'p');
      else if (c === 'link') {
        const u = prompt('Masukkan URL tautan:', 'https://');
        if (u) document.execCommand('createLink', false, u);
      } else document.execCommand(c, false, null);
      sync();
    });
  });
  const htmlBtn = wrap.querySelector('.rt-html');
  if (htmlBtn) htmlBtn.addEventListener('click', ev => {
    ev.preventDefault();
    if (src.hidden) {
      /* mode visual → tampilkan kode HTML */
      sync();
      src.hidden = false; view.style.display = 'none';
      htmlBtn.textContent = 'Visual';
    } else {
      /* mode HTML → kembali ke visual */
      view.innerHTML = src.value;
      src.hidden = true; view.style.display = '';
      htmlBtn.textContent = 'HTML';
    }
  });
  /* Upload gambar dari komputer (tombol, tempel Ctrl+V, atau tarik-lepas) →
     tersimpan di uploads/ → disisipkan sebagai <figure> siap gaya artikel. */
  const imgBtn = wrap.querySelector('.rt-img');
  const imgFile = wrap.querySelector('.rt-imgfile');
  const insertImage = url => {
    view.focus();
    const html = '<figure><img src="' + url + '" class="a-img" alt="gambar artikel" loading="lazy"><figcaption>Keterangan gambar — klik untuk mengedit</figcaption></figure>';
    let ok = false;
    try { ok = document.execCommand('insertHTML', false, html); } catch (e) {}
    if (!ok) view.insertAdjacentHTML('beforeend', html);
    sync();
  };
  const uploadFile = file => {
    if (!file) return;
    const oldLabel = imgBtn ? imgBtn.textContent : '';
    if (imgBtn) imgBtn.textContent = 'Mengunggah…';
    const csrfEl = (wrap.closest('form') || document).querySelector('input[name="csrf"]');
    const fd = new FormData();
    fd.append('action', 'upload_image');
    fd.append('csrf', csrfEl ? csrfEl.value : '');
    fd.append('image_file', file);
    fetch('admin.php', { method: 'POST', body: fd, credentials: 'same-origin' })
      .then(r => r.text().then(t => ({ st: r.status, t })))
      .then(({ st, t }) => {
        if (imgBtn) imgBtn.textContent = oldLabel;
        let j = null;
        try { j = JSON.parse(t); } catch (e) {}
        if (j && j.ok) { insertImage(j.url); return; }
        alert(st === 403
          ? 'Sesi login tidak valid — muat ulang halaman (F5) lalu coba lagi.'
          : ((j && j.err) || ('Upload gambar gagal (kode ' + st + '). Gunakan PNG/JPG/WebP maksimal 3MB.')));
      })
      .catch(() => {
        if (imgBtn) imgBtn.textContent = oldLabel;
        alert('Upload gambar gagal — periksa koneksi internet lalu coba lagi.');
      });
  };
  if (imgBtn && imgFile) {
    imgBtn.addEventListener('click', ev => { ev.preventDefault(); imgFile.click(); });
    imgFile.addEventListener('change', () => { const f = imgFile.files[0]; imgFile.value = ''; uploadFile(f); });
  }
  /* Tempel (Ctrl+V) gambar langsung dari clipboard */
  view.addEventListener('paste', ev => {
    const fs = ev.clipboardData && ev.clipboardData.files;
    if (!fs || !fs.length) return;
    const f = Array.prototype.find.call(fs, x => x.type && x.type.indexOf('image/') === 0);
    if (f) { ev.preventDefault(); uploadFile(f); }
  });
  /* Tarik-lepas berkas gambar ke editor */
  view.addEventListener('dragover', ev => ev.preventDefault());
  view.addEventListener('drop', ev => {
    const fs = ev.dataTransfer && ev.dataTransfer.files;
    if (!fs || !fs.length) return;
    const f = Array.prototype.find.call(fs, x => x.type && x.type.indexOf('image/') === 0);
    if (f) { ev.preventDefault(); uploadFile(f); }
  });
  const form = wrap.closest('form');
  if (form) form.addEventListener('submit', ev => {
    sync();
    /* Cegah kehilangan isi: konfirmasi bila artikel disimpan dalam keadaan kosong */
    if ((src.name === 'body' || src.name === 'article' || src.name === 'about_article') && !src.value.trim()) {
      if (!confirm('Isi artikel masih kosong — yakin ingin menyimpan? Isi lama yang sudah ada di situs akan hilang.')) ev.preventDefault();
    }
  });
});
/* Pratinjau ukuran logo header/footer (lebar × tinggi) mengikuti input angka (langsung) */
const clampV = (v, min, max, d) => Math.max(min, Math.min(max, parseInt(v, 10) || d));
const wH = document.getElementById('wHeader'), hH = document.getElementById('hHeader'), pH = document.getElementById('prevHeader');
if (hH && pH) hH.addEventListener('input', () => { pH.style.height = clampV(hH.value, 20, 120, 80) + 'px'; });
if (wH && pH) wH.addEventListener('input', () => { pH.style.width = clampV(wH.value, 60, 600, 275) + 'px'; });
const wF = document.getElementById('wFooter'), hF = document.getElementById('hFooter'), pF = document.getElementById('prevFooter');
if (hF && pF) hF.addEventListener('input', () => { pF.style.height = clampV(hF.value, 20, 120, 55) + 'px'; });
if (wF && pF) wF.addEventListener('input', () => { pF.style.width = clampV(wF.value, 60, 600, 180) + 'px'; });
/* Warna situs: label hex mengikuti pemilih warna + tombol reset ke bawaan */
const DEF_COLORS = {color_accent:'#f97316', color_accent_dark:'#ea580c', color_navy:'#0e2247', color_navy_2:'#16336b', color_gold:'#fbbf24', color_bg:'#f5f7fb'};
document.querySelectorAll('.color-row input[type=color]').forEach(c => {
  const code = c.parentElement.querySelector('code');
  c.addEventListener('input', () => { if (code) code.textContent = c.value; });
});
const rc = document.getElementById('resetColors');
if (rc) rc.addEventListener('click', () => {
  Object.entries(DEF_COLORS).forEach(([k, v]) => {
    const el = document.querySelector('input[name="' + k + '"]');
    if (el) { el.value = v; el.dispatchEvent(new Event('input')); }
  });
});
/* isi slug otomatis dari judul bila kolom slug masih kosong */
(function () {
  const t = document.getElementById('fTitle');
  const s = document.querySelector('input[name="slug"]');
  if (!t || !s) return;
  t.addEventListener('input', () => {
    if (s.dataset.touched) return;
    s.placeholder = t.value.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '') + '.html';
  });
  s.addEventListener('input', () => { s.dataset.touched = '1'; });
})();
</script>
</body>
</html>
