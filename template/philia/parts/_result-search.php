<?php
# @Author: Waris Agung Widodo <user>
# @Date:   2018-01-23T11:32:46+07:00
# @Email:  ido.alit@gmail.com
# @Filename: _result-search.php
# @Last modified by:   user
# @Last modified time: 2018-01-26T16:53:58+07:00

?>

<div class="result-search ph-hasil">
    <section id="section1">
        <header class="c-header">
          <?php include '_navbar.php'; ?>
        </header>
        <div class="ph-halaman-atas">
          <?php include '_search-form.php'; ?>
        </div>
    </section>

    <main id="isi" tabindex="-1" class="container ph-seksi ph-hasil-isi">
        <h1 class="sr-only">Hasil pencarian</h1>
        <div class="row">
            <aside class="col-lg-3 ph-filter" aria-label="Saring hasil">
                <h2 class="ph-label">Saring berdasarkan</h2>
                <?= $engine->getFilter($opac, true) ?>
            </aside>
            <div class="col-lg-9">
                <div class="ph-hasil-bar">
                    <div class="ph-hasil-info">
                        <?php
                        $ph_kw = (mb_strlen($keywords) > 30) ? mb_substr($keywords, 0, 30) . '…' : $keywords;
                        echo 'Ditemukan <strong>' . (int) $engine->getNumRows() . '</strong> kisah';
                        if (trim($keywords) !== '') echo ' untuk <em class="search-keyword-info" title="' . htmlspecialchars($keywords, ENT_QUOTES) . '">' . htmlspecialchars($ph_kw, ENT_QUOTES) . '</em>';
                        ?>
                    </div>
                    <div class="ph-hasil-alat">
                        <label class="ph-label mb-0" for="search-order">Urutkan</label>
                        <select class="custom-select custom-select-sm" id="search-order"><?= $sort_select ?></select>
                        <form method="POST" action="<?= $_SERVER['PHP_SELF'] . '?' . http_build_query(array_filter($_GET, fn($key) => $key !== 'csrf_token', ARRAY_FILTER_USE_KEY)) ?>">
                            <?php if(($_SESSION['LIST_VIEW'] ?? 'list') === 'list'): ?>
                                <input type="hidden" name="csrf_token" value="<?= $opac->getCsrf() ?>"/>
                                <input type="hidden" name="view" value="grid" />
                                <button type="submit" class="btn btn-sm btn-outline-secondary ph-tombol-ikon" aria-label="Ganti tampilan">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" class="bi bi-grid" viewBox="0 0 16 16">
                                        <path d="M1 2.5A1.5 1.5 0 0 1 2.5 1h3A1.5 1.5 0 0 1 7 2.5v3A1.5 1.5 0 0 1 5.5 7h-3A1.5 1.5 0 0 1 1 5.5v-3zM2.5 2a.5.5 0 0 0-.5.5v3a.5.5 0 0 0 .5.5h3a.5.5 0 0 0 .5-.5v-3a.5.5 0 0 0-.5-.5h-3zm6.5.5A1.5 1.5 0 0 1 10.5 1h3A1.5 1.5 0 0 1 15 2.5v3A1.5 1.5 0 0 1 13.5 7h-3A1.5 1.5 0 0 1 9 5.5v-3zm1.5-.5a.5.5 0 0 0-.5.5v3a.5.5 0 0 0 .5.5h3a.5.5 0 0 0 .5-.5v-3a.5.5 0 0 0-.5-.5h-3zM1 10.5A1.5 1.5 0 0 1 2.5 9h3A1.5 1.5 0 0 1 7 10.5v3A1.5 1.5 0 0 1 5.5 15h-3A1.5 1.5 0 0 1 1 13.5v-3zm1.5-.5a.5.5 0 0 0-.5.5v3a.5.5 0 0 0 .5.5h3a.5.5 0 0 0 .5-.5v-3a.5.5 0 0 0-.5-.5h-3zm6.5.5A1.5 1.5 0 0 1 10.5 9h3a1.5 1.5 0 0 1 1.5 1.5v3a1.5 1.5 0 0 1-1.5 1.5h-3A1.5 1.5 0 0 1 9 13.5v-3zm1.5-.5a.5.5 0 0 0-.5.5v3a.5.5 0 0 0 .5.5h3a.5.5 0 0 0 .5-.5v-3a.5.5 0 0 0-.5-.5h-3z"/>
                                    </svg>
                                </button>
                            <?php else: ?>
                                <input type="hidden" name="view" value="list" />
                                <button type="submit" class="btn btn-sm btn-outline-secondary ph-tombol-ikon" aria-label="Ganti tampilan">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" class="bi bi-view-list" viewBox="0 0 16 16">
                                        <path d="M3 4.5h10a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2zm0 1a1 1 0 0 0-1 1v3a1 1 0 0 0 1 1h10a1 1 0 0 0 1-1v-3a1 1 0 0 0-1-1H3zM1 2a.5.5 0 0 1 .5-.5h13a.5.5 0 0 1 0 1h-13A.5.5 0 0 1 1 2zm0 12a.5.5 0 0 1 .5-.5h13a.5.5 0 0 1 0 1h-13A.5.5 0 0 1 1 14z"/>
                                    </svg>
                                </button>
                            <?php endif; ?>
                            </form>
                    </div>
                </div>
                <div class="wrapper">
                    <?php
                    if (ENVIRONMENT == 'development' && !empty($engine->getError())) echo '<div class="alert alert-danger mt-2 text-center">' . $engine->getError() . '</div>';
                    // catch empty list
                    if (trim(strip_tags($main_content)) === '') {
                        echo '<div class="ph-kosong ph-panel">
                                <img src="' . assets('images/topik/lainnya.svg') . '" width="64" height="64" alt="" />
                                <p>Bintang-bintang belum menemukan jawabannya. Coba kata kunci lain.</p>
                              </div>';
                    } else {
                        echo $main_content;
                    }
                    ?>
                </div>
            </div>
        </div>
    </main>
</div>
<?php if(($_SESSION['LIST_VIEW'] ?? 'list') === 'grid'): ?>
    <script>
        // This code modified from: https://www.seancdavis.com/posts/wait-until-all-images-loaded/
        $(document).ready(function () {
            // Images loaded is zero because we're going to process a new set of images.
            let imagesLoaded = 0;
            // Total images is still the total number of <img> elements on the page.
            let totalImages = $(".grid-item .img-thumbnail").length;

            // Step through each image in the DOM, clone it, attach an onload event
            // listener, then set its source to the source of the original image. When
            // that new image has loaded, fire the imageLoaded() callback.
            $(".grid-item .img-thumbnail").each(function (idx, img) {
                $("<img>").on("load", imageLoaded).attr("src", $(img).attr("src"));
            });

            // Do exactly as we had before -- increment the loaded count and if all are
            // loaded, call the allImagesLoaded() function.
            function imageLoaded() {
                imagesLoaded++;
                if (imagesLoaded == totalImages) {
                allImagesLoaded();
                }
            }

            function allImagesLoaded() {
                $('.biblioResult').addClass('row').masonry({ itemSelector: '.grid-item', columnWidth: '.grid-item' })
                $('.dropdown-toggle').dropdown()
            }
        });
    </script>
<?php endif; ?>