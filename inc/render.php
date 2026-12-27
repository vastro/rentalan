<?php
/* Template front (bagian 1): head, header, footer, beranda, halaman daftar. */

/* Jaring pengaman versi: bila di server masih ada helpers.php lama (tanpa fungsi
   article_body_html), halaman detail TIDAK BOLEH error fatal — tampilkan HTML apa adanya. */
if (!function_exists('article_body_html')) {
    function article_body_html(string $html): string { return $html; }
}

function page_start(array $o): void {
    $title = $o['title'] ?? s('site_title');
    $desc  = $o['desc']  ?? (s('meta_description') ?: 'Sindu Trans menyewakan mobil lepas kunci mulai Rp 250rb/hari, motor mulai Rp 70rb/hari, dan penginapan mulai Rp 150rb/malam di Yogyakarta.');
    $active = $o['active'] ?? '';
    $canonical = $o['canonical'] ?? url('');
    $logo = s('logo');
    $fav  = s('favicon');
    $logoW = px_setting('logo_width', 275, 60, 600);
    $logoH = px_setting('logo_height', 80, 20, 120);
    $logoHm = max(34, min(60, (int) round($logoH * 0.6)));   /* tinggi logo di ponsel */
    $hideName = s('hide_site_name') === '1';
    $hideTagline = s('hide_tagline') === '1';
    $kw = s('meta_keywords');
    ?><!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($title) ?></title>
<meta name="description" content="<?= e($desc) ?>">
<?php if ($kw !== ''): ?><meta name="keywords" content="<?= e($kw) ?>">
<?php endif; ?>
<link rel="canonical" href="<?= e($canonical) ?>">
<link rel="icon" href="<?= e(img($fav)) ?>">
<script type="application/ld+json"><?= schema_jsonld() ?></script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
<link rel="stylesheet" href="<?= e(url('assets/css/style-extra.css')) ?>">
<style id="site-colors">
:root{--logo-h-m:<?= $logoHm ?>px}
<?= site_color_css() ?>
</style>
</head>
<body>
<div id="progress"></div>
<header>
  <nav class="container">
    <a href="<?= e(url('')) ?>" class="brand">
      <?php if ($logo !== ''): ?>
        <img class="brand-img" style="width:<?= $logoW ?>px;height:<?= $logoH ?>px" src="<?= e(img($logo)) ?>" alt="Logo Sindu Trans">
      <?php else: ?>
        <span class="logo"><svg viewBox="0 0 24 24" fill="none"><path d="M5 11l1.5-4.5A2 2 0 018.42 5h7.16a2 2 0 011.92 1.5L19 11M5 11h14M5 11a2 2 0 00-2 2v4a1 1 0 001 1h1a1 1 0 001-1v-.5h12v.5a1 1 0 001 1h1a1 1 0 001-1v-4a2 2 0 00-2-2M6.5 15.5h.01M17.5 15.5h.01" stroke="#fff" stroke-width="1.7" stroke-linecap="round"/></svg></span>
      <?php endif; ?>
      <?php if (!$hideName || $logo === ''): ?>
      <span>Sindu Trans<?php if (!$hideTagline): ?><small><?= e(s('tagline')) ?></small><?php endif; ?></span>
      <?php endif; ?>
    </a>
    <ul class="nav-links" id="navLinks">
      <li><a href="<?= e(url('')) ?>" class="<?= $active === 'beranda' ? 'active' : '' ?>">Beranda</a></li>
      <li><a href="<?= e(url('layanan')) ?>" class="<?= $active === 'layanan' ? 'active' : '' ?>">Layanan</a></li>
      <li><a href="<?= e(url('armada')) ?>" class="<?= $active === 'armada' ? 'active' : '' ?>">Armada</a></li>
      <li><a href="<?= e(url('tentang-kami.html')) ?>" class="<?= $active === 'tentang' ? 'active' : '' ?>">Tentang Kami</a></li>
      <li><a href="<?= e(url('artikel')) ?>" class="<?= $active === 'artikel' ? 'active' : '' ?>">Artikel</a></li>
      <li><a href="<?= e(url('kontak')) ?>" class="<?= $active === 'kontak' ? 'active' : '' ?>">Kontak</a></li>
    </ul>
    <div class="nav-cta">
      <a class="btn btn-primary" href="<?= e(wa('Halo Sindu Trans, saya ingin bertanya tentang sewa kendaraan di Yogyakarta.')) ?>" target="_blank" rel="noopener">
        <svg viewBox="0 0 24 24" fill="#fff" width="16" height="16"><path d="M12.04 2c-5.46 0-9.9 4.44-9.9 9.9 0 1.75.46 3.45 1.32 4.95L2 22l5.3-1.39c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.9-4.44 9.9-9.9S17.5 2 12.04 2zm5.77 14.06c-.24.68-1.4 1.3-1.93 1.35-.53.05-1.03.24-3.47-.72-2.94-1.16-4.79-4.21-4.93-4.4-.14-.19-1.17-1.6-1.12-3.02.05-1.42.82-2.1 1.11-2.38.29-.28.62-.34.83-.34h.6c.19 0 .45-.03.68.53.24.6.82 2.06.89 2.21.07.14.12.31.02.5-.1.19-.19.32-.38.5-.19.19-.4.42-.28.62.12.19.53.92 1.14 1.49.78.73 1.44.96 1.63 1.06.19.09.31.07.43-.05.12-.14.53-.62.67-.83.14-.21.29-.17.48-.1.19.07 1.22.58 1.43.68.21.1.35.15.4.24.05.09.05.55-.19 1.23z"/></svg>
        <span>Pesan Sekarang</span>
      </a>
      <button class="burger" id="burger" aria-label="Menu"><span></span><span></span><span></span></button>
    </div>
  </nav>
</header>
    <?php
}

