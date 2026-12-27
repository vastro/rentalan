<?php
/* Helper bersama: database, setting, URL, upload. Dipakai front & admin. */

if (!defined('BASE_PATH')) define('BASE_PATH', __DIR__ . '/..');

function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $opt = [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC];
        if (DB_DRIVER === 'sqlite') {
            $pdo = new PDO('sqlite:' . SQLITE_PATH, null, null, $opt);
        } else {
            $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
                           DB_USER, DB_PASS, $opt);
        }
    }
    return $pdo;
}

function db_has_tables(): bool {
    try {
        if (DB_DRIVER === 'sqlite') {
            $st = db()->query("SELECT COUNT(*) c FROM sqlite_master WHERE type='table' AND name='settings'");
        } else {
            $st = db()->query("SHOW TABLES LIKE 'settings'");
        }
        return (bool) $st->fetchColumn();
    } catch (Throwable $e) { return false; }
}

function default_settings(): array {
    return [
        'site_title'      => 'Sindu Trans — Sewa Mobil & Motor di Yogyakarta | Mulai Rp 250rb/Hari',
        'tagline'         => 'RENT · YOGYAKARTA',
        'phone_display'   => '+62 878-2960-9156',
        'whatsapp_number' => '6287829609156',
        'email'           => 'info@sindutrans.id',
        'address'         => 'Yogyakarta, Daerah Istimewa Yogyakarta',
        'hours'           => 'Setiap hari 06.00–21.00 WIB · antar-jemput mengikuti jadwal Anda',
        'hero_title'      => 'Jelajahi Jogja <em>Sebebas-Bebasnya</em> Bersama Sindu Trans',
        'hero_lead'       => 'Sewa mobil lepas kunci mulai <b>Rp 250rb/hari</b>, motor mulai <b>Rp 70rb/hari</b>, dan penginapan mulai <b>Rp 150rb/malam</b>. Unit terawat, proses cepat, dan siap mengantar Anda ke Malioboro, Borobudur, Prambanan, hingga pantai-pantai eksotis Gunung Kidul.',
        'hero_img'        => 'assets/img/hero.jpg',
        'logo'            => 'assets/img/logo-wide.webp',
        'logo_width'      => '275',
        'logo_height'     => '80',
        'footer_logo'     => '',
        'footer_logo_width'  => '180',
        'footer_logo_height' => '55',
        'hide_site_name'  => '1',
        'hide_tagline'    => '1',
        'favicon'         => 'assets/img/favicon.png',
        'color_accent'      => '#f97316',
        'color_accent_dark' => '#ea580c',
        'color_navy'        => '#0e2247',
        'color_navy_2'      => '#16336b',
        'color_gold'        => '#fbbf24',
        'color_bg'          => '#f5f7fb',
        'meta_keywords'   => '',
        'meta_description' => '',
        'schema_custom'   => '',
        'lb_name'         => 'Sindu Trans',
        'lb_type'         => 'AutoRental',
        'lb_street'       => '',
        'lb_city'         => 'Yogyakarta',
        'lb_region'       => 'Daerah Istimewa Yogyakarta',
        'lb_postal'       => '',
        'lb_lat'          => '',
        'lb_lng'          => '',
        'lb_price_range'  => '',
        'lb_rating'       => '',
        'lb_reviews'      => '',
        'about_article'   => '<p>Berawal dari kebiasaan membantu tetangga mengantar tamu dari Stasiun Tugu, Sindu Trans tumbuh menjadi penyedia transportasi tepercaya di Yogyakarta.</p>',
    ];
}

function settings(): array {
    static $s = null;
    if ($s === null) {
        $s = default_settings();
        try {
            foreach (db()->query('SELECT skey, svalue FROM settings') as $r) {
                if ($r['svalue'] !== '' && $r['svalue'] !== null) $s[$r['skey']] = $r['svalue'];
            }
        } catch (Throwable $e) { /* belum terinstal */ }
    }
    return $s;
}

function s(string $key, string $default = ''): string {
    $v = settings()[$key] ?? $default;
    return is_string($v) ? $v : '';
}

function e(?string $str): string {
    return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}

/** URL internal: url('layanan') → /layanan  (dengan BASE_URL bila di subfolder) */
function url(string $slug = ''): string {
    if ($slug === '') return BASE_URL . '/';
    return BASE_URL . '/' . ltrim($slug, '/');
}

/** Sumber gambar: path lokal diberi cache-buster, URL absolut dibiarkan. */
function img(string $path): string {
    if ($path === '') return '';
    if (preg_match('#^https?://#', $path)) return $path;
    $u = url($path);
    $f = BASE_PATH . '/' . ltrim($path, '/');
    if (is_file($f)) $u .= '?v=' . filemtime($f);
    return $u;
}

