<?php
/**
 * Philia: modal semua topik (10 kelas utama DDC)
 */
$ph_ddc = [
  0 => 'Ilmu Komputer, Informasi &amp; Karya Umum',
  1 => 'Filsafat &amp; Psikologi',
  2 => 'Agama',
  3 => 'Ilmu Sosial',
  4 => 'Bahasa',
  5 => 'Sains',
  6 => 'Ilmu Terapan',
  7 => 'Seni &amp; Rekreasi',
  8 => 'Sastra',
  9 => 'Sejarah &amp; Geografi',
];
?>

<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title ph-modal-judul" id="exampleModalLabel">Semua rasi pengetahuan</h2>
                <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <ul class="ph-ddc">
                  <?php foreach ($ph_ddc as $num => $name) : ?>
                    <li>
                        <a href="index.php?callnumber=<?= $num ?>&search=search">
                            <span class="ph-ddc-nomor"><?= $num ?>00</span>
                            <span><?= $name ?></span>
                        </a>
                    </li>
                  <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
</div>
