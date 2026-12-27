# Sindu Trans — Website Rental Kendaraan (Yogyakarta)

Website company profile + katalog layanan & armada untuk **Sindu Trans**, rental kendaraan di Yogyakarta. Dibangun dengan **PHP + MySQL** (tanpa framework, mudah di-deploy ke shared hosting seperti Hostinger).

## Fitur

- Halaman dinamis multi-slug: layanan, armada (detail per kendaraan), artikel/blog
- **Admin panel** (`admin.php`): edit konten, upload logo/favicon, warna situs, SEO & schema LocalBusiness
- **Upload gambar langsung dari editor artikel** — tombol **Gambar** (upload file), tempel **Ctrl+V**, atau tarik-lepas; tersimpan di `uploads/` dan tampil otomatis di halaman detail
- Artikel panjang (~2.000 kata per layanan/armada) dengan toggle **"Selengkapnya"** di halaman detail & artikel
- **Gambar di dalam artikel blog** (figure + keterangan, foto lokal Yogyakarta)
- **Anti blank-page** — konten selalu tampil meski JavaScript gagal; skrip halaman terisolasi try/catch; kompatibel dengan server berkas tercampur
- Logo wide transparan (275×80), logo varian terang untuk navbar gelap
- Tombol **Chat WhatsApp** langsung ke 087829609156
- SEO: meta dinamis, `sitemap.php`, `robots.txt`, schema.org LocalBusiness
- Mobile friendly: kartu layanan & armada 2 kolom di layar kecil

## Struktur

```
├── index.php              # Router slug (halaman utama, layanan, armada, blog)
├── admin.php              # Admin panel
├── login.php / logout.php # Autentikasi admin
├── install.php            # Installer sekali-jalan (buat tabel + seed data)
├── refresh-seed.php       # Sinkron artikel blog dari seed (jalankan sekali, lalu hapus)
├── config.php             # Koneksi database (edit sebelum install)
├── schema.sql             # Struktur tabel MySQL
├── inc/                   # Render halaman, helpers, warna situs
├── seed/                  # Konten awal (layanan, armada, artikel)
├── assets/                # CSS & gambar
├── uploads/               # File upload admin (logo, favicon)
└── rentalanjogja.zip      # Paket siap upload ke hosting
```

## Deploy ke Hostinger (ringkas)

Panduan lengkap: **[PANDUAN-HOSTINGER.md](PANDUAN-HOSTINGER.md)**

1. Buat database MySQL di hPanel, catat nama DB, user, password.
2. Edit `config.php` sesuai kredensial database.
3. Upload semua file ke `public_html` (atau upload `rentalanjogja.zip` lalu extract).
4. Buka `https://domain-anda.com/install.php` sekali untuk membuat tabel + data awal, lalu **hapus file install.php**.
5. Login admin di `https://domain-anda.com/login.php`, ganti password default.

---

© Sindu Trans — Rental kendaraan Yogyakarta · WA 0878-2960-9156