/** HTML isi artikel: path gambar relatif (src="assets/...", src='uploads/...', atau src tanpa kutip)
    dijadikan absolut + cache-buster agar gambar selalu tampil di URL mana pun (detail, subfolder, admin).
    Src absolut (http/https, /root, data:) dibiarkan apa adanya. */
function article_body_html(string $html): string {
    if ($html === '' || !str_contains($html, '<img')) return $html;
    $fix = function (array $m): string {
        $src = trim($m[2]);
        if ($src === '' || preg_match('~^(https?://|/|data:)~i', $src)) return $m[0];
        return $m[1] . img($src) . $m[3];
    };
    /* src="..." (bentuk paling umum, dipakai seed & editor admin) */
    $out = preg_replace_callback('#(<img[^>]*?\ssrc\s*=\s*")([^"]+)(")#i', $fix, $html);
    /* src='...' — hasil tempel dari beberapa editor */
    if (is_string($out)) $out = preg_replace_callback("#(<img[^>]*?\ssrc\s*=\s*')([^']+)(')#i", $fix, $out);
    /* src=... tanpa kutip */
    if (is_string($out)) $out = preg_replace_callback('#(<img[^>]*?\ssrc\s*=\s*)([a-z0-9_\-./]+)([\s>])#i', $fix, $out);
    return is_string($out) ? $out : $html;
}

/** Ukuran logo (px) dari setting — tinggi 20–120, lebar 60–600, agar layout tidak rusak. */
function px_setting(string $key, int $fallback, int $min = 20, int $max = 120): int {
    $v = (int) s($key, (string) $fallback);
    if ($v < $min || $v > $max) $v = $fallback;
    return $v;
}

/* ===================== UTIL WARNA SITUS ===================== */

/** Normalisasi warna hex (#rgb / #rrggbb). Return fallback bila tidak valid. */
function norm_hex(string $v, string $fallback = ''): string {
    $v = trim($v);
    if (preg_match('/^#([0-9a-fA-F]{3})$/', $v, $m)) {
        $v = '#' . $m[1][0] . $m[1][0] . $m[1][1] . $m[1][1] . $m[1][2] . $m[1][2];
    }
    if (preg_match('/^#[0-9a-fA-F]{6}$/', $v)) return strtolower($v);
    return $fallback;
}

function hex_rgb(string $hex): array {
    return [(int) hexdec(substr($hex, 1, 2)), (int) hexdec(substr($hex, 3, 2)), (int) hexdec(substr($hex, 5, 2))];
}

/** Campur dua warna; $w = bobot warna $a (0–1). */
function mix_hex(string $a, string $b, float $w): string {
    [$r1, $g1, $b1] = hex_rgb($a); [$r2, $g2, $b2] = hex_rgb($b);
    return sprintf('#%02x%02x%02x',
        (int) round($r1 * $w + $r2 * (1 - $w)),
        (int) round($g1 * $w + $g2 * (1 - $w)),
        (int) round($b1 * $w + $b2 * (1 - $w)));
}

/**
 * Override CSS variabel warna situs dari setting admin.
 * Ditempel setelah style.css & style-extra.css sehingga mengganti semua warna
 * aksen, biru tua, latar, gradien hero/footer, dan tint kartu secara konsisten.
 */
function site_color_css(): string {
    $accent  = norm_hex(s('color_accent'), '#f97316');
    $acDark  = norm_hex(s('color_accent_dark'), '#ea580c');
    $navy    = norm_hex(s('color_navy'), '#0e2247');
    $navy2   = norm_hex(s('color_navy_2'), '#16336b');
    $gold    = norm_hex(s('color_gold'), '#fbbf24');
    $bg      = norm_hex(s('color_bg'), '#f5f7fb');

    $tintBg   = mix_hex($accent, '#ffffff', 0.07);   /* latar lembut kartu/eyebrow */
    $tintLine = mix_hex($accent, '#ffffff', 0.25);   /* garis/border tint */
    $navyDeep = mix_hex('#000000', $navy, 0.5);      /* footer lebih gelap */
    [$ar, $ag, $ab] = hex_rgb($accent);

    return <<<CSS
:root{--accent:{$accent};--accent-dark:{$acDark};--navy:{$navy};--navy-2:{$navy2};--gold:{$gold};--bg:{$bg};--tint-bg:{$tintBg};--tint-line:{$tintLine};--navy-deep:{$navyDeep}}
.eyebrow{background:var(--tint-bg);border-color:var(--tint-line)}
.hero .eyebrow,.page-hero .eyebrow{background:rgba(255,255,255,.1);border-color:rgba(255,255,255,.22)}
.card .ic{background:var(--tint-bg)}
.card .price,.card.svc .price{background:var(--tint-bg);border-color:var(--tint-line)}
.card:hover{border-color:var(--tint-line)}
.faq details[open]{border-color:var(--tint-line)}
.article blockquote{background:var(--tint-bg);border-left-color:var(--accent)}
.article .a-badge{background:var(--tint-bg);color:var(--accent-dark)}
.article .a-lead{border-left-color:var(--accent)}
.about .points .dot{background:var(--tint-bg);color:var(--accent-dark)}
.article h2::before{background:var(--accent)}
.toc a:hover,.testi .stars{color:var(--gold)}
a.ext{text-decoration-color:var(--tint-line)}
.hero,.page-hero{background:linear-gradient(140deg,var(--navy) 0%,var(--navy-2) 60%,var(--navy-2) 100%)}
.hero::before,.page-hero::before{background:radial-gradient(600px 300px at 85% 20%,rgba({$ar},{$ag},{$ab},.22),transparent 65%),radial-gradient(500px 280px at 10% 90%,rgba(59,130,246,.18),transparent 60%)}
.contact{background:linear-gradient(140deg,var(--navy),var(--navy-2))}
.note-card,.article .cta-box{background:linear-gradient(150deg,var(--navy),var(--navy-2))}
footer{background:var(--navy-deep)}
.c-item .ic{background:rgba({$ar},{$ag},{$ab},.22)}
CSS;
}

