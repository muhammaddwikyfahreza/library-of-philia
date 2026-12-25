<?php
/**
 * Philia: form pencarian
 * Atribut Vue (v-model, @submit.prevent, @focus, @blur, v-click-outside, searchOnClick, ref)
 * dan name/value form sama persis dengan template default, karena dipakai assets/js/app.js.
 */

if ($opac->invalid_token) {
    //die($opac->error('invalid CSRF token'));
}
?>

<div class="search ph-cari" id="search-wraper" xmlns:v-bind="http://www.w3.org/1999/xhtml">
    <div class="container">
        <div class="ph-cari-kotak">
            <form action="index.php" method="get" @submit.prevent="searchSubmit" role="search">
                <input type="hidden" name="search" value="search">
                <label for="search-input" class="sr-only">Cari koleksi</label>
                <i class="fas fa-star ph-cari-ikon" aria-hidden="true"></i>
                <input ref="keywords" value="<?= htmlentities(getQuery('keywords')) ?>" v-model.trim="keywords"
                       @focus="searchOnFocus" @blur="searchOnBlur" type="text" id="search-input"
                       name="keywords" class="ph-cari-input" autocomplete="off"
                       placeholder="Tanyakan pada bintang-bintang…"/>
                <button type="submit" class="ph-cari-tombol">Cari</button>
            </form>
        </div>
        <transition name="slide-fade">
            <div v-if="show" class="ph-cari-lanjut ph-panel" id="advanced-wraper" v-click-outside="hideSearch">
                <p class="ph-label">
                    Cari berdasarkan
                    <button type="button" @click="hideSearch" class="ph-tutup" aria-label="Tutup"><i class="far fa-times-circle" aria-hidden="true"></i></button>
                </p>
                <div class="ph-cari-pilihan">
                    <a v-bind:class="{'ph-aktif': searchBy === 'keywords'}" @click="searchOnClick('keywords')" class="ph-chip">Semua</a>
                    <a v-bind:class="{'ph-aktif': searchBy === 'author'}" @click="searchOnClick('author')" class="ph-chip">Pengarang</a>
                    <a v-bind:class="{'ph-aktif': searchBy === 'subject'}" @click="searchOnClick('subject')" class="ph-chip">Subjek</a>
                    <a v-bind:class="{'ph-aktif': searchBy === 'isbn'}" @click="searchOnClick('isbn')" class="ph-chip">ISBN/ISSN</a>
                    <span class="ph-sub ph-cari-atau">atau</span>
                    <a class="ph-chip" data-toggle="modal" data-target="#adv-modal" href="javascript:void(0)">Pencarian Lanjutan</a>
                </div>
                <p v-if="lastKeywords.length > 0" class="ph-label mt-3">Pencarian terakhir</p>
                <a :href="`index.php?${tmpObj[k].searchBy}=${encodeURIComponent(tmpObj[k].text)}&search=search`"
                   class="ph-cari-riwayat" v-for="k in lastKeywords" :key="k"><span><i
                                class="far fa-clock mr-2" aria-hidden="true"></i><em>{{tmpObj[k].text}}</em></span><i
                            class="fas fa-angle-right" aria-hidden="true"></i></a>
            </div>
        </transition>
    </div>
</div>
