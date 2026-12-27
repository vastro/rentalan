<?php
/* Sindu Trans — front controller: semua slug halaman diputar dari sini. */
declare(strict_types=1);

define('BASE_PATH', __DIR__);
require __DIR__ . '/config.php';
require __DIR__ . '/inc/helpers.php';
require __DIR__ . '/inc/render.php';
require __DIR__ . '/inc/render-detail.php';

/* Belum terinstal? Arahkan ke installer. */
if (!db_has_tables()) {
    if (PHP_SAPI === 'cli') exit("Database belum terinstal — buka /install.php di browser.\n");
    header('Location: ' . url('install.php'));
    echo '<!DOCTYPE html><html lang="id"><meta charset="utf-8"><meta http-equiv="refresh" content="0;url=install.php"><body>Situs belum terinstal. <a href="install.php">Klik di sini untuk instalasi</a>.</body></html>';
    exit;
}

$slug = trim(rawurldecode((string) ($_GET['slug'] ?? '')), '/');
$bare = preg_replace('/\.html$/', '', $slug);

if ($slug === '') {
    page_home();
    exit;
}

switch ($bare) {
    case 'layanan':      page_layanan(); exit;
    case 'armada':       page_armada();  exit;
    case 'artikel':      page_artikel(); exit;
    case 'tentang-kami': page_tentang(); exit;
    case 'kontak':       page_kontak();  exit;
}

if ($row = fetch_by_slug('services', $slug)) { page_service($row); exit; }
if ($row = fetch_by_slug('vehicles', $slug)) { page_vehicle($row); exit; }
if ($row = fetch_by_slug('articles', $slug)) { page_article($row); exit; }

page_404();