function page_end(): void {
    /* Logo footer: setting khusus footer, jika kosong pakai logo utama. */
    $flogo = s('footer_logo') !== '' ? s('footer_logo') : s('logo');
    $flogoW = px_setting('footer_logo_width', 180, 60, 600);
    $flogoH = px_setting('footer_logo_height', 55, 20, 120);
    $fHideName = s('hide_site_name') === '1';
    ?><a class="wa-float" href="<?= e(wa('Halo Sindu Trans, saya ingin bertanya tentang sewa kendaraan di Yogyakarta.')) ?>" target="_blank" rel="noopener" aria-label="Chat WhatsApp">
  <svg viewBox="0 0 24 24" fill="#fff"><path d="M12.04 2c-5.46 0-9.9 4.44-9.9 9.9 0 1.75.46 3.45 1.32 4.95L2 22l5.3-1.39c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.9-4.44 9.9-9.9S17.5 2 12.04 2zm5.77 14.06c-.24.68-1.4 1.3-1.93 1.35-.53.05-1.03.24-3.47-.72-2.94-1.16-4.79-4.21-4.93-4.4-.14-.19-1.17-1.6-1.12-3.02.05-1.42.82-2.1 1.11-2.38.29-.28.62-.34.83-.34h.6c.19 0 .45-.03.68.53.24.6.82 2.06.89 2.21.07.14.12.31.02.5-.1.19-.19.32-.38.5-.19.19-.4.42-.28.62.12.19.53.92 1.14 1.49.78.73 1.44.96 1.63 1.06.19.09.31.07.43-.05.12-.14.53-.62.67-.83.14-.21.29-.17.48-.1.19.07 1.22.58 1.43.68.21.1.35.15.4.24.05.09.05.55-.19 1.23z"/></svg>
  Chat WhatsApp
</a>
<footer>
  <div class="container">
    <div class="f-grid">
      <div>
        <div class="f-brand">
        <?php if ($flogo !== ''): ?>
          <img class="f-logo-img" style="width:<?= $flogoW ?>px;height:<?= $flogoH ?>px" src="<?= e(img($flogo)) ?>" alt="Logo Sindu Trans" onerror="this.style.display='none'">
        <?php else: ?>
          <span class="logo"><svg viewBox="0 0 24 24" fill="none" width="22" height="22"><path d="M5 11l1.5-4.5A2 2 0 018.42 5h7.16a2 2 0 011.92 1.5L19 11M5 11h14M5 11a2 2 0 00-2 2v4a1 1 0 001 1h1a1 1 0 001-1v-.5h12v.5a1 1 0 001 1h1a1 1 0 001-1v-4a2 2 0 00-2-2M6.5 15.5h.01M17.5 15.5h.01" stroke="#fff" stroke-width="1.7" stroke-linecap="round"/></svg></span>
        <?php endif; ?>
        <?php if (!$fHideName || $flogo === ''): ?>Sindu Trans<?php endif; ?>
      </div>
        <p>Rental mobil, motor, dan penginapan di Yogyakarta. Tarif mulai Rp 250rb/hari untuk mobil dan Rp 70rb/hari untuk motor — unit terawat, harga transparan, layanan responsif.</p>
      </div>
      <div>
        <h4>Navigasi</h4>
        <ul>
          <li><a href="<?= e(url('')) ?>">Beranda</a></li>
          <li><a href="<?= e(url('tentang-kami.html')) ?>">Tentang Kami</a></li>
          <li><a href="<?= e(url('layanan')) ?>">Layanan</a></li>
          <li><a href="<?= e(url('armada')) ?>">Armada &amp; Harga</a></li>
          <li><a href="<?= e(url('artikel')) ?>">Artikel</a></li>
        </ul>
      </div>
      <div>
        <h4>Layanan</h4>
        <ul>
          <?php foreach (get_services(5) as $sv): ?>
          <li><a href="<?= e(url($sv['slug'])) ?>"><?= e($sv['title']) ?></a></li>
          <?php endforeach; ?>
          <li><a href="<?= e(url('layanan')) ?>">Semua layanan</a></li>
        </ul>
      </div>
      <div>
        <h4>Kontak</h4>
        <ul>
          <li><?= e(s('address')) ?></li>
          <li><a href="<?= e(wa('Halo Sindu Trans, saya ingin bertanya tentang sewa kendaraan di Yogyakarta.')) ?>" target="_blank" rel="noopener">WhatsApp: <?= e(s('phone_display')) ?></a></li>
          <li><a href="mailto:<?= e(s('email')) ?>"><?= e(s('email')) ?></a></li>
          <li><?= e(s('hours')) ?></li>
        </ul>
      </div>
    </div>
    <div class="f-bottom">
      <span>&copy; <span id="year">2026</span> Sindu Trans. Seluruh hak cipta dilindungi.</span>
      <span>Dibuat dengan bangga di Yogyakarta</span>
    </div>
  </div>
</footer>
<script>
/* html.js: CSS hanya menyembunyikan .reveal saat JS hidup — tanpa/gagal JS, semua konten tetap terlihat. */
document.documentElement.classList.add('js');

/* 1) Animasi reveal — dijalankan paling awal & dibungkus try agar tak pernah mematikan skrip lain. */
try {
  if ('IntersectionObserver' in window) {
    const io = new IntersectionObserver(entries => {
      entries.forEach(en => { if (en.isIntersecting) { en.target.classList.add('on'); io.unobserve(en.target); } });
    }, { threshold: 0, rootMargin: '0px 0px -40px 0px' });
    document.querySelectorAll('.reveal').forEach(el => io.observe(el));
  } else {
    document.querySelectorAll('.reveal').forEach(el => el.classList.add('on'));
  }
} catch (e) {
  document.querySelectorAll('.reveal').forEach(el => el.classList.add('on'));
}

/* 2) Tahun footer */
try { const y = document.getElementById('year'); if (y) y.textContent = new Date().getFullYear(); } catch (e) {}

/* 3) Menu ponsel */
try {
  const burger = document.getElementById('burger');
  const navLinks = document.getElementById('navLinks');
  if (burger && navLinks) {
    burger.addEventListener('click', () => navLinks.classList.toggle('open'));
    navLinks.querySelectorAll('a').forEach(a => a.addEventListener('click', () => navLinks.classList.remove('open')));
  }
} catch (e) {}

/* 4) Toggle "Selengkapnya" — tombol muncul hanya bila artikel benar-benar terlipat.
      Pemangkasan aman: batas lipatan digeser ke bawah blok terakhir yang muat penuh,
      agar gambar (figure) tidak pernah terpotong di tengah oleh lipatan + gradasi.
      Lipatan dibuat oleh JS: tanpa/gagal JS artikel tampil penuh (tidak ada konten hilang). */
try {
  document.querySelectorAll('.article-fold').forEach(w => {
    const el = w.querySelector('section.foldable');
    const btn = w.querySelector('.fold-more .more-toggle');
    if (!el || !btn) return;
    const body = el.querySelector('.article-body');
    const measure = () => {
      if (el.classList.contains('open')) return;
      const full = el.scrollHeight;
      if (full > 460) {
        let cut = 0, lastImg = false;
        if (body) body.querySelectorAll(':scope > *').forEach(ch => {
          const bottom = ch.offsetTop + ch.offsetHeight;
          if (bottom <= 436) { cut = bottom; lastImg = !!(ch.querySelector && ch.querySelector('img')) || ch.tagName === 'IMG'; }
        });
        el.classList.add('folded');
        el.style.maxHeight = (cut > 120 ? cut + 8 : 460) + 'px';
        if (lastImg) el.classList.add('fade-soft');
        btn.hidden = false;
      } else {
        el.classList.remove('folded');
        el.classList.remove('fade-soft');
        el.style.maxHeight = '';
        btn.hidden = true;
      }
    };
    measure();
    window.addEventListener('load', measure);
    if (document.fonts && document.fonts.ready) { document.fonts.ready.then(measure).catch(() => {}); }
    btn.addEventListener('click', () => {
      const open = el.classList.toggle('open');
      if (open) { el.style.maxHeight = ''; btn.textContent = 'Tutup ↑'; }
      else { btn.textContent = 'Selengkapnya ↓'; measure(); }
    });
  });
} catch (e) {}

/* 5) Bar progres baca */
try {
  const bar = document.getElementById('progress');
  if (bar) window.addEventListener('scroll', () => {
    const h = document.documentElement;
    const max = h.scrollHeight - h.clientHeight;
    bar.style.width = (max > 0 ? (h.scrollTop / max) * 100 : 0) + '%';
  }, { passive: true });
} catch (e) {}

/* 6) Sorot menu sesuai bagian yang terlihat */
try {
  const sections = document.querySelectorAll('section[id]');
  if (sections.length > 1) {
    const linkMap = {};
    document.querySelectorAll('.nav-links a').forEach(a => { const p = a.getAttribute('href').split('/').pop(); linkMap[p] = a; });
    window.addEventListener('scroll', () => {
      let cur = '';
      sections.forEach(s => { if (window.scrollY >= s.offsetTop - 140) cur = s.id; });
      Object.values(linkMap).forEach(a => a.classList.remove('active'));
      if (cur && linkMap[cur]) linkMap[cur].classList.add('active');
    }, { passive: true });
  }
} catch (e) {}

/* 7) Form booking → WhatsApp */
try {
  const f = document.getElementById('bookingForm');
  if (f) f.addEventListener('submit', function (e) {
    e.preventDefault();
    const g = id => (document.getElementById(id) || {}).value || '';
    const text = 'Halo Sindu Trans, saya ingin memesan:%0A%0ANama: ' + encodeURIComponent(g('nama').trim())
      + '%0ANo. HP: ' + encodeURIComponent(g('telp').trim())
      + '%0ALayanan: ' + encodeURIComponent(g('layanan'))
      + '%0ADurasi: ' + encodeURIComponent(g('durasi'))
      + '%0ARencana: ' + encodeURIComponent((g('pesan') || '-').trim());
    window.open('https://wa.me/' + <?= json_encode(wa_number()) ?> + '?text=' + text, '_blank');
  });
} catch (e) {}
</script>
</body>
</html>
    <?php
}

