# PANDUAN WEBSITE SINDU TRANS (PHP + MySQL) DI HOSTINGER

Website Sindu Trans versi **multi-halaman dengan admin panel**. Semua konten
(layanan, armada, artikel, harga, logo, favicon, nomor WhatsApp) disimpan di
**database MySQL** dan bisa diubah lewat **admin panel** tanpa menyentuh kode.

---

## 1. Apa yang Anda Dapatkan

| Bagian | Keterangan |
|---|---|
| `index.php` | Front controller — merender semua halaman berdasarkan slug URL |
| `config.php` | Koneksi database (WAJIB diedit sekali saat instalasi) |
| `install.php` | Instalasi sekali klik: buat tabel + isi data awal + buat akun admin |
| `login.php` / `logout.php` | Halaman login admin |
| `admin.php` | Admin panel: pengaturan situs, logo, logo footer, ukuran logo, favicon, **warna situs**, layanan, armada, artikel, SEO |
| `schema.sql` | Struktur tabel (cadangan, untuk import manual di phpMyAdmin) |
| `sitemap.php` | Sitemap otomatis (SEO) |
| `seed/seed_content.php` | Data awal: 7 layanan + 8 armada + 10 artikel (semua layanan & armada berisi artikel ≥2000 kata) |
| `assets/` | CSS, **logo wide Sindu Trans**, favicon, foto armada & layanan |
| `uploads/` | Lokasi logo/favicon/foto yang Anda unggah lewat admin |
| `.htaccess` | Router URL slug (Apache) |

## 2. Daftar Halaman & URL

- `/` — Beranda
- `/tentang-kami.html` — Tentang Kami
- `/layanan` — Daftar layanan
- `/armada` — Daftar armada & harga
- `/artikel` — Daftar artikel
- `/kontak` — Kontak & pemesanan

**Halaman layanan** (masing-masing berisi foto, harga, artikel ±2000 kata):
- `/sewa-mobil-jogja-lepas-kunci.html`
- `/sewa-mobil-jogja-dengan-driver.html`
- `/sewa-motor-jogja.html`
- `/paket-wisata-jogja.html`
- `/antar-jemput-bandara-stasiun.html`
- `/sewa-mobil-bulanan-jogja.html`
- `/penginapan-jogja.html`

**Halaman armada** (foto produk, harga lepas kunci/dengan driver, artikel ±2000 kata):
- `/sewa-avanza-jogja.html` — Toyota Avanza (Rp 300rb lepas kunci / Rp 450rb driver)
- `/sewa-brio-jogja.html` — Honda Brio (Rp 250rb / Rp 400rb)
- `/sewa-xenia-jogja.html` — Daihatsu Xenia (Rp 300rb / Rp 450rb)
- `/sewa-innova-jogja.html` — Toyota Innova Zenix (Rp 500rb / Rp 650rb)
- `/sewa-ayla-jogja.html` — Toyota Ayla (Rp 250rb / Rp 400rb)
- `/sewa-hiace-jogja.html` — Toyota Hiace Premio 15 seater (Rp 1,5jt dengan driver)
- `/sewa-elf-jogja.html` — Isuzu Elf Long 16 seater (Rp 1,3jt dengan driver)
- `/sewa-bus-jogja.html` — Bus Pariwisata 31–35 kursi (Rp 2,2jt dengan driver)

## 3. Langkah Publish di Hostinger

### Langkah 1 — Buat database MySQL
1. Login ke **hPanel** Hostinger → pilih domain Anda.
2. Menu **Databases → MySQL Databases** (atau **Management → Databases**).
3. Buat database baru:
   - *Database name*: `sindutrans` (nanti otomatis berprefix, mis. `u123456789_sindutrans`)
   - *Username*: `admin` (mis. jadi `u123456789_admin`)
   - *Password*: buat password kuat, **simpan**.
4. Catat tiga hal: **nama database**, **username**, **password**, dan *MySQL Host* (di Hostinger selalu `localhost`).

