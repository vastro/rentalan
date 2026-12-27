<?php
/* Template front (bagian 2): halaman detail layanan, armada, dan artikel. */

function related_cards(array $rows, string $skipSlug, string $type): void {
    $n = 0;
    foreach ($rows as $r) {
        if ($r['slug'] === $skipSlug || $n >= 3) continue;
        $n++;
        if ($type === 'vehicle') {
            $drvOnly = (int)$r['price_lepas'] <= 0; ?>
    <a class="card svc reveal" href="<?= e(url($r['slug'])) ?>">
      <img class="card-img" src="<?= e(img($r['image'])) ?>" alt="Sewa <?= e($r['name']) ?> di Yogyakarta">
      <h3><?= e($r['name']) ?></h3>
      <p class="cat"><?= e($r['category']) ?> · <?= e($r['seats']) ?></p>
      <span class="price"><?= $drvOnly ? rp($r['price_driver']) . '/hari' : rp($r['price_lepas']) . '/hari' ?></span>
      <span class="more">Detail armada →</span>
    </a>
    <?php } else { ?>
    <a class="card svc reveal" href="<?= e(url($r['slug'])) ?>">
      <img class="card-img" src="<?= e(img($r['image'])) ?>" alt="<?= e($r['title']) ?>">
      <h3><?= e($r['title']) ?></h3>
      <p><?= e($r['excerpt']) ?></p>
      <span class="price"><?= e($r['price_label']) ?></span>
      <span class="more">Lihat detail &amp; pesan →</span>
    </a>
    <?php }
    }
    if ($n === 0) echo '<p class="cat">Belum ada konten terkait lainnya.</p>';
}

/* ============================ DETAIL LAYANAN ============================ */
function page_service(array $sv): void {
    page_start(['active' => 'layanan',
        'title' => $sv['title'] . ' — Sindu Trans Yogyakarta',
        'desc'  => mb_substr($sv['excerpt'], 0, 155),
        'canonical' => url($sv['slug'])]);
    page_hero('Layanan Sindu Trans', $sv['title'], $sv['excerpt'], [['Layanan', url('layanan')], [$sv['title'], '']]); ?>
<section><div class="container detail-wrap">
  <div class="reveal">
    <div class="frame detail-img"><img src="<?= e(img($sv['image'])) ?>" alt="<?= e($sv['title']) ?> — Sindu Trans Yogyakarta"></div>
  </div>
  <aside class="price-card reveal">
    <h3><?= e($sv['title']) ?></h3>
    <span class="price big"><?= e($sv['price_label']) ?></span>
    <ul>
      <li>Unit terawat &amp; dibersihkan sebelum serah terima</li>
      <li>Panduan rute &amp; titik parkir dari tim lokal</li>
      <li>Dukungan darurat selama masa sewa</li>
      <li>Bisa antar–jemput bandara YIA &amp; stasiun Tugu/Lempuyangan</li>
    </ul>
    <a class="btn btn-primary" href="<?= e(wa('Halo Sindu Trans, saya ingin memesan layanan "' . $sv['title'] . '". Mohon info ketersediaan dan harga terbaiknya.')) ?>" target="_blank" rel="noopener">Pesan via WhatsApp</a>
    <a class="btn btn-outline" href="<?= e(url('armada')) ?>">Lihat Armada</a>
  </aside>
</div></section>
<div class="article-fold">
<section class="foldable"><div class="container article-body reveal">
  <?= article_body_html($sv['article']) ?>
</div></section>
<div class="fold-more"><button type="button" class="more-toggle" hidden>Selengkapnya ↓</button></div>
</div>
<section><div class="container">
  <div class="sec-head reveal"><span class="eyebrow">Layanan Lainnya</span><h2>Jelajahi Layanan Sindu Trans yang Lain</h2></div>
  <div class="grid-3"><?php related_cards(get_services(), $sv['slug'], 'service'); ?></div>
</div></section>
<?php kontak_section(); page_end();
}

