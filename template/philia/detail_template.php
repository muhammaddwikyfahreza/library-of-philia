<?php
/**
 * Philia: detail bibliografi
 * Semua variabel dari core tetap dipakai. Kelas bookMarkBook, data-*, dan target modal
 * (#mediaSocialModal) sama dengan template default karena dipakai assets/js/app_jquery.js.
 * Label Bookmark/Bookmarked/Share tetap lewat __() karena core mengirim label pengganti lewat AJAX.
 */
$setBookmarked = trim(isset($_SESSION['bookmark'][$biblio_id]) ? 'bg-success text-white' : ''); // bg-success = penanda aktif, dibaca app_jquery.js
?>

<div class="container ph-detail">
    <div class="ph-detail-grid">
        <aside class="ph-detail-kiri">
            <div class="ph-detail-sampul">
              <?= $image; ?>
            </div>
            <div class="ph-detail-aksi">
                <a href="#" data-id="<?= $biblio_id ?>" data-detail="true" class="bookMarkBook <?= $setBookmarked ?>">
                    <i class="fas fa-bookmark" aria-hidden="true"></i>
                    <?= in_array($biblio_id, $_SESSION['bookmark']??[]) ? __('Bookmarked') : __('Bookmark') ?>
                </a>
                <a href="javascript:void(0)" data-toggle="modal" data-id="<?= $biblio_id ?>" data-title="<?= $title ?>" data-target="#mediaSocialModal">
                    <i class="fas fa-share-alt" aria-hidden="true"></i>
                    <?= __('Share') ?>
                </a>
            </div>
        </aside>

        <div class="ph-detail-kanan">
            <p class="ph-detail-gmd"><i class="fas fa-star mr-1" aria-hidden="true"></i> <?= $gmd_name; ?></p>
            <h1 class="ph-detail-judul"><?= stripslashes($title); ?></h1>
            <p class="ph-sub ph-detail-pengarang"><?= str_replace("<br />", '; ', $authors); ?></p>
            <div class="ph-garis ph-garis-kiri" aria-hidden="true"></div>

            <div class="ph-detail-catatan">
              <?= $notes ? $notes : '<p><em>Belum ada deskripsi untuk kisah ini.</em></p>'; ?>
            </div>

            <section class="ph-panel ph-detail-blok">
                <h2 class="ph-detail-subjudul">Ketersediaan</h2>
                <?= ($availability) ? $availability : '<p class="ph-sub">Belum ada data eksemplar.</p>'; ?>
            </section>

            <section class="ph-panel ph-detail-blok">
                <h2 class="ph-detail-subjudul">Informasi Detail</h2>
                <dl class="ph-dl">
                    <dt>Judul Seri</dt>
                    <dd><div itemprop="alternativeHeadline" property="alternativeHeadline"><?php echo ($series_title) ? $series_title : '-'; ?></div></dd>
                    <dt>No. Panggil</dt>
                    <dd><div><?php echo ($call_number) ? $call_number : '-'; ?></div></dd>
                    <dt>Penerbit</dt>
                    <dd>
                        <span itemprop="publisher" property="publisher" itemtype="http://schema.org/Organization" itemscope><?php echo $publish_place ?></span> :
                        <span itemprop="publisher" property="publisher"><?php echo $publisher_name ?></span>.,
                        <span itemprop="datePublished" property="datePublished"><?php echo $publish_year ?></span>
                    </dd>
                    <dt>Deskripsi Fisik</dt>
                    <dd><div itemprop="numberOfPages" property="numberOfPages"><?php echo ($collation) ? $collation : '-'; ?></div></dd>
                    <dt>Bahasa</dt>
                    <dd><div><meta itemprop="inLanguage" property="inLanguage" content="<?php echo $language_name ?>"/><?php echo $language_name ?></div></dd>
                    <dt>ISBN/ISSN</dt>
                    <dd><div itemprop="isbn" property="isbn"><?php echo ($isbn_issn) ? $isbn_issn : '-'; ?></div></dd>
                    <dt>Klasifikasi</dt>
                    <dd><div><?php echo ($classification) ? $classification : '-'; ?></div></dd>
                    <dt>Tipe Isi</dt>
                    <dd><div itemprop="bookFormat" property="bookFormat"><?php echo ($content_type) ? $content_type : '-'; ?></div></dd>
                    <dt>Tipe Media</dt>
                    <dd><div itemprop="bookFormat" property="bookFormat"><?php echo ($media_type) ? $media_type : '-'; ?></div></dd>
                    <dt>Tipe Pembawa</dt>
                    <dd><div itemprop="bookFormat" property="bookFormat"><?php echo ($carrier_type) ? $carrier_type : '-'; ?></div></dd>
                    <dt>Edisi</dt>
                    <dd><div itemprop="bookEdition" property="bookEdition"><?php echo ($edition) ? $edition : '-'; ?></div></dd>
                    <dt>Subjek</dt>
                    <dd><div class="s-subject" itemprop="keywords" property="keywords"><?php echo ($subjects) ? $subjects : '-'; ?></div></dd>
                    <dt>Info Detail Spesifik</dt>
                    <dd><div><?php echo ($spec_detail_info) ? $spec_detail_info : '-'; ?></div></dd>
                    <dt>Pernyataan Tanggungjawab</dt>
                    <dd><div itemprop="author" property="author"><?php echo ($sor) ? $sor : '-'; ?></div></dd>
                </dl>
            </section>

          <?php if (count($biblio_custom) > 0) : ?>
            <section class="ph-panel ph-detail-blok">
                <h2 class="ph-detail-subjudul">Informasi Lainnya</h2>
                <dl class="ph-dl">
                  <?php foreach ($biblio_custom as $item) : ?>
                    <dt><?= $item['label']; ?></dt>
                    <dd><div itemprop="alternativeHeadline" property="alternativeHeadline"><?php echo ($item['value']) ? $item['value'] : '-'; ?></div></dd>
                  <?php endforeach; ?>
                </dl>
            </section>
          <?php endif; ?>

            <section class="ph-panel ph-detail-blok">
                <h2 class="ph-detail-subjudul">Versi Lain/Terkait</h2>
                <div><?php echo ($related) ? $related : '<p class="ph-sub">Tidak ada versi lain.</p>'; ?></div>
            </section>

            <section class="ph-panel ph-detail-blok">
                <h2 id="attachment" class="ph-detail-subjudul">Lampiran Berkas</h2>
                <div itemprop="associatedMedia"><?= !$file_att ? '<p class="ph-sub">Tidak ada lampiran.</p>' : $file_att ; ?></div>
            </section>

            <section class="ph-panel ph-detail-blok">
                <h2 id="comment" class="ph-detail-subjudul">Komentar</h2>
              <?php echo showComment($biblio_id); ?>
              <?php if(!isset($_SESSION['mid']) && $sysconf['comment']['enable']) : ?>
                  <a href="index.php?p=member" class="btn btn-outline-primary mt-2">Masuk untuk menulis komentar</a>
              <?php endif; ?>
            </section>
        </div>
    </div>
</div>