function get_services(int $limit = 0): array {
    $sql = 'SELECT * FROM services WHERE published = 1 ORDER BY sort_order, id' . ($limit > 0 ? " LIMIT $limit" : '');
    return db()->query($sql)->fetchAll();
}

function get_vehicles(int $limit = 0): array {
    $sql = 'SELECT * FROM vehicles WHERE published = 1 ORDER BY sort_order, id' . ($limit > 0 ? " LIMIT $limit" : '');
    return db()->query($sql)->fetchAll();
}

function get_articles(int $limit = 0, int $offset = 0): array {
    $sql = 'SELECT * FROM articles WHERE published = 1 ORDER BY id DESC' .
           ($limit > 0 ? " LIMIT $limit OFFSET $offset" : '');
    return db()->query($sql)->fetchAll();
}

function page_hero(string $eyebrow, string $h1, string $lead = '', array $crumbs = []): void { ?>
<section class="page-hero"><div class="container">
  <?php if ($crumbs): ?>
  <div class="crumbs"><a href="<?= e(url('')) ?>">Beranda</a><?php
    foreach ($crumbs as $it) {
      echo ' <span>/</span> ';
      if (!empty($it[1])) echo '<a href="' . e($it[1]) . '">' . e($it[0]) . '</a>';
      else echo '<b>' . e($it[0]) . '</b>';
    }
  ?></div>
  <?php endif; ?>
  <span class="eyebrow"><?= e($eyebrow) ?></span>
  <h1><?= e($h1) ?></h1>
  <?php if ($lead !== ''): ?><p><?= e($lead) ?></p><?php endif; ?>
</div></section>
<?php }