/** URL absolut untuk schema.org (dipakai JSON-LD). */
function abs_url(string $path = ''): string {
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host   = $_SERVER['HTTP_HOST'] ?? 'www.sindutrans.id';
    return $scheme . '://' . $host . url($path);
}

/**
 * JSON-LD untuk <head>: LocalBusiness/AutoRental + WebSite.
 * Bila admin mengisi "Schema kustom" (JSON valid), nilai itu yang dipakai.
 */
function schema_jsonld(): string {
    $custom = trim(s('schema_custom'));
    if ($custom !== '') {
        $t = json_decode($custom, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($t)) {
            return json_encode($t, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        }
    }

    $addr = [];
    foreach ([
        'streetAddress'   => s('lb_street') ?: (s('address') ?: null),
        'addressLocality' => s('lb_city') ?: null,
        'addressRegion'   => s('lb_region') ?: null,
        'postalCode'      => s('lb_postal') ?: null,
    ] as $k => $v) { if ($v) $addr[$k] = $v; }
    $addr['addressCountry'] = 'ID';

    $logoPath = s('logo');
    $biz = array_filter([
        '@context'    => 'https://schema.org',
        '@type'       => s('lb_type') ?: 'AutoRental',
        'name'        => s('lb_name') ?: 'Sindu Trans',
        'url'         => abs_url(''),
        'telephone'   => '+' . wa_number(),
        'image'       => $logoPath !== '' ? abs_url($logoPath) : null,
        'description' => s('meta_description') ?: null,
        'address'     => $addr,
        'openingHours'=> 'Mo-Su 06:00-21:00',
        'priceRange'  => s('lb_price_range') ?: null,
    ], fn($v) => $v !== null && $v !== '' && $v !== []);

    $lat = s('lb_lat'); $lng = s('lb_lng');
    if (is_numeric($lat) && is_numeric($lng) && $lat !== '' && $lng !== '') {
        $biz['geo'] = ['@type' => 'GeoCoordinates', 'latitude' => 0 + $lat, 'longitude' => 0 + $lng];
    }
    $rating = s('lb_rating'); $reviews = s('lb_reviews');
    if (is_numeric($rating) && is_numeric($reviews) && $rating !== '' && $reviews !== '') {
        $biz['aggregateRating'] = ['@type' => 'AggregateRating', 'ratingValue' => 0 + $rating, 'reviewCount' => (int) $reviews];
    }

    $web = [
        '@context' => 'https://schema.org',
        '@type'    => 'WebSite',
        'name'     => s('site_title'),
        'url'      => abs_url(''),
    ];
    return json_encode([$biz, $web], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

function wa_number(): string {
    $n = preg_replace('/\D/', '', s('whatsapp_number', '6287829609156'));
    if (strpos($n, '0') === 0) $n = '62' . substr($n, 1);      // 08xx → 628xx
    if (strpos($n, '62') !== 0) $n = '62' . $n;
    return $n;
}

function wa(string $text): string {
    return 'https://wa.me/' . wa_number() . '?text=' . rawurlencode($text);
}

/** Ikon WhatsApp (SVG inline) untuk tombol Chat WA di kartu layanan & armada. */
function wa_icon(int $size = 16): string {
    return '<svg viewBox="0 0 24 24" width="' . $size . '" height="' . $size . '" fill="#fff" aria-hidden="true"><path d="M12.04 2c-5.46 0-9.9 4.44-9.9 9.9 0 1.75.46 3.45 1.32 4.95L2 22l5.3-1.39c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.9-4.44 9.9-9.9S17.5 2 12.04 2zm5.77 14.06c-.24.68-1.4 1.3-1.93 1.35-.53.05-1.03.24-3.47-.72-2.94-1.16-4.79-4.21-4.93-4.4-.14-.19-1.17-1.6-1.12-3.02.05-1.42.82-2.1 1.11-2.38.29-.28.62-.34.83-.34h.6c.19 0 .45-.03.68.53.24.6.82 2.06.89 2.21.07.14.12.31.02.5-.1.19-.19.32-.38.5-.19.19-.4.42-.28.62.12.19.53.92 1.14 1.49.78.73 1.44.96 1.63 1.06.19.09.31.07.43-.05.12-.14.53-.62.67-.83.14-.21.29-.17.48-.1.19.07 1.22.58 1.43.68.21.1.35.15.4.24.05.09.05.55-.19 1.23z"/></svg>';
}

function rp(int|float|string|null $n): string {
    $n = (int) round((float) $n);
    return 'Rp ' . number_format($n, 0, ',', '.');
}

function slugify(string $t): string {
    $t = strtolower(trim($t));
    $t = preg_replace('~[^a-z0-9]+~', '-', $t);
    return trim((string) preg_replace('/-+/', '-', $t), '-');
}

function unique_slug(string $table, string $slug, int $ignoreId = 0): string {
    $base = $slug !== '' ? $slug : 'halaman';
    $try = $base; $i = 2;
    while (true) {
        $st = db()->prepare("SELECT COUNT(*) FROM $table WHERE slug = ? AND id <> ?");
        $st->execute([$try, $ignoreId]);
        if ((int) $st->fetchColumn() === 0) return $try;
        $try = $base . '-' . $i++;
    }
}

/** Unggah berkas gambar (logo, favicon, gambar konten). Return path relatif atau null. */
function handle_upload(string $field, array $allowedExt): ?string {
    if (empty($_FILES[$field]) || ($_FILES[$field]['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return null;
    $f = $_FILES[$field];
    if ($f['error'] !== UPLOAD_ERR_OK) return null;
    if ($f['size'] > 3 * 1024 * 1024) return null;
    $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedExt, true)) return null;
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
    $okMime = ['png' => ['image/png', 'image/x-png'], 'jpg' => ['image/jpeg'], 'jpeg' => ['image/jpeg'],
               'webp' => ['image/webp'], 'svg' => ['image/svg+xml', 'image/svg', 'text/plain', 'text/xml', 'application/xml'],
               'ico'  => ['image/x-icon', 'image/vnd.microsoft.icon', 'image/png', 'text/plain']];
    $list = $okMime[$ext] ?? [];
    if (!in_array($mime, $list, true)) return null;
    if ($ext === 'svg') {
        $head = (string) file_get_contents($f['tmp_name'], false, null, 0, 4096);
        if (stripos($head, '<svg') === false) return null;
    }
    $name = slugify(pathinfo($f['name'], PATHINFO_FILENAME));
    if ($name === '' ) $name = 'gambar';
    $dir = BASE_PATH . '/uploads';
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    $dest = $dir . '/' . $name . '-' . uniqid() . '.' . $ext;
    if (!move_uploaded_file($f['tmp_name'], $dest) && !rename($f['tmp_name'], $dest)) return null;
    return 'uploads/' . basename($dest);
}

function save_setting(string $key, string $value): void {
    $st = db()->prepare('SELECT COUNT(*) FROM settings WHERE skey = ?');
    $st->execute([$key]);
    if ((int) $st->fetchColumn() > 0) {
        $st = db()->prepare('UPDATE settings SET svalue = ? WHERE skey = ?');
        $st->execute([$value, $key]);
    } else {
        $st = db()->prepare('INSERT INTO settings (skey, svalue) VALUES (?, ?)');
        $st->execute([$key, $value]);
    }
}

/** Ambil satu baris by slug (terbit saja) — slug dicocokkan dengan dan tanpa .html */
function fetch_by_slug(string $table, string $slug): ?array {
    $bare = preg_replace('/\.html$/', '', $slug);
    $st = db()->prepare("SELECT * FROM $table WHERE (slug = ? OR slug = ?) AND published = 1 LIMIT 1");
    $st->execute([$slug, $bare]);
    $row = $st->fetch();
    return $row ?: null;
}

function flash(?string $msg = null, string $type = 'ok'): ?array {
    if ($msg !== null) { $_SESSION['flash'] = ['msg' => $msg, 'type' => $type]; return null; }
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
    return $_SESSION['csrf'];
}

function csrf_check(): void {
    $t = $_POST['csrf'] ?? '';
    if (!hash_equals($_SESSION['csrf'] ?? '', $t)) {
        http_response_code(403);
        exit('Sesi tidak valid — muat ulang halaman lalu coba lagi.');
    }
}
