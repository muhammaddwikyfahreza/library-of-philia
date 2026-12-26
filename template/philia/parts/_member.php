<?php
/**
 * Philia: area anggota (login dan halaman anggota)
 * $main_content dari core di-echo tanpa diubah; tampilannya diatur lewat CSS (.ph-anggota ...).
 */
?>

<?php if ($is_login) : ?>

    <div class="member-area ph-anggota">
        <section id="section1">
            <header class="c-header">
              <?php include '_navbar.php'; ?>
            </header>
        </section>

        <main id="isi" tabindex="-1" class="container ph-seksi">
            <h1 class="ph-konten-judul">Ruang Penjelajah</h1>
            <div class="ph-garis ph-garis-kiri" aria-hidden="true"></div>
            <div class="ph-anggota-isi">
              <?php echo $main_content; ?>
            </div>
        </main>
    </div>

<?php else: ?>

    <div class="result-search page-member-area ph-anggota">
        <section id="section1">
            <header class="c-header">
              <?php include '_navbar.php'; ?>
            </header>
            <div class="ph-halaman-atas">
              <?php include '_search-form.php'; ?>
            </div>
        </section>

        <main id="isi" tabindex="-1" class="container ph-seksi">
            <div class="ph-masuk ph-panel">
                <p class="ph-label">Area Anggota</p>
                <h1 class="ph-konten-judul">Masuk ke Arsip</h1>
                <div class="ph-garis ph-garis-kiri" aria-hidden="true"></div>
              <?php echo $main_content; ?>
            </div>
        </main>
    </div>

<?php endif; ?>
