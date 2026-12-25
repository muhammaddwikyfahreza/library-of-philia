<?php
/**
 * @Created by          : Waris Agung Widodo (ido.alit@gmail.com)
 * @Date                : 2020-01-02 20:33
 * @File name           : _modal_advanced.php
 */


?>

<div class="modal fade" id="adv-modal" tabindex="-1" role="dialog" aria-labelledby="advModalLabel"
     aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <form class="modal-content" action="index.php" method="get">
            <div class="modal-header">
                <h2 class="modal-title ph-modal-judul" id="advModalLabel">Pencarian Lanjutan</h2>
                <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col">
                        <div class="form-group">
                            <label for="adv-titles">Judul</label>
                            <input type="text" name="title" class="form-control" id="adv-titles"
                                   placeholder="Masukkan judul">
                        </div>
                    </div>
                    <div class="col">
                        <div class="form-group">
                            <label for="adv-author">Pengarang</label>
                            <input type="text" name="author" class="form-control" id="adv-author"
                                   placeholder="Masukkan nama pengarang">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col">
                        <div class="form-group">
                            <label for="adv-subject">Subjek</label>
                            <input type="text" name="subject" class="form-control" id="adv-subject"
                                   placeholder="Masukkan subjek">
                        </div>
                    </div>
                    <div class="col">
                        <div class="form-group">
                            <label for="adv-isbn">ISBN/ISSN</label>
                            <input type="text" name="isbn" class="form-control" id="adv-isbn"
                                   placeholder="Masukkan ISBN/ISSN">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col">
                        <div class="form-group">
                            <label for="adv-publishyear">Tahun Terbit</label>
                            <input type="text" name="publishyear" class="form-control" id="adv-publishyear"
                                   placeholder="Masukkan tahun terbit">
                        </div>
                    </div>
                    <div class="col">
                        <div class="form-group">
                            <label for="adv-location">Lokasi</label>
                            <select id="adv-location" name="location"
                                    class="form-control"> <?= commonList('location'); ?></select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col">
                        <div class="form-group">
                            <label for="adv-gmd">GMD</label>
                            <select id="adv-gmd" name="gmd" class="form-control"><?= commonList('gmd'); ?></select>
                        </div>
                    </div>
                    <div class="col">
                        <div class="form-group">
                            <label for="adv-coll-type">Tipe Koleksi</label>
                            <select name="colltype" class="form-control"
                                    id="adv-coll-type"><?= commonList('collection'); ?></select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" name="search" value="search" class="btn btn-primary">Cari Koleksi</button>
            </div>
        </form>
    </div>
</div>
