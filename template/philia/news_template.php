<?php
/**
 * Philia: kartu berita. Signature news_list_tpl() sama dengan template default (dipanggil core).
 */

function news_list_tpl($title, $path, $date, $summary) {
  global $sysconf;
  if (isset($_COOKIE['select_lang'])) $sysconf['default_lang'] = trim(strip_tags($_COOKIE['select_lang']));
  ?>

  <article class="ph-panel ph-berita">
      <p class="ph-berita-tanggal"><i class="far fa-clock mr-2" aria-hidden="true"></i><?= \Carbon\Carbon::parse($date)->locale($sysconf['default_lang'])->isoFormat('dddd, LL') ?></p>
      <h2 class="ph-berita-judul"><?php echo $title ?></h2>
      <p class="ph-berita-ringkas"><?php echo $summary ?>…</p>
      <a class="btn btn-outline-primary btn-sm" href="<?php echo SWB.'index.php?p='.$path ?>">Baca selengkapnya</a>
  </article>

  <?php
}