### Langkah 2 — Unggah file
1. hPanel → **Files → File Manager** → masuk folder **`public_html`**.
2. Jika masih ada `index.html` versi lama, **hapus** (biar tidak menutupi versi PHP).
3. Unggah file `sindu-trans-website-php-mysql.zip` (atau seluruh isi folder
   `sindu-trans-php/`) ke `public_html`, lalu **Extract** di tempat.
4. Pastikan struktur akhirnya: `public_html/index.php`, `public_html/config.php`, dst.

### Langkah 3 — Sesuaikan `config.php`
Buka `config.php` di File Manager → klik kanan → **Edit**:

```php
define('DB_DRIVER', 'mysql');                     // biarkan
define('DB_HOST', 'localhost');                   // biarkan
define('DB_NAME', 'u123456789_sindutrans');       // GANTI sesuai Langkah 1
define('DB_USER', 'u123456789_admin');            // GANTI
define('DB_PASS', 'PasswordKuatAnda');            // GANTI
```

Jika dipasang di **subfolder** (mis. `domain.com/sindu/`), ubah juga:
```php
define('BASE_URL', '/sindu');
```

### Langkah 4 — Jalankan instalasi
1. Buka `https://domain-anda.com/install.php` di browser.
2. Jika muncul "Instalasi selesai" → berarti tabel terbuat dan konten awal terisi
   (7 layanan, 8 armada, 10 artikel, pengaturan situs).
3. Klik tombol **Masuk Admin Panel**.

### Langkah 5 — Amankan situs
1. Login admin dengan: username `admin`, password `SinduTrans2025`.
2. **Ganti password**: Pengaturan Situs → bagian bawah → *Ganti Password*.
3. **Hapus `install.php`** dari `public_html` (File Manager → Delete).
   — Ini penting untuk keamanan.

## 4. Cara Edit Lewat Admin Panel (`/admin.php`)

| Yang bisa diedit | Menu | Catatan |
|---|---|---|
| **Logo utama** | Pengaturan Situs → Logo & Favicon | PNG/SVG/JPG/WebP maks 3 MB, langsung aktif di navbar. Bawaan sudah memakai **logo wide Sindu Trans** (`assets/img/logo-wide.webp`). **Latar transparan** — tanpa kotak putih di belakang logo |
| **Logo terang (varian navbar gelap)** | Unggah `assets/img/logo-wide-light.png` lewat Pengaturan Situs → Logo & Favicon | Teks logo diubah putih agar terbaca jelas di navbar/footer warna gelap; emblem & aksen oranye tetap asli. Opsional |
| **Ukuran logo header** | Pengaturan Situs → Logo & Favicon → *Ukuran logo header — lebar × tinggi* | Format wide: bawaan **275 × 80 px**. Lebar 60–600, tinggi 20–120; pratinjau langsung ikut berubah; gambar tidak gepeng/terpotong (object-fit contain); di ponsel otomatis diperkecil |
| **Logo footer** | Pengaturan Situs → Logo & Favicon → *Logo footer* | Bisa berbeda dari logo utama; bila kosong otomatis memakai logo utama |
| **Ukuran logo footer** | Pengaturan Situs → Logo & Favicon → *Ukuran logo footer — lebar × tinggi* | Format wide: bawaan **180 × 55 px** (lebar 60–600, tinggi 20–120) |
| **Favicon** | Pengaturan Situs → Logo & Favicon | Bawaan sudah dibuat otomatis dari emblem logo Sindu Trans; bisa diganti (PNG/ICO/SVG, persegi 64×64+) |
| **Sembunyikan nama situs / slogan** | Pengaturan Situs → Tampilan Header | **Bawaan sudah dicentang** — header & footer tampil logo saja (nama situs dan slogan tersembunyi). Hilangkan centang bila ingin menampilkannya kembali |
| **Warna Situs** | Pengaturan Situs → Warna Situs | Enam pemilih warna: warna utama, utama gelap, biru tua 1 & 2, emas, latar halaman. Semua tombol, gradien hero/kontak, footer, kartu, dan tint aksen ikut berubah otomatis. Tombol *Kembalikan ke warna bawaan* tersedia |
| **SEO Google** | Pengaturan Situs → SEO Google & LocalBusiness | Kata kunci (meta keywords), deskripsi default |
| **Schema / LocalBusiness** | Pengaturan Situs → SEO Google & LocalBusiness | Nama bisnis, tipe (AutoRental), alamat, koordinat peta, kisaran harga, rating → JSON-LD otomatis di setiap halaman; bisa juga diisi schema kustom |
| **Foto hero beranda** | Pengaturan Situs → Gambar Hero | |
| Nomor WhatsApp, telepon, email, alamat, jam | Pengaturan Situs → Identitas & Kontak | Semua tombol WA di seluruh halaman ikut berubah otomatis |
| Judul & teks hero, teks profil Tentang | Pengaturan Situs → Teks Beranda / Teks Profil | Teks Profil kini pakai editor teks kaya |
| **Layanan** (judul, slug, harga, ringkasan, foto, artikel 2000 kata) | tab Layanan → Edit / + Tambah | Slug otomatis dibuat; halaman baru langsung punya URL sendiri |
| **Armada** (nama, foto, harga lepas kunci & driver, kapasitas, artikel) | tab Armada → Edit / + Tambah | Isi harga lepas kunci `0` bila unit hanya disewakan dengan driver |
| **Artikel blog** | tab Artikel → Edit / + Tambah | |

