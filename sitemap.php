<?php
/* Sitemap dinamis — semua halaman dari database. */
declare(strict_types=1);
define('BASE_PATH', __DIR__);
require __DIR__ . '/config.php';
require __DIR__ . '/inc/helpers.php';

header('Content-Type: application/xml; charset=UTF-8');

$urls = ['' => '1.0', 'layanan' => '0.9', 'armada' => '0.9', 'tentang-kami.html' => '0.8',
         'artikel' => '0.8', 'kontak' => '0.6'];
try {
    foreach (['services', 'vehicles', 'articles'] as $t) {
        foreach (db()->query("SELECT slug FROM $t WHERE published = 1") as $r) {
            $urls[$r['slug']] = '0.7';
        }
    }
} catch (Throwable $e) { /* belum terinstal */ }

$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'www.sindutrans.id';
$base = rtrim($scheme . '://' . $host . BASE_URL, '/');

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($urls as $slug => $pri) {
    $loc = $slug === '' ? $base . '/' : $base . '/' . ltrim($slug, '/');
    echo "  <url><loc>" . htmlspecialchars($loc, ENT_XML1) . "</loc><priority>$pri</priority></url>\n";
}
echo '</urlset>';