/* ============================ BERANDA ============================ */
function page_home(): void {
    $heroTitle = s('hero_title'); $heroLead = s('hero_lead'); $heroImg = s('hero_img');
    $services = get_services(); $vehicles = get_vehicles(); $posts = get_articles(3);
    page_start(['active' => 'beranda']);
    ?>
<section class="hero" id="beranda">
  <div class="container">
    <div>
      <span class="eyebrow">Rental Mobil &amp; Motor · Yogyakarta</span>
      <h1><?= $heroTitle ?></h1>
      <p class="lead"><?= $heroLead ?></p>
      <div class="btn-row">
        <a href="<?= e(wa('Halo Sindu Trans, saya ingin cek ketersediaan unit untuk tanggal perjalanan saya.')) ?>" target="_blank" rel="noopener" class="btn btn-primary">Cek Ketersediaan Unit</a>
        <a href="<?= e(url('armada')) ?>" class="btn btn-ghost">Lihat Armada &amp; Harga</a>
      </div>
      <div class="hero-chips">
        <span class="chip">Mobil lepas kunci mulai <b>Rp 250rb</b>/hari</span>
        <span class="chip">Motor matic mulai <b>Rp 70rb</b>/hari</span>
        <span class="chip">Penginapan mulai <b>Rp 150rb</b>/malam</span>
      </div>
    </div>
    <div class="hero-visual">
      <div class="frame"><img src="<?= e(img($heroImg)) ?>" alt="Armada rental Sindu Trans siap menemani perjalanan di Yogyakarta"></div>
      <div class="float-card f1">
        <span class="ic"><svg viewBox="0 0 24 24" fill="none" width="22" height="22"><path d="M5 11l1.5-4.5A2 2 0 018.42 5h7.16a2 2 0 011.92 1.5L19 11M5 11h14M5 11a2 2 0 00-2 2v4a1 1 0 001 1h1a1 1 0 001-1v-.5h12v.5a1 1 0 001 1h1a1 1 0 001-1v-4a2 2 0 00-2-2M6.5 15.5h.01M17.5 15.5h.01" stroke="#ea580c" stroke-width="1.7" stroke-linecap="round"/></svg></span>
        <div><b>Armada Siap Jalan</b><span>Mobil, motor &amp; armada rombongan</span></div>
      </div>
      <div class="float-card f2">
        <span class="ic"><svg viewBox="0 0 24 24" fill="none" width="22" height="22"><path d="M12 21s-7-5.2-7-11a7 7 0 1114 0c0 5.8-7 11-7 11z" stroke="#16a34a" stroke-width="1.7"/><circle cx="12" cy="10" r="2.6" stroke="#16a34a" stroke-width="1.7"/></svg></span>
        <div><b>Rating 5.0 TripAdvisor</b><span>Dipercaya wisatawan lokal &amp; mancanegara</span></div>
      </div>
    </div>
  </div>
</section>

<div class="stats">
  <div class="container">
    <div class="stat"><b>24/7</b><span>Respon WhatsApp cepat</span></div>
    <div class="stat"><b>Rp 70rb</b><span>Tarif motor mulai per hari</span></div>
    <div class="stat"><b>Rp 250rb</b><span>Tarif mobil mulai per hari</span></div>
    <div class="stat"><b>5.0</b><span>Rating layanan di TripAdvisor</span></div>
  </div>
</div>

<section class="about" id="tentang">
  <div class="container wrap">
    <div class="imgbox reveal">
      <img src="<?= e(img('assets/img/services/motor.jpg')) ?>" alt="Motor matic rental Sindu Trans siap menemani perjalanan di Jogja">
      <div class="tagline">Dari stasiun, bandara, sampai pinggiran pantai — Sindu Trans siap mengantar.</div>
    </div>
    <div class="reveal">
      <span class="eyebrow">Tentang Sindu Trans</span>
      <h2>Andalan Wisatawan untuk Keliling Yogyakarta</h2>
      <p><a class="ext" href="https://www.sindutrans.id/" target="_blank" rel="noopener">Sindu Trans</a> adalah penyedia jasa sewa mobil dan motor di Yogyakarta yang sudah lama menjadi pilihan wisatawan lokal maupun mancanegara. Kami memahami bahwa perjalanan yang menyenangkan dimulai dari kendaraan yang nyaman, tarif yang transparan, dan pelayanan yang responsif.</p>
      <p>Baik Anda datang sendirian untuk urusan kuliah, liburan keluarga, trip komunitas, hingga keperluan foto prewedding ke destinasi ikonik Jogja — kami punya solusi transportasi yang menyesuaikan anggaran Anda.</p>
      <p>Inilah alasan mengapa <a class="ext" href="https://www.sindutrans.id/" target="_blank" rel="noopener">rental kendaraan</a> tumbuh pesat di Yogyakarta, dan Sindu Trans hadir untuk menawarkan cara terbaik menikmatinya: tarif mulai Rp 250 ribu per hari untuk mobil dan Rp 70 ribu per hari untuk motor.</p>
      <ul class="points">
        <li><span class="dot">1</span> Pilihan lepas kunci maupun dengan sopir berpengalaman</li>
        <li><span class="dot">2</span> Unit matic terawat dan selalu dibersihkan sebelum serah terima</li>
        <li><span class="dot">3</span> Harga jelas di awal tanpa biaya tersembunyi</li>
        <li><span class="dot">4</span> Bisa antar–jemput bandara YIA, stasiun Tugu &amp; Lempuyangan</li>
      </ul>
      <div class="btn-row"><a class="btn btn-outline" href="<?= e(url('tentang-kami.html')) ?>">Kenali Kami Lebih Dekat</a></div>
    </div>
  </div>
</section>

<section class="services" id="layanan">
  <div class="container">
    <div class="sec-head reveal">
      <span class="eyebrow">Layanan Kami</span>
      <h2>Satu Portal untuk Semua Kebutuhan Perjalanan</h2>
      <p>Dari roda dua sampai armada rombongan, dari halte bandara sampai tempat tidur nyaman — Sindu Trans mengurus semuanya.</p>
    </div>
    <div class="grid-3 grid-svc">
      <?php foreach ($services as $sv): ?>
      <div class="card svc reveal">
        <a class="card-link" href="<?= e(url($sv['slug'])) ?>">
          <img class="card-img" src="<?= e(img($sv['image'])) ?>" alt="<?= e($sv['title']) ?>">
          <h3><?= e($sv['title']) ?></h3>
          <p><?= e($sv['excerpt']) ?></p>
        </a>
        <span class="price"><?= e($sv['price_label']) ?></span>
        <div class="card-actions">
          <a class="more" href="<?= e(url($sv['slug'])) ?>">Lihat detail &amp; pesan →</a>
          <a class="btn-wa-card" href="<?= e(wa('Halo Sindu Trans, saya tertarik dengan layanan ' . $sv['title'] . '. Boleh tanya ketersediaan dan harga?')) ?>" target="_blank" rel="noopener"><?= wa_icon() ?>Chat WA</a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="pricing" id="harga">
  <div class="container">
    <div class="sec-head reveal">
      <span class="eyebrow">Armada &amp; Harga</span>
      <h2>Tarif Transparan, Tanpa Biaya Kejutan</h2>
      <p>Berikut kisaran harga sewa harian di Sindu Trans. Harga final menyesuaikan tipe unit, durasi, dan tanggal — tanyakan promo terbaiknya lewat WhatsApp.</p>
    </div>
    <div class="price-wrap">
      <div class="table-card reveal">
        <table>
          <thead><tr><th>Layanan / Tipe Unit</th><th>Detail</th><th>Tarif Mulai</th></tr></thead>
          <tbody>
            <?php foreach ($vehicles as $v):
              $drvOnly = (int)$v['price_lepas'] <= 0; ?>
            <tr>
              <td><span class="item"><a href="<?= e(url($v['slug'])) ?>"><?= e($v['name']) ?></a></span>
                  <span class="sub"><?= e($v['category']) ?> · <?= e($v['seats']) ?></span></td>
              <td><?= $drvOnly ? 'Dengan sopir, by request' : 'Lepas kunci, 24 jam' ?></td>
              <td class="val"><a href="<?= e(url($v['slug'])) ?>"><?= $drvOnly ? rp($v['price_driver']) . '/hari' : rp($v['price_lepas']) . '/hari' ?></a></td>
            </tr>
            <?php endforeach; ?>
            <?php foreach ($services as $sv): ?>
            <tr>
              <td><span class="item"><a href="<?= e(url($sv['slug'])) ?>"><?= e($sv['title']) ?></a></span>
                  <span class="sub"><?= e(mb_substr($sv['excerpt'], 0, 64)) ?>…</span></td>
              <td>Layanan Sindu Trans</td>
              <td class="val"><a href="<?= e(url($sv['slug'])) ?>"><?= e($sv['price_label']) ?></a></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
        <p class="price-note">*Harga adalah tarif mulai dan dapat berubah sewaktu-waktu sesuai musim, durasi, dan ketersediaan unit.</p>
      </div>
      <div class="note-card reveal">
        <h3>Termasuk di Setiap Penyewaan Mobil</h3>
        <ul>
          <li>Unit terawat dan dibersihkan sebelum serah terima</li>
          <li>Bantuan Wajib Lalu Lintas &amp; P3K dasar di dalam unit</li>
          <li>Panduan singkat titik parkir &amp; rute wisata favorit</li>
          <li>Dukungan darurat 24 jam selama masa sewa</li>
          <li>Fleksibilitas perpanjangan sewa dengan harga sama selama unit tersedia</li>
        </ul>
        <a href="<?= e(wa('Halo Sindu Trans, saya ingin tanya harga final untuk rencana perjalanan saya.')) ?>" target="_blank" rel="noopener" class="btn btn-primary">Tanyakan Harga Final</a>
      </div>
    </div>
  </div>
</section>

<section class="fleet" id="armada">
  <div class="container">
    <div class="sec-head reveal">
      <span class="eyebrow">Armada Sindu Trans</span>
      <h2>Pilih Kendaraan yang Paling Pas untuk Perjalanan Anda</h2>
      <p>City car irit untuk solo traveler, MPV nyaman untuk keluarga, hingga Hiace, Elf, dan bus pariwisata untuk rombongan besar.</p>
    </div>
    <div class="grid-3 grid-svc">
      <?php foreach ($vehicles as $v):
        $drvOnly = (int)$v['price_lepas'] <= 0; ?>
      <div class="card svc reveal">
        <a class="card-link" href="<?= e(url($v['slug'])) ?>">
          <img class="card-img" src="<?= e(img($v['image'])) ?>" alt="Sewa <?= e($v['name']) ?> di Yogyakarta">
          <h3><?= e($v['name']) ?></h3>
          <p class="cat"><?= e($v['category']) ?> · <?= e($v['seats']) ?> · <?= e($v['transmission']) ?></p>
        </a>
        <span class="price"><?= $drvOnly ? rp($v['price_driver']) . '/hari' : rp($v['price_lepas']) . '/hari' ?></span>
        <div class="card-actions">
          <a class="more" href="<?= e(url($v['slug'])) ?>">Detail armada →</a>
          <a class="btn-wa-card" href="<?= e(wa('Halo Sindu Trans, saya mau tanya ketersediaan ' . $v['name'] . '. Apakah unitnya ready?')) ?>" target="_blank" rel="noopener"><?= wa_icon() ?>Chat WA</a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="destinations" id="destinasi">
  <div class="container">
    <div class="sec-head reveal">
      <span class="eyebrow">Destinasi Favorit</span>
      <h2>Mau Pergi ke Mana Hari Ini?</h2>
      <p>Empat arah mata angin, empat wajah Yogyakarta. Semuanya terjangkau kendaraan Sindu Trans.</p>
    </div>
    <div class="dest-grid">
      <?php
      $dest = [
        ['Candi Borobudur', '± 40 km dari pusat kota', 'assets/img/dest/borobudur.jpg', 'assets/img/services/paket-wisata.jpg'],
        ['Candi Prambanan', '± 17 km dari pusat kota', 'assets/img/dest/prambanan.jpg', 'assets/img/services/paket-wisata.jpg'],
        ['Malioboro & Keraton', 'Jantung kota Yogyakarta', 'assets/img/dest/malioboro.jpg', 'assets/img/services/lepas-kunci.jpg'],
        ['Pantai Gunung Kidul', '± 60–70 km dari pusat kota', 'assets/img/dest/pantai.jpg', 'assets/img/hero.jpg'],
      ];
      $ruteUrl = url('rekomendasi-rute-wisata-yang-bisa-ditempuh-dengan-kendaraan-sewaan.html');
      foreach ($dest as $d): $src = is_file(BASE_PATH . '/' . $d[2]) ? $d[2] : $d[3]; ?>
      <a class="dest reveal" href="<?= e($ruteUrl) ?>">
        <img src="<?= e(img($src)) ?>" alt="<?= e($d[0]) ?>, tujuan sewa kendaraan Sindu Trans">
        <div class="ov"><b><?= e($d[0]) ?></b><span><?= e($d[1]) ?></span></div>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="blog" id="artikel">
  <div class="container">
    <div class="sec-head reveal">
      <span class="eyebrow">Artikel &amp; Tips</span>
      <h2>Baca Dulu Sebelum Sewa</h2>
      <p>Panduan singkat dari tim Sindu Trans agar perjalanan Anda makin mulus.</p>
    </div>
    <div class="grid-3">
      <?php foreach ($posts as $p): ?>
      <div class="card post reveal">
        <a class="post-link" href="<?= e(url($p['slug'])) ?>">
          <h3><?= e($p['title']) ?></h3>
          <p><?= e($p['excerpt']) ?></p>
        </a>
        <a class="more" href="<?= e(url($p['slug'])) ?>">Baca selengkapnya →</a>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="center-cta reveal"><a class="btn btn-outline" href="<?= e(url('artikel')) ?>">Lihat Semua Artikel</a></div>
  </div>
</section>

<?php kontak_section(); ?>

<?php testimoni_section(); faq_section(); ?>

<?php page_end();
}