**Editor teks kaya** — artikel layanan, armada, blog, dan teks profil kini memakai
editor visual bergaya Word (B, I, H2, H3, daftar poin, tautan, undo/redo, hitungan
kata) tanpa perlu menulis HTML. Tombol **Gambar** mengunggah foto dari komputer;
gambar juga bisa **di-tempel (Ctrl+V)** langsung dari clipboard atau **ditarik-lepas**
ke editor. Tombol **HTML** tersedia bila ingin mode kode.

**Toggle "Selengkapnya"** — hanya di **halaman artikel**: artikel panjang pada halaman
detail layanan, detail armada, detail blog/artikel, dan profil Tentang Kami dilipat
pada ±460 px pertama dengan efek pudar; tombol *Selengkapnya ↓* membuka penuh dan
*Tutup ↑* melipat kembali. Tombol hanya muncul bila artikel benar-benar lebih panjang
dari batas. Kartu layanan, armada, dan blog **tidak** memakai toggle — ringkasan
tampil utuh. Semua isi artikel tetap terbaca mesin pencari (hanya terlipat visual).

**Kartu 2 kolom di ponsel** — pada layar sempit, kartu layanan & armada tampil 2
per baris (grid 2 kolom) agar lebih padat dan mudah disentuh.

### 4.1 Logo Transparan — Tanpa Kotak Putih

Sebelumnya CSS memberi latar putih di belakang gambar logo (`.brand-img` di navbar
dan `.f-logo-img` di footer), sehingga logo transparan tampak seperti kartu putih
saat navbar memakai warna gelap. Sekarang latar itu **dihapus** — logo PNG/WebP
transparan tampil menyatu dengan warna navbar apa pun (oranye, biru tua, dll).
Pratinjau di admin memakai pola kotak-kotak — kotak itu hanyalah penanda area
transparan, bukan bagian dari logo.

**Situs yang sudah online (tanpa install ulang):**
1. Buka **hPanel → File Manager → `public_html/assets/css/`**.
2. Ganti satu file saja: **`style-extra.css`** dengan versi dari paket ini.
3. Segarkan situs (Ctrl+F5). Kotak putih di belakang logo langsung hilang.

**Bila teks logo kurang terbaca di navbar gelap:** teks "sindutrans" dan slogan
logo Anda berwarna biru gelap, sehingga di navbar biru tua kontrasnya rendah.
Solusi: upload **`assets/img/logo-wide-light.png`** (versi teks putih, emblem tetap
berwarna) lewat **Admin → Pengaturan Situs → Logo & Favicon → Logo utama**.
Bila lebih suka logo asli, biarkan saja — keduanya transparan.

### 4.2 Gambar di Artikel Blog + Cara Menyinkronkan Artikel

