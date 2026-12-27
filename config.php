<?php
/* =====================================================================
   KONFIGURASI SINDU TRANS
   WAJIB DISESUAIKAN SAAT DI HOSTINGER — panduan lengkap ada di
   PANDUAN-HOSTINGER.md (hPanel > Databases > MySQL Databases).
   ===================================================================== */

// ---- Database (Hostinger: driver tetap 'mysql') ----
define('DB_DRIVER', 'mysql');                     // jangan diubah untuk Hostinger
define('DB_HOST', 'localhost');                   // Hostinger: selalu localhost
define('DB_NAME', 'u123456789_sindutrans');       // <-- GANTI: nama database di hPanel
define('DB_USER', 'u123456789_admin');            // <-- GANTI: username database di hPanel
define('DB_PASS', 'SIMPAN-PASSWORD-ANDA-DI-SINI');// <-- GANTI: password database di hPanel

// (khusus pengembangan lokal / driver 'sqlite' — abaikan bila pakai mysql)
define('SQLITE_PATH', __DIR__ . '/data.sqlite');

// ---- Lokasi situs ----
// Root domain  : biarkan ''  → https://www.sindutrans.id/...
// Subfolder    : isi mis. '/sindu' → https://www.sindutrans.id/sindu/...
define('BASE_URL', '');

// ---- Akun admin dibuat otomatis oleh install.php ----
define('ADMIN_DEFAULT_USER', 'admin');
define('ADMIN_DEFAULT_PASS', 'SinduTrans2025');   // WAJIB diganti setelah login pertama

// ---- Jangan ubah di bawah ini ----
date_default_timezone_set('Asia/Jakarta');