/* ============================ DETAIL ARMADA ============================ */
function page_vehicle(array $v): void {
    $drvOnly = (int)$v['price_lepas'] <= 0;
    $waText = 'Halo Sindu Trans, saya ingin sewa ' . $v['name'] . ' di Jogja' .
        ($drvOnly ? ' (dengan driver)' : '') . '. Mohon info ketersediaan dan harga untuk tanggal rencana perjalanan saya.';
    page_start(['active' => 'armada',
        'title' => 'Sewa ' . $v['name'] . ' Jogja — Harga ' . ($drvOnly ? rp($v['price_driver']) . '/hari' : rp($v['price_lepas']) . '/hari') . ' | Sindu Trans',
        'desc'  => mb_substr($v['excerpt'], 0, 155),
        'canonical' => url($v['slug'])]);
    page_hero('Armada Sindu Trans', 'Sewa ' . $v['name'] . ' di Jogja', $v['excerpt'], [['Armada', url('armada')], [$v['name'], '']]); ?>
<section><div class="container detail-wrap">
  <div class="reveal">
    <div class="frame detail-img"><img src="<?= e(img($v['image'])) ?>" alt="Foto <?= e($v['name']) ?> rental Sindu Trans Yogyakarta"></div>
  </div>
  <aside class="price-card reveal">
    <h3><?= e($v['name']) ?></h3>
    <p class="cat"><?= e($v['category']) ?></p>
    <div class="price-rows">
      <div class="prow"><span>Lepas kunci (24 jam)</span><b><?= $drvOnly ? '— pakai sopir' : rp($v['price_lepas']) . '/hari' ?></b></div>
      <div class="prow"><span>Dengan driver</span><b><?= rp($v['price_driver']) . '/hari' ?></b></div>
      <div class="prow"><span>Kapasitas</span><b><?= e($v['seats']) ?></b></div>
      <div class="prow"><span>Transmisi</span><b><?= e($v['transmission']) ?></b></div>
    </div>
    <a class="btn btn-primary" href="<?= e(wa($waText)) ?>" target="_blank" rel="noopener">Pesan <?= e($v['name']) ?> via WhatsApp</a>
    <a class="btn btn-outline" href="<?= e(url('layanan')) ?>">Lihat Layanan Lain</a>
    <p class="mini-note">*Tarif mulai. Bensin ditanggung penyewa untuk lepas kunci; BBM–tol–parkir mengikuti ketentuan untuk paket luar kota dengan driver.</p>
  </aside>
</div></section>
<div class="article-fold">
<section class="foldable"><div class="container article-body reveal">
  <?= article_body_html($v['article']) ?>
</div></section>
<div class="fold-more"><button type="button" class="more-toggle" hidden>Selengkapnya ↓</button></div>
</div>
<section><div class="container">
  <div class="sec-head reveal"><span class="eyebrow">Armada Lainnya</span><h2>Unit Lain yang Mungkin Cocok untuk Anda</h2></div>
  <div class="grid-3"><?php related_cards(get_vehicles(), $v['slug'], 'vehicle'); ?></div>
</div></section>
<?php kontak_section(); page_end();
}

/* ============================ DETAIL ARTIKEL ============================ */
function page_article(array $p): void {
    page_start(['active' => 'artikel',
        'title' => $p['title'] . ' — Artikel Sindu Trans',
        'desc'  => mb_substr($p['excerpt'], 0, 155),
        'canonical' => url($p['slug'])]);
    page_hero('Artikel & Tips Sindu Trans', $p['title'], $p['excerpt'], [['Artikel', url('artikel')], [$p['title'], '']]); ?>
<div class="article-fold">
<section class="foldable"><div class="container article-body narrow reveal">
  <?= article_body_html($p['body']) ?>
</div></section>
<div class="fold-more"><button type="button" class="more-toggle" hidden>Selengkapnya ↓</button></div>
</div>
<section><div class="container">
  <div class="sec-head reveal"><span class="eyebrow">Baca Juga</span><h2>Artikel Lainnya</h2></div>
  <div class="grid-3">
    <?php foreach (get_articles(3) as $r): if ($r['slug'] === $p['slug']) continue; ?>
    <div class="card post reveal">
      <a class="post-link" href="<?= e(url($r['slug'])) ?>">
        <h3><?= e($r['title']) ?></h3>
        <p><?= e($r['excerpt']) ?></p>
      </a>
      <a class="more" href="<?= e(url($r['slug'])) ?>">Baca selengkapnya →</a>
    </div>
    <?php endforeach; ?>
  </div>
  <div class="center-cta reveal">
    <a class="btn btn-primary" href="<?= e(wa('Halo Sindu Trans, saya baru membaca artikel di situs Anda dan ingin bertanya tentang sewa kendaraan.')) ?>" target="_blank" rel="noopener">Tanya Sindu Trans via WhatsApp</a>
  </div>
</div></section>
<?php page_end();
}
