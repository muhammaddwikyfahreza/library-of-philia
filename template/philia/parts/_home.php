<?php
/**
 * Philia: beranda "Langit Para Titan"
 * Seksi koleksi tetap mengikuti opsi tema di admin (classic_popular_collection, dst.).
 */

$ph_topics = [
  ['callnumber' => 8, 'icon' => 'sastra', 'text' => 'Sastra'],
  ['callnumber' => 3, 'icon' => 'sosial', 'text' => 'Ilmu Sosial'],
  ['callnumber' => 6, 'icon' => 'terapan', 'text' => 'Ilmu Terapan'],
  ['callnumber' => 7, 'icon' => 'seni', 'text' => 'Seni &amp; Rekreasi'],
];
?>

<section id="section1" class="ph-hero">
    <header class="c-header">
      <?php include '_navbar.php'; ?>
    </header>
    <div class="ph-hero-isi container">
        <p class="ph-judul ph-hero-nama" aria-hidden="true"><?php echo htmlspecialchars(mb_strtoupper($sysconf['library_name'])); ?></p>
        <p class="ph-sub ph-hero-tagline">Di bawah langit para Titan, setiap kisah menunggu untuk dibaca.</p>
    </div>
  <?php include '_search-form.php'; ?>
</section>

<main id="isi" tabindex="-1">
<h1 class="sr-only">Beranda <?= htmlspecialchars($sysconf['library_name']) ?></h1>
<div id="slims-home">
    <section class="container ph-seksi">
        <h2 class="ph-seksi-judul text-center">Pilih rasi yang ingin kau telusuri</h2>
        <div class="ph-garis" aria-hidden="true"></div>
        <ul class="ph-topik">
          <?php foreach ($ph_topics as $t) : ?>
            <li>
                <a href="index.php?callnumber=<?= $t['callnumber'] ?>&search=search">
                    <img src="<?= assets('images/topik/' . $t['icon'] . '.svg'); ?>" width="64" height="64" alt=""/>
                    <span><?= $t['text'] ?></span>
                </a>
            </li>
          <?php endforeach; ?>
            <li>
                <a href="javascript:void(0)" data-toggle="modal" data-target="#exampleModal">
                    <img src="<?= assets('images/topik/lainnya.svg'); ?>" width="64" height="64" alt=""/>
                    <span>Rasi lainnya…</span>
                </a>
            </li>
        </ul>
    </section>

  <?php if ($sysconf['template']['classic_popular_collection']) : ?>
    <section class="container ph-seksi">
        <h2 class="ph-seksi-judul">Gulungan yang Paling Dicari</h2>
        <p class="ph-sub ph-seksi-sub">Kisah yang paling sering dipinjam para penjelajah.</p>
        <slims-group-subject url="index.php?p=api/subject/popular"></slims-group-subject>
        <slims-collection url="index.php?p=api/biblio/popular"></slims-collection>
    </section>
  <?php endif; ?>

  <?php if ($sysconf['template']['classic_new_collection']) : ?>
    <section class="container ph-seksi">
        <h2 class="ph-seksi-judul">Baru Tiba dari Cakrawala</h2>
        <p class="ph-sub ph-seksi-sub">Koleksi yang baru saja dicatat ke dalam arsip.</p>
        <slims-group-subject url="index.php?p=api/subject/latest"></slims-group-subject>
        <slims-collection url="index.php?p=api/biblio/latest"></slims-collection>
    </section>
  <?php endif; ?>

  <?php if ($sysconf['template']['classic_top_reader']) : ?>
    <section class="container ph-seksi">
        <h2 class="ph-seksi-judul">Para Pembaca Teladan Tahun Ini</h2>
        <p class="ph-sub ph-seksi-sub">Mereka yang paling setia menjelajahi arsip.</p>
        <slims-group-member url="index.php?p=api/member/top"></slims-group-member>
    </section>
  <?php endif; ?>
</div>
</main>