function kontak_section(): void {
    $services = get_services(); ?>
<section class="contact" id="kontak">
  <div class="container">
    <div class="sec-head reveal">
      <span class="eyebrow">Kontak &amp; Pemesanan</span>
      <h2>Yuk, Kunci Tanggal Liburan Anda</h2>
      <p>Isi formulir di bawah — pesanan akan diteruskan langsung ke WhatsApp kami beserta ringkasan kebutuhan perjalanan Anda.</p>
    </div>
    <div class="wrap">
      <div class="c-info reveal">
        <div class="c-item">
          <span class="ic"><svg viewBox="0 0 24 24" fill="none" width="22" height="22"><path d="M12 21s-7-5.2-7-11a7 7 0 1114 0c0 5.8-7 11-7 11z" stroke="#fbbf24" stroke-width="1.7"/><circle cx="12" cy="10" r="2.6" stroke="#fbbf24" stroke-width="1.7"/></svg></span>
          <div><b>Alamat Operasional</b><span><?= e(s('address')) ?></span></div>
        </div>
        <div class="c-item">
          <span class="ic"><svg viewBox="0 0 24 24" fill="none" width="22" height="22"><path d="M12 3a8 8 0 018 8c0 4.4-3.3 7.4-8 10-4.7-2.6-8-5.6-8-10a8 8 0 018-8z" stroke="#fbbf24" stroke-width="1.7"/><circle cx="12" cy="11" r="2.6" stroke="#fbbf24" stroke-width="1.7"/></svg></span>
          <div><b>WhatsApp</b><span><?= e(s('phone_display')) ?> (respon tercepat)</span></div>
        </div>
        <div class="c-item">
          <span class="ic"><svg viewBox="0 0 24 24" fill="none" width="22" height="22"><rect x="3" y="5.5" width="18" height="13" rx="2" stroke="#fbbf24" stroke-width="1.7"/><path d="M3.5 7l8.5 6 8.5-6" stroke="#fbbf24" stroke-width="1.7" stroke-linecap="round"/></svg></span>
          <div><b>Email</b><span><?= e(s('email')) ?></span></div>
        </div>
        <div class="c-item">
          <span class="ic"><svg viewBox="0 0 24 24" fill="none" width="22" height="22"><circle cx="12" cy="12" r="9" stroke="#fbbf24" stroke-width="1.7"/><path d="M12 7.5V12l3 2" stroke="#fbbf24" stroke-width="1.7" stroke-linecap="round"/></svg></span>
          <div><b>Jam Operasional</b><span><?= e(s('hours')) ?></span></div>
        </div>
      </div>
      <form id="bookingForm" class="reveal">
        <h3>Formulir Pemesanan Cepat</h3>
        <p>Setelah tombol diklik, Anda akan diarahkan ke WhatsApp dengan pesan yang sudah terisi otomatis.</p>
        <div class="field-row">
          <div class="field"><label for="nama">Nama Lengkap</label><input id="nama" type="text" placeholder="Nama Anda" required></div>
          <div class="field"><label for="telp">No. WhatsApp</label><input id="telp" type="tel" placeholder="08xx-xxxx-xxxx" required></div>
        </div>
        <div class="field-row">
          <div class="field"><label for="layanan">Pilih Layanan</label>
            <select id="layanan">
              <?php foreach ($services as $sv): ?><option><?= e($sv['title']) ?></option><?php endforeach; ?>
            </select>
          </div>
          <div class="field"><label for="durasi">Durasi</label>
            <select id="durasi">
              <option>1 hari</option><option>2 hari</option><option>3 hari</option><option>Lebih dari 3 hari</option>
            </select>
          </div>
        </div>
        <div class="field"><label for="pesan">Rencana Perjalanan</label><textarea id="pesan" placeholder="Contoh: 2 orang, tiba di YIA pukul 09.00, mau keliling Malioboro, Borobudur, dan pantai Indrayanti..."></textarea></div>
        <button type="submit" class="btn btn-primary">Kirim Pesanan ke WhatsApp</button>
      </form>
    </div>
  </div>
</section>
<?php }