Artikel blog di paket kini menyertakan **foto di dalam isi artikel** (13 foto,
`<figure>` + keterangan gambar): setiap artikel 1–2 foto, artikel rute wisata 3 foto
(Prambanan, Borobudur, Malioboro, pantai Gunung Kidul). Foto memakai file lokal
`assets/img/` — tidak ada lagi gambar dari URL luar, dan satu gambar lama yang
memakai tautan CDN eksternal sudah diganti foto Malioboro lokal.

**Situs yang sudah online (tanpa install ulang):** ikuti langkah perbaikan lengkap
di **bagian 4.4** — upload paket terbaru (semua file KECUALI `config.php`), lalu buka
`refresh-seed.php` sekali untuk menyinkronkan isi artikel.

> Catatan: refresh-seed hanya menyentuh **artikel blog** (layanan, armada, dan
> pengaturan yang pernah Anda edit di admin tidak berubah). Bila Anda pernah
> mengedit isi artikel tertentu lewat admin, isi editan itu akan kembali ke
> versi paket — salin dulu bila perlu.


### 4.3 Tombol Edit Diperbaiki + Upload Gambar Lewat Editor Admin

**Tombol Edit yang tadinya rusak.** Sebelumnya, klik **Edit** pada daftar
Layanan/Armada/Artikel selalu membuka form kosong "Tambah …" (salah membaca
parameter `edit` di URL). Kalau form kosong itu disimpan, artikel lama bisa
tergantikan isi kosong / tercipta artikel duplikat. Sekarang tombol Edit
**membuka form berisi data asli** dan aman dipakai.

**Menambahkan gambar ke artikel (admin):**
1. Buka **Admin → Artikel → Edit** (atau saat menulis artikel baru).
2. Letakkan kursor di posisi yang diinginkan, klik tombol **Gambar** pada toolbar.
3. Pilih file PNG/JPG/WebP (maks 3MB) dari komputer — gambar terupload ke
   folder `uploads/` lalu tersisip sebagai blok gambar beserta keterangan
   (figcaption) yang bisa Anda ketik ulang langsung di editor.
4. Klik **Simpan Artikel**. Gambar otomatis tampil di halaman detail artikel.

Tombol **HTML** pada toolbar kini berfungsi (berganti Visual ↔ kode HTML) untuk
pengeditan tingkat lanjut. Bila Anda menekan **Simpan** saat isi masih kosong,
muncul konfirmasi dulu — mencegah isi artikel terhapus tanpa sengaja.

**Mengembalikan 10 artikel standar yang isinya hilang/berkurang:** jalankan
`refresh-seed.php` sekali (lihat bagian 4.4 langkah 2–4). Artikel yang hilang
dibuat ulang, isi artikel lama ditimpa versi lengkap yang sudah bergambar.
Artikel duplikat hasil salah simpan bisa dihapus di daftar Artikel.

### 4.4 Perbaikan 27 Des 2025 — Upload Gambar Admin & Halaman Detail Artikel

**Gejala yang dilaporkan:**
1. Tidak bisa menambahkan gambar di admin (tidak ada tombol Gambar / upload gagal).
2. Halaman detail artikel (`/mengapa-yogyakarta-…html`) tampil **kosong putih di
   bawah judul** — isi artikel dan gambar tidak muncul.

**Akar masalah:** berkas di server **tidak lengkap / versi tercampur**. Update
sebelumnya hanya mengganti sebagian file, sehingga: admin masih versi lama (tanpa
tombol Gambar), `helpers.php` lama berjumpa `render-detail.php` baru → halaman
berhenti dirender di tengah jalan (putih di bawah hero), dan isi artikel di
database belum tersinkron.

**Yang diperbaiki di paket ini:**
- **Halaman tidak pernah blank lagi** — animasi reveal hanya menyembunyikan
  konten saat JavaScript hidup (`html.js`), lipatan "Selengkapnya" dibuat oleh JS
  (tanpa JS artikel tampil penuh), dan semua skrip halaman dibungkus try/catch
  sehingga satu fitur yang gagal tidak mematikan fitur lain.
