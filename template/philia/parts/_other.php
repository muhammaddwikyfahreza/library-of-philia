<?php
/**
 * Philia: pembungkus halaman konten (Informasi, Berita, Bantuan, Pustakawan, detail, dll.)
 * $main_content dari core di-echo tanpa diubah.
 */
?>

<div class="result-search ph-halaman">
    <section id="section1">
        <header class="c-header">
          <?php include '_navbar.php'; ?>
        </header>
        <div class="ph-halaman-atas">
          <?php include '_search-form.php'; ?>
        </div>
    </section>

    <?php if ($_GET['p'] !== 'show_detail') : ?>
    <main id="isi" tabindex="-1" class="container ph-seksi ph-konten">
        <h1 class="ph-konten-judul"><?= $_GET['p'] === 'login' ? 'Masuk Pustakawan' : $page_title ?></h1>
        <div class="ph-garis ph-garis-kiri" aria-hidden="true"></div>
        <?php if ($_GET['p'] === 'librarian') : ?>
            <div class="ph-pustakawan"><?= $main_content ?></div>
        <?php else : ?>
            <div class="ph-konten-isi"><?= $main_content ?></div>
        <?php endif; ?>
    </main>
    <?php else : ?>
        <main id="isi" tabindex="-1"><?= $main_content ?></main>
    <?php endif; ?>
</div>