function testimoni_section(): void { ?>
<section class="testimonials" id="testimoni">
  <div class="container">
    <div class="sec-head reveal">
      <span class="eyebrow">Testimoni Pelanggan</span>
      <h2>Kata Mereka Setelah Keliling Jogja</h2>
      <p>Kepercayaan pelanggan adalah bahan bakar kami untuk terus menjaga kualitas layanan.</p>
    </div>
    <div class="testi-grid">
      <div class="testi reveal">
        <div class="stars">★★★★★</div>
        <p>"Mobilnya bersih banget dan dingin AC-nya. Diantar sampai stasiun Tugu, proses tinggal tanda tangan. Perjalanan ke Borobudur lancar, pulangnya tinggal titip pesan via WhatsApp langsung dijemput."</p>
        <div class="who"><span class="ava">RD</span><div><b>Ratna Dewi</b><span>Liburan keluarga · Jakarta</span></div></div>
      </div>
      <div class="testi reveal">
        <div class="stars">★★★★★</div>
        <p>"Sewa motor tiga hari buat kuliah dan keliling pusat kota. Tarifnya jauh lebih murah dari yang kubayangkan, helm lengkap, dan ban selalu dicek. Bakal balik lagi kalau ke Jogja."</p>
        <div class="who"><span class="ava">FA</span><div><b>Fajar Aditya</b><span>Traveler solo · Surabaya</span></div></div>
      </div>
      <div class="testi reveal">
        <div class="stars">★★★★★</div>
        <p>"Kami rombongan 12 orang dari Malaysia, ambil Hiace dengan sopir. Sopirnya ramah, hafal rute pantai Gunung Kidul, dan komunikasi gampang karena fasih Inggris. Recommended!"</p>
        <div class="who"><span class="ava">AS</span><div><b>Aisyah Sofia</b><span>Trip komunitas · Malaysia</span></div></div>
      </div>
    </div>
  </div>
</section>
<?php }