- **Jaring pengaman versi** — `render.php` kini mendefinisikan `article_body_html`
  sendiri bila `helpers.php` di server masih lama: halaman tetap tampil (bukan
  error), lalu membaik sendiri setelah semua file ter-upload.
- **Editor admin makin tahan banting** — hasil upload yang gagal/sesi habis
  kini memberi pesan jelas (bukan diam saja), gambar bisa disisipkan lewat tombol
  **Gambar**, **Ctrl+V**, atau **tarik-lepas**; daftar artikel punya kolom **Isi**
  (✓ terisi / ⚠ KOSONG) agar isi yang terhapus terlihat cepat.
- **`refresh-seed.php` jadi alat perbaikan sekali-klik** — selain menyinkronkan
  artikel, ia juga memeriksa kelengkapan 8 berkas penting di server, keberadaan
  semua file gambar yang dirujuk artikel, dan apakah folder `uploads/` bisa ditulis
  (syarat upload gambar dari admin berhasil).

**Langkah perbaikan (wajib LENGKAP, jangan sebagian):**
1. Upload **semua file & folder dari paket terbaru** ke `public_html` dan timpa
   yang lama — **KECUALI `config.php`** (jangan ditimpa; berisi kredensial database
   Anda). Pastikan folder `inc/`, `assets/`, `seed/` ikut ter-upload isinya.
2. Buka **`https://rentalanjogja.com/refresh-seed.php`** sekali. Semua baris
   berkas harus ✓ ada; bila ada yang ✗, upload ulang file itu lalu buka lagi.
3. Tekan **Ctrl+F5** di halaman artikel yang bermasalah — isi dan gambar kembali.
4. Cek **Admin → Artikel → Edit** — tombol **Gambar** kini ada di toolbar; gambar
   tersimpan ke `uploads/` dan langsung tampil di halaman detail.
5. **Hapus `refresh-seed.php` dari server** setelah semua beres.

## 5. Setelah Instalasi — Checklist

- [ ] `install.php` sudah dihapus
- [ ] `refresh-seed.php` juga dihapus (bila pernah dipakai)
- [ ] Password admin sudah diganti
- [ ] Logo, favicon, dan **ukuran logonya** (bawaan wide 275×80) sudah dicek di admin — ganti bila perlu
- [ ] **Warna situs** sudah dicek/disesuaikan di admin (bawaan oranye–biru Sindu Trans)
- [ ] Kata kunci & data LocalBusiness (SEO) sudah diisi di admin
- [ ] Nomor WhatsApp sudah dicek (formulir & tombol WA bekerja)
- [ ] Sitemap aktif: `https://domain-anda.com/sitemap.php`
- [ ] Aktifkan SSL di hPanel (Security → SSL) lalu buka HTTPS di `.htaccess`
      (hapus tanda `#` pada 2 baris redirect HTTPS)

## 6. Pertanyaan Singkat

**Apakah cocok dengan paket hosting biasa?**
Ya. Semua paket Hostinger (Shared/Business) mendukung PHP 8 + MySQL + Apache
`.htaccess`. Versi PHP minimal: 8.1 (Atur di hPanel → PHP Configuration).

**Bagaimana ganti isi tabel harga di beranda?**
Tabel harga beranda dibuat otomatis dari data **Armada** dan **Layanan** — ubah
di admin panel, beranda ikut berubah.

**Bagaimana menambah armada baru?**
Armada → + Tambah Armada → isi nama (mis. "Toyota Rush") — slug otomatis
dibuat dari nama; Anda juga boleh mengetik slug sendiri, contoh
`sewa-toyota-rush-jogja.html`.

**Lupa password admin?**
Buat file `reset-admin.php` di `public_html` isi:
```php
<?php
define('BASE_PATH', __DIR__);
require 'config.php'; require 'inc/helpers.php';
db()->prepare('UPDATE admins SET password_hash=? WHERE username=?')
  ->execute([password_hash('PasswordBaru123', PASSWORD_DEFAULT), 'admin']);
echo 'OK';
```
Jalankan sekali via browser, lalu **hapus file tersebut**.