function faq_section(): void { ?>
<section class="faq" id="faq">
  <div class="container">
    <div class="sec-head reveal">
      <span class="eyebrow">Pertanyaan Umum</span>
      <h2>Hal yang Paling Sering Ditanyakan</h2>
      <p>Belum menemukan jawabannya? Kirim pertanyaan Anda lewat WhatsApp — kami balas dengan cepat.</p>
    </div>
    <div class="faq-list">
      <details open class="reveal">
        <summary>Apa saja syarat untuk sewa mobil lepas kunci?</summary>
        <p>Anda cukup menyiapkan identitas asli berfoto (KTP, paspor, atau KITAS), SIM A yang masih berlaku, serta deposit yang akan dikembalikan penuh saat unit kembali dalam kondisi baik. Untuk motor, yang diperlukan adalah SIM C.</p>
      </details>
      <details class="reveal">
        <summary>Apakah tarif sudah termasuk bensin dan sopir?</summary>
        <p>Tarif lepas kunci mencakup unit dan bahan bakar awal, sedangkan bensin berikutnya ditanggung penyewa. Untuk paket dengan sopir, tarif sudah mencakup jasa sopir dalam durasi kesepakatan; kebutuhan bensin, tol, dan parkir mengikuti ketentuan yang disampaikan saat booking.</p>
      </details>
      <details class="reveal">
        <summary>Bagaimana kalau saya ingin memperpanjang masa sewa?</summary>
        <p>Bisa. Kabari kami selambat-lambatnya sebelum masa sewa berakhir. Selama unit belum dibooking pelanggan lain, perpanjangan dihitung dengan tarif harian yang sama sehingga Anda tidak perlu khawatir soal kenaikan harga.</p>
      </details>
      <details class="reveal">
        <summary>Apakah bisa diantar ke bandara atau stasiun saat tiba di Jogja?</summary>
        <p>Bisa. Layanan antar–jemput bandara YIA serta stasiun Tugu dan Lempuyangan tersedia mulai Rp 150 ribu per trip satu arah. Sertakan nomor penerbangan atau jadwal kereta saat memesan agar driver menunggu tepat waktu.</p>
      </details>
      <details class="reveal">
        <summary>Apakah unit bisa dipakai ke luar kota, misalnya Semarang atau Solo?</summary>
        <p>Boleh, selama disepakati di awal sewa. Beberapa rute jauh mungkin dikenakan penyesuaian tarif ringan karena jarak tempuh dan usia pakai unit — tim kami akan memberitahu total biayanya secara transparan sebelum Anda mengonfirmasi.</p>
      </details>
      <details class="reveal">
        <summary>Bagaimana prosedur jika terjadi kendala di tengah perjalanan?</summary>
        <p>Simpan nomor WhatsApp kami. Begitu ada kendala — ban kempes, mesin bandel, atau kecelakaan ringan — hubungi kami dan tim akan mengirim bantuan atau unit pengganti sesuai situasi. Dukungan ini gratis selama masa sewa.</p>
      </details>
    </div>
  </div>
</section>
<?php }

/* ==================== HALAMAN DAFTAR ==================== */
function page_layanan(): void {
    $services = get_services();
    page_start(['active' => 'layanan',
        'title' => 'Layanan Sewa Kendaraan Sindu Trans Yogyakarta',
        'desc' => 'Sewa mobil lepas kunci, sewa mobil dengan driver, sewa motor, paket wisata, antar–jemput bandara YIA, sewa bulanan, dan penginapan di Yogyakarta.',
        'canonical' => url('layanan')]);
    page_hero('Layanan Kami', 'Satu Portal untuk Semua Kebutuhan Perjalanan', 'Dari roda dua sampai armada rombongan, dari halte bandara sampai tempat tidur nyaman — pilih layanan di bawah ini untuk melihat detail, harga, dan cara memesan.'); ?>
<section><div class="container"><div class="grid-3 grid-svc">
<?php foreach ($services as $sv): ?>
  <div class="card svc reveal">
    <a class="card-link" href="<?= e(url($sv['slug'])) ?>">
      <img class="card-img" src="<?= e(img($sv['image'])) ?>" alt="<?= e($sv['title']) ?>">
      <h3><?= e($sv['title']) ?></h3>
      <p><?= e($sv['excerpt']) ?></p>
    </a>
    <span class="price"><?= e($sv['price_label']) ?></span>
    <div class="card-actions">
      <a class="more" href="<?= e(url($sv['slug'])) ?>">Lihat detail &amp; pesan →</a>
      <a class="btn-wa-card" href="<?= e(wa('Halo Sindu Trans, saya tertarik dengan layanan ' . $sv['title'] . '. Boleh tanya ketersediaan dan harga?')) ?>" target="_blank" rel="noopener"><?= wa_icon() ?>Chat WA</a>
    </div>
  </div>
<?php endforeach; ?>
</div></div></section>
<?php kontak_section(); page_end();
}

function page_armada(): void {
    $vehicles = get_vehicles();
    page_start(['active' => 'armada',
        'title' => 'Armada & Harga Sewa Kendaraan Sindu Trans Jogja',
        'desc' => 'Sewa Toyota Avanza, Brio, Xenia, Innova, Ayla, Hiace, Elf, dan bus pariwisata di Yogyakarta. Harga harian transparan, unit terawat.',
        'canonical' => url('armada')]);
    page_hero('Armada Sindu Trans', 'Pilih Kendaraan yang Paling Pas untuk Perjalanan Anda', 'City car irit untuk solo traveler, MPV nyaman untuk keluarga, hingga Hiace, Elf, dan bus pariwisata untuk rombongan besar. Klik unit untuk melihat foto, harga, dan detail lengkap.'); ?>
<section><div class="container"><div class="grid-3 grid-svc">
<?php foreach ($vehicles as $v):
  $drvOnly = (int)$v['price_lepas'] <= 0; ?>
  <div class="card svc reveal">
    <a class="card-link" href="<?= e(url($v['slug'])) ?>">
      <img class="card-img" src="<?= e(img($v['image'])) ?>" alt="Sewa <?= e($v['name']) ?> di Yogyakarta">
      <h3><?= e($v['name']) ?></h3>
      <p class="cat"><?= e($v['category']) ?> · <?= e($v['seats']) ?> · <?= e($v['transmission']) ?></p>
    </a>
    <span class="price"><?= $drvOnly ? rp($v['price_driver']) . '/hari' : rp($v['price_lepas']) . '/hari' ?></span>
    <div class="card-actions">
      <a class="more" href="<?= e(url($v['slug'])) ?>">Detail armada →</a>
      <a class="btn-wa-card" href="<?= e(wa('Halo Sindu Trans, saya mau tanya ketersediaan ' . $v['name'] . '. Apakah unitnya ready?')) ?>" target="_blank" rel="noopener"><?= wa_icon() ?>Chat WA</a>
    </div>
  </div>
<?php endforeach; ?>
</div>
<div class="center-cta reveal"><a class="btn btn-primary" href="<?= e(wa('Halo Sindu Trans, saya ingin konsultasi unit armada yang paling cocok untuk perjalanan saya.')) ?>" target="_blank" rel="noopener">Konsultasi Unit via WhatsApp</a></div>
</div></section>
<?php faq_section(); page_end();
}

function page_artikel(): void {
    $posts = get_articles();
    page_start(['active' => 'artikel',
        'title' => 'Artikel & Tips Sewa Kendaraan di Yogyakarta — Sindu Trans',
        'desc' => 'Kumpulan tips sewa mobil, motor, rute wisata Jogja, anggaran, dan prosedur sewa di Sindu Trans — baca dulu sebelum berangkat.',
        'canonical' => url('artikel')]);
    page_hero('Artikel & Tips', 'Baca Dulu Sebelum Sewa', 'Panduan singkat dari tim Sindu Trans agar perjalanan Anda makin mulus — dari memilih layanan, menghitung anggaran, sampai rute favorit.'); ?>
<section><div class="container"><div class="grid-3">
<?php foreach ($posts as $p): ?>
  <div class="card post reveal">
    <a class="post-link" href="<?= e(url($p['slug'])) ?>">
      <h3><?= e($p['title']) ?></h3>
      <p><?= e($p['excerpt']) ?></p>
    </a>
    <a class="more" href="<?= e(url($p['slug'])) ?>">Baca selengkapnya →</a>
  </div>
<?php endforeach; ?>
</div></div></section>
<?php kontak_section(); page_end();
}

function page_tentang(): void {
    page_start(['active' => 'tentang',
        'title' => 'Tentang Kami — Sindu Trans Rental Yogyakarta',
        'desc' => 'Sindu Trans adalah penyedia jasa sewa mobil dan motor di Yogyakarta: unit terawat, tarif transparan, dan pelayanan responsif untuk wisatawan lokal maupun mancanegara.',
        'canonical' => url('tentang-kami.html')]);
    page_hero('Tentang Sindu Trans', 'Andalan Wisatawan untuk Keliling Yogyakarta', 'Dari satu ide sederhana membantu tetangga mengantar tamu, tumbuh jasa rental yang kini menjadi andalan wisatawan lokal dan mancanegara.'); ?>
<section class="about"><div class="container wrap">
  <div class="imgbox reveal">
    <img src="<?= e(img('assets/img/services/motor.jpg')) ?>" alt="Motor matic rental Sindu Trans siap menemani perjalanan di Jogja">
    <div class="tagline">Dari stasiun, bandara, sampai pinggiran pantai — Sindu Trans siap mengantar.</div>
  </div>
  <div class="reveal">
    <p><a class="ext" href="https://www.sindutrans.id/" target="_blank" rel="noopener">Sindu Trans</a> adalah penyedia jasa sewa mobil dan motor di Yogyakarta yang sudah lama menjadi pilihan wisatawan lokal maupun mancanegara. Kami memahami bahwa perjalanan yang menyenangkan dimulai dari kendaraan yang nyaman, tarif yang transparan, dan pelayanan yang responsif.</p>
    <p>Baik Anda datang sendirian untuk urusan kuliah, liburan keluarga, trip komunitas, hingga keperluan foto prewedding ke destinasi ikonik Jogja — kami punya solusi transportasi yang menyesuaikan anggaran Anda.</p>
    <ul class="points">
      <li><span class="dot">1</span> Pilihan lepas kunci maupun dengan sopir berpengalaman</li>
      <li><span class="dot">2</span> Unit matic terawat dan selalu dibersihkan sebelum serah terima</li>
      <li><span class="dot">3</span> Harga jelas di awal tanpa biaya tersembunyi</li>
      <li><span class="dot">4</span> Bisa antar–jemput bandara YIA, stasiun Tugu &amp; Lempuyangan</li>
    </ul>
    <div class="btn-row">
      <a class="btn btn-primary" href="<?= e(wa('Halo Sindu Trans, saya ingin bertanya tentang sewa kendaraan di Yogyakarta.')) ?>" target="_blank" rel="noopener">Hubungi Kami</a>
      <a class="btn btn-outline" href="<?= e(url('layanan')) ?>">Lihat Layanan</a>
    </div>
  </div>
</div></section>
<div class="article-fold">
<section class="foldable"><div class="container article-body reveal">
  <?= article_body_html(s('about_article')) /* teks profil — diedit lewat admin panel */ ?>
</div></section>
<div class="fold-more"><button type="button" class="more-toggle" hidden>Selengkapnya ↓</button></div>
</div>
<?php kontak_section(); page_end();
}

function page_kontak(): void {
    page_start(['active' => 'kontak',
        'title' => 'Kontak & Pemesanan — Sindu Trans Yogyakarta',
        'desc' => 'Hubungi Sindu Trans via WhatsApp ' . s('phone_display') . ' untuk sewa mobil, motor, antar–jemput bandara YIA, dan penginapan di Yogyakarta.',
        'canonical' => url('kontak')]);
    page_hero('Kontak & Pemesanan', 'Yuk, Kunci Tanggal Liburan Anda', 'Tim kami siap membalas cepat setiap hari pukul 06.00–21.00 WIB — antar–jemput bandara dan stasiun mengikuti jadwal perjalanan Anda.');
    kontak_section();
    faq_section();
    page_end();
}

function page_404(): void {
    http_response_code(404);
    page_start(['title' => 'Halaman Tidak Ditemukan — Sindu Trans',
        'desc' => 'Halaman yang Anda cari tidak ditemukan. Kembali ke beranda Sindu Trans.']);
    page_hero('Ups…', 'Halaman Tidak Ditemukan', 'Alamat yang Anda buka tidak ada atau sudah dipindahkan. Jangan khawatir — armada kami tetap siap di garasi.'); ?>
<section><div class="container center-cta" style="padding-bottom:40px">
  <div class="btn-row" style="justify-content:center">
    <a class="btn btn-primary" href="<?= e(url('')) ?>">Kembali ke Beranda</a>
    <a class="btn btn-outline" href="<?= e(url('layanan')) ?>">Lihat Layanan</a>
    <a class="btn btn-outline" href="<?= e(wa('Halo Sindu Trans, saya tidak menemukan halaman yang saya cari — bisa dibantu?')) ?>" target="_blank" rel="noopener">Tanya via WhatsApp</a>
  </div>
</div></section>
<?php page_end();
}
