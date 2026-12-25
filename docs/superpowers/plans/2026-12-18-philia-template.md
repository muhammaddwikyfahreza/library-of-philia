# Template OPAC "Philia": Rencana Implementasi

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Membuat template SLiMS `philia` bergaya "Langit Para Titan" yang mengganti tampilan seluruh OPAC Library of Philia, lalu mengemasnya sebagai `philia.zip` siap unggah.

**Architecture:** Salin `template/default` (SLiMS 9 Bulian commit `1d89259`, identik dengan server: hash `style.css`, `app.js`, `app_jquery.js` cocok) ke `template/philia`. Kerangka PHP dan alur include dipertahankan (`index_template.inc.php` → `parts/header.php` → `_home|_result-search|_member|_other` → `parts/footer.php`). Markup tampilan, `style.css`, dan template Vue di `app.js` ditulis ulang. HTML yang dibuat core SLiMS (`$main_content` di area anggota, filter pencarian, pesan error) hanya digaya lewat CSS yang menimpa kelas Bootstrap/Tailwind.

**Tech Stack:** PHP ≥ 8.1, SLiMS 9 Bulian, Bootstrap 4 + Tailwind 0.x (dipertahankan, karena HTML core memakainya), Vue 2 + jQuery (dipertahankan), CSS custom properties, font woff2 lokal. Pengujian: Node (tanpa dependensi) dan Playwright MCP untuk cek visual.

**Spec:** `docs/superpowers/specs/2026-12-18-philia-template-design.md`

## Global Constraints

- Semua path di bawah relatif terhadap `C:\Users\Administrator\Documents\LoP\`. Kode template berada di `slims/template/philia/`. Commit dibuat di clone `slims/` pada branch `philia`.
- Jangan ubah file apa pun di luar `slims/template/philia/`, `tests/`, dan `dist/`. Core SLiMS, `template/default`, dan admin tidak disentuh.
- Warna (token CSS di `:root`):
  - `--malam-1: #0c1128`, `--malam-2: #1d2a52`
  - `--emas: #e6c77a`
  - `--teks: #e8e2cf`, `--teks-redup: #b9b3a0`
  - `--panel: rgba(12,17,40,.72)`, `--garis: rgba(230,199,122,.35)`
- Huruf: `Cinzel` (400, 700) untuk logo, judul, dan menu. `Cormorant Garamond` (400, 600, 400 italic) untuk isi. Font di-host sendiri di `assets/fonts/*.woff2`. Tidak ada request ke fonts.googleapis.com.
- Kontras: setiap pasangan teks/latar ≥ 4.5:1. Teks besar dan elemen UI ≥ 3:1.
- Semua teks tampilan buatan template ditulis langsung (hard-coded) dalam Bahasa Indonesia, tidak lewat `__()`. Teks dari core tetap apa adanya.
- Tidak ada aset resmi HoYoverse. Ikon dan ornamen dibuat sebagai SVG/CSS orisinal.
- Animasi hanya `opacity` atau `transform`, dan dimatikan di `@media (prefers-reduced-motion: reduce)`.
- Hapus dari template: pemilih bahasa, peta Google Maps, tautan media sosial bawaan, tombol "Keep SLiMS Alive" dan "Want to Contribute?", blok "About Us" bawaan. Footer berisi nama perpustakaan, tautan menu, dan "Didukung oleh SLiMS".
- Teks tetap (copy) yang dipakai template:

| Tempat | Teks |
|---|---|
| Placeholder pencarian | `Tanyakan pada bintang-bintang…` |
| Tagline hero beranda | `Di bawah langit para Titan, setiap kisah menunggu untuk dibaca.` |
| Judul topik | `Pilih rasi yang ingin kau telusuri` |
| Koleksi populer | `Gulungan yang Paling Dicari` / `Kisah yang paling sering dipinjam para penjelajah.` |
| Koleksi baru | `Baru Tiba dari Cakrawala` / `Koleksi yang baru saja dicatat ke dalam arsip.` |
| Pembaca teratas | `Para Pembaca Teladan Tahun Ini` / `Mereka yang paling setia menjelajahi arsip.` |
| Hasil kosong | `Bintang-bintang belum menemukan jawabannya. Coba kata kunci lain.` |
| Menu | `Beranda`, `Informasi`, `Berita`, `Bantuan`, `Pustakawan`, `Area Anggota` |
| Footer | `Didukung oleh SLiMS` |

## Review Focus

1. **Buku tanpa sampul dan judul sangat panjang** di kartu Vue (`slims-book`), daftar hasil, dan detail. Harapannya: gambar fallback tampil, judul dipotong rapi (`line-clamp` 3 baris) dan tidak merusak grid. Tes ada di Task 4 dan Task 5.
2. **Kata kunci dengan karakter khusus** (`<script>`, tanda kutip, 200 karakter). Harapannya: tidak ada XSS, tidak ada PHP warning, dan keadaan kosong tampil. Tes ada di Task 5.
3. **Layar 360px.** Harapannya: menu bisa dibuka lewat tombol toggler, tanpa scroll horizontal di halaman mana pun. Tes ada di Task 3 dan Task 8.
4. **Halaman anggota yang HTML-nya dari core** (pinjaman, riwayat, ubah sandi, login gagal). Harapannya: tidak ada latar putih dengan teks krem, tabel terbaca, pesan error terlihat. Tes ada di Task 7.
5. **Admin System → Theme → kustomisasi tema philia.** Harapannya: halaman opsi terbuka tanpa error setelah opsi peta dan sosial dihapus dari `tinfo.inc.php`. Tes ada di Task 2.

---

### Task 0: Lingkungan uji lokal

**Files:**
- Create: `slims/config/database.php` (dibuat installer, jangan di-commit)

**Interfaces:**
- Produces: SLiMS lokal di `http://localhost:8080/` dengan data contoh. Satu akun admin dan satu anggota uji (kredensial hanya di lokal, tidak dicatat di repo). Branch git `philia` di `slims/`.

- [ ] **Step 1: Pasang PHP dan MariaDB.** Minta izin pengguna dulu, karena ini memasang software. Jalankan `winget install PHP.PHP.8.3` dan `winget install MariaDB.Server`. Aktifkan ekstensi di `php.ini`: `mysqli`, `pdo_mysql`, `gd`, `gettext`, `mbstring`, `intl`, `zip`, `fileinfo`.
- [ ] **Step 2: Verifikasi.** Jalankan `php -v` (≥ 8.1) dan `php -m`. Ekspektasi: semua ekstensi di atas tercantum.
- [ ] **Step 3: Buat database.** Jalankan `mysql -u root -e "CREATE DATABASE slims_philia CHARACTER SET utf8mb4"`.
- [ ] **Step 4: Jalankan server dan installer.** Jalankan `php -S localhost:8080 -t slims` di latar belakang. Buka `http://localhost:8080/install/` lewat Playwright MCP. Pilih instalasi baru dengan data contoh (sample data), DB `slims_philia`.
- [ ] **Step 5: Buat anggota uji.** Lewat admin (Membership → Add New Member), buat satu anggota uji dan satu pinjaman aktif (Circulation).
- [ ] **Step 6: Buat branch.** Jalankan `git -C slims checkout -b philia`. Pastikan `slims/config/database.php` masuk `.git/info/exclude`.
- [ ] **Step 7: Verifikasi.** `curl -s -o /dev/null -w "%{http_code}" http://localhost:8080/index.php` menghasilkan `200`, dan halaman memuat `template/default/assets/css/style.css`.

### Task 1: Harness uji

**Files:**
- Create: `tests/smoke.mjs`, `tests/contrast.mjs`

**Interfaces:**
- Produces:
  - `node tests/smoke.mjs [baseUrl=http://localhost:8080]`: exit 0 bila lulus. Mencetak `PASS <url>` atau `FAIL <url>: <alasan>`.
  - `node tests/contrast.mjs`: exit 0 bila semua pasangan lulus.
  - Task selanjutnya menambah entri ke array `PAGES` di `smoke.mjs`, dengan bentuk `{ url, mustContain: string[], mustNotContain?: string[] }`.

- [ ] **Step 1: Tulis `smoke.mjs`.** Untuk setiap entri `PAGES`, harus berlaku semua ini:
  - status 200
  - body tidak mengandung `Fatal error`, `Warning:`, `Notice:`, `Deprecated:`, `Uncaught`
  - body mengandung `template/philia/assets/css/philia.css`
  - semua `mustContain` ada dan tidak ada `mustNotContain`

  Isi awal `PAGES`:
  - `/index.php`
  - `/index.php?search=search&keywords=linux`
  - `/index.php?p=show_detail&id=2`
  - `/index.php?p=member`
  - `/index.php?p=libinfo`
  - `/index.php?p=news`
  - `/index.php?p=help`
  - `/index.php?p=librarian`
  - `/index.php?p=services`
  - `/index.php?p=visitor`
  - `/index.php?callnumber=8&search=search`

  Semuanya dengan `mustContain: ['LIBRARY OF PHILIA']`. Tambahkan juga `mustNotContain: ['flag-icon', 'google.com/maps']` untuk `/index.php`.
- [ ] **Step 2: Tulis `contrast.mjs`.** Hitung rasio kontras WCAG (luminansi relatif sRGB) untuk pasangan berikut. Latar `--panel` dikomposit di atas `--malam-1`. Tes gagal bila ada pasangan di bawah ambang.

  | Teks | Latar | Ambang |
  |---|---|---|
  | `--teks` | `--malam-1` | 4.5 |
  | `--teks` | `--malam-2` | 4.5 |
  | `--teks-redup` | `--malam-1` | 4.5 |
  | `--teks-redup` | `--malam-2` | 4.5 |
  | `--emas` | `--malam-1` | 4.5 |
  | `--emas` | `--malam-2` | 4.5 |
  | `--teks` | `--panel` | 4.5 |
  | `--malam-1` (teks tombol) | `--emas` (latar tombol) | 4.5 |
- [ ] **Step 3: Jalankan.** `node tests/contrast.mjs` harus PASS. `node tests/smoke.mjs` harus FAIL di semua URL, karena `philia.css` belum ada.
- [ ] **Step 4: Commit.** Commit `tests/` di repo `LoP` (jalankan `git init` di `LoP` bila belum ada; `.gitignore` berisi `slims/` dan `.superpowers/`).

### Task 2: Kerangka template, font, dan aktivasi

**Files:**
- Create: `slims/template/philia/` (salinan `template/default`), `assets/fonts/` (6 file woff2), `assets/css/philia.css`, `assets/images/og-philia.png` (1200×630)
- Delete: `slims/template/philia/assets/css/style.css`, `assets/flags/`, `assets/css/flag-icon.min.css`, file `.map`, dan `bootstrap.css`/`bootstrap.js` yang tidak minified
- Modify: `parts/header.php`, `tinfo.inc.php`, `preview.png`

**Interfaces:**
- Produces:
  - `philia.css` memuat `@font-face` dan token `:root` dari Global Constraints.
  - `header.php` memuat `philia.css` sebagai stylesheet terakhir.
  - `<body class="philia">` dipakai semua task untuk scoping.

- [ ] **Step 1: Salin dan pangkas.** Salin `template/default` ke `template/philia`, lalu hapus file di daftar Delete.
- [ ] **Step 2: Ambil font.** Ambil woff2 subset latin dari paket npm `@fontsource/cinzel` dan `@fontsource/cormorant-garamond` (`npm pack`, ekstrak ke scratchpad, salin file `files/*-latin-*.woff2` yang dibutuhkan). Lisensinya OFL. Sertakan `assets/fonts/OFL.txt`.
- [ ] **Step 3: Ubah `header.php`.**
  - Hapus link `flag-icon.min.css` dan `style.css`. Tambahkan `philia.css?v=<?= date('Ymd') ?>` sebagai stylesheet terakhir.
  - `og:image` dan `twitter:image` non-detail menjadi `assets('images/og-philia.png')`.
  - `<meta name="theme-color" content="#0c1128">`, `<html lang="id">`, `<body class="philia">`.
- [ ] **Step 4: Ubah `tinfo.inc.php`.**
  - Hapus key `classic_map*`, `classic_*_link`, dan `classic_footer_about_us`, beserta entri opsi admin yang memakainya.
  - Pertahankan `responsive`, `subtitle`, `disableslide`, `classic_popular_collection*`, `classic_new_collection*`, `classic_top_reader`, `visitor_log_voice`.
- [ ] **Step 5: Aktifkan tema lokal.** Pilih Philia di admin (System → Theme).
- [ ] **Step 6: Verifikasi.**
  - `node tests/smoke.mjs` lulus untuk aturan `philia.css` dan tanpa PHP warning. `mustContain` boleh masih gagal.
  - Buka admin System → Theme → kustomisasi Philia (Review Focus 5). Ekspektasi: halaman opsi tampil tanpa error.
- [ ] **Step 7: Commit.** `feat(philia): kerangka template, font lokal, token warna`

### Task 3: Gaya dasar, navbar, dan footer

**Files:**
- Modify: `assets/css/philia.css`, `parts/_navbar.php`, `parts/footer.php`

**Interfaces:**
- Consumes: token dan `body.philia` dari Task 2.
- Produces:
  - Kelas utilitas yang dipakai task berikutnya: `.ph-panel` (panel kaca gelap dengan garis emas), `.ph-judul` (judul Cinzel emas), `.ph-sub` (subjudul italic redup), `.ph-garis` (pemisah emas dengan bintang di tengah).
  - Timpaan Bootstrap untuk `.card`, `.btn-primary`, `.btn-outline-*`, `.form-control`, `.table`, `.modal-content`, `.dropdown-menu`, `.pagination`, `.alert`, `.badge`, `.nav-tabs`, serta kelas Tailwind `bg-white`, `bg-grey-*`, `text-grey-darkest` di dalam `body.philia`.

- [ ] **Step 1: Tambah tes.** Tambahkan ke `PAGES` untuk `/index.php`: `mustContain: ['Beranda','Informasi','Berita','Bantuan','Pustakawan','Area Anggota','Didukung oleh SLiMS']` dan `mustNotContain: ['select_lang=','Keep SLiMS Alive','Senayan Developer Community']`. Jalankan `node tests/smoke.mjs`. Ekspektasi: FAIL.
- [ ] **Step 2: Tulis gaya dasar di `philia.css`.**
  - Latar body: gradien radial `--malam-2` ke `--malam-1`, plus lapisan bintang (`radial-gradient` titik, ukuran 22px dan 37px) di pseudo-element `body.philia::before`, `position: fixed`, `pointer-events: none`.
  - Teks: `--teks`, Cormorant 18px, `line-height` 1.6.
  - Fokus: `outline` 2px `--emas`.
  - Timpaan Bootstrap/Tailwind dari daftar Interfaces.
- [ ] **Step 3: Tulis ulang `_navbar.php`.**
  - Wordmark `LIBRARY OF PHILIA` dalam `.ph-judul`. Logo gambar dari `$sysconf['logo_image']` tetap didukung.
  - Menu hard-coded dari tabel copy. Logika `active`, keranjang, dan dropdown anggota dipertahankan; teks dropdown: `Profil`, `Penanda`, `Keluar`.
  - Hapus seluruh blok pemilih bahasa.
  - Toggler Bootstrap tetap, dengan `aria-label="Buka menu"`.
- [ ] **Step 4: Tulis ulang `footer.php`.**
  - Tampilan: wordmark, tautan menu (Informasi, Layanan, Pustakawan, Area Anggota), garis `.ph-garis`, `© <?= date('Y') ?> Library of Philia`, `Didukung oleh SLiMS`.
  - Pertahankan apa adanya: blok chat, include tiga modal, `highlight.js` beserta skripnya, `app.js`, `app_jquery.js`, dan `vegas.js.php`.
- [ ] **Step 5: Verifikasi.**
  - `node tests/smoke.mjs` PASS untuk `/index.php`. `node tests/contrast.mjs` PASS.
  - Di Playwright MCP dengan viewport 360×740 (Review Focus 3): `document.documentElement.scrollWidth <= 360`, dan klik toggler menampilkan menu.
  - Ambil screenshot desktop 1366×768.
- [ ] **Step 6: Commit.** `feat(philia): gaya dasar, navbar, footer`

### Task 4: Beranda

**Files:**
- Modify: `parts/_home.php`, `parts/_search-form.php`, `parts/_modal_topic.php`, `assets/js/app.js` (hanya string `template:` komponen Vue `slims-subject`, `slims-book`, `slims-member`, `slims-collection`, `slims-group-subject`, `slims-group-member`), `assets/css/philia.css`
- Create: `assets/images/topik/{sastra,sosial,terapan,seni,lainnya}.svg`

**Interfaces:**
- Consumes: `.ph-panel`, `.ph-judul`, `.ph-sub`, `.ph-garis` dari Task 3.
- Produces: kelas kartu buku `.ph-buku` (sampul berbingkai emas, glow `box-shadow`, judul `-webkit-line-clamp: 3`). Kelas ini dipakai ulang di Task 5.

- [ ] **Step 1: Tambah tes.** Tambahkan ke `PAGES` untuk `/index.php`: `mustContain` berisi tagline hero, `Pilih rasi yang ingin kau telusuri`, `Gulungan yang Paling Dicari`, `Baru Tiba dari Cakrawala`, `Para Pembaca Teladan Tahun Ini`, `Tanyakan pada bintang-bintang…`. Tambahkan `mustNotContain: ['8-books.png','embed-responsive']`. Jalankan. Ekspektasi: FAIL.
- [ ] **Step 2: Tulis ulang `_home.php`.**
  - Hero: navbar, wordmark besar, tagline, form pencarian.
  - Lima topik dengan SVG orisinal (gaya garis emas: gulungan, pilar, astrolab, lira, rasi bintang). `callnumber` dan modal "lainnya" tetap sama.
  - Tiga seksi koleksi dengan copy dari tabel dan kondisi `$sysconf['template'][...]` yang sama.
  - Seksi peta dihapus.
- [ ] **Step 3: Ubah `_search-form.php`.** Ganti markup dan kelas. Semua atribut Vue (`v-model`, `@submit.prevent`, `@focus`, `@blur`, `v-click-outside`, `searchOnClick`, `ref`) dan `name`/`value` form tetap sama persis. Placeholder dari tabel copy.
- [ ] **Step 4: Ubah template Vue di `app.js`.** Ganti hanya string `template:`. Props, data, method, dan URL API tidak diubah. Kartu buku memakai `.ph-buku`. Bila `image` kosong, pakai fallback yang sama seperti kode aslinya.
- [ ] **Step 5: Siapkan data tepi (Review Focus 1).** Lewat admin, buat satu bibliografi tanpa sampul dengan judul 200 karakter dan pinjamkan sekali, supaya masuk "populer".
- [ ] **Step 6: Verifikasi.**
  - `node tests/smoke.mjs` PASS.
  - Di Playwright MCP: tidak ada error console Vue; kartu buku tanpa sampul menampilkan fallback dan judulnya terpotong 3 baris; grid tidak pecah di 360px dan 1366px.
  - Ambil screenshot beranda.
- [ ] **Step 7: Commit.** `feat(philia): beranda Langit Para Titan`

### Task 5: Hasil pencarian, daftar, dan pencarian lanjutan

**Files:**
- Modify: `parts/_result-search.php`, `biblio_list_template.php`, `parts/_modal_advanced.php`, `assets/css/philia.css`

**Interfaces:**
- Consumes: `.ph-buku`, `.ph-panel` (Task 3, Task 4). `$engine->getFilter()`, `$biblio_list` (core, tidak diubah).

- [ ] **Step 1: Tambah tes.**
  - `/index.php?search=search&keywords=zzzqqqxx` dengan `mustContain: ['Bintang-bintang belum menemukan jawabannya']`.
  - `/index.php?search=search&keywords=%3Cscript%3Ealert(1)%3C%2Fscript%3E` dengan `mustNotContain: ['<script>alert(1)</script>']`.
  - Kata kunci `"` + `a`×200.

  Jalankan. Ekspektasi: FAIL.
- [ ] **Step 2: Tulis ulang markup.** Ubah `_result-search.php` dan `biblio_list_template.php`. Alur `if`, variabel, form ganti tampilan (`view` list/grid), dan paginasi tetap. Tambahkan keadaan kosong dengan copy dari tabel, ditampilkan bila `num_rows == 0`. Teks kata kunci tetap lewat `htmlentities`.
- [ ] **Step 3: Gayakan filter dan modal.** Filter dari core digaya lewat CSS saja, di bawah `.result-search .col-md-3`. Modal pencarian lanjutan digaya ulang dengan semua `name` input tetap.
- [ ] **Step 4: Verifikasi.**
  - `node tests/smoke.mjs` PASS.
  - Di Playwright: mode list dan grid, satu filter, halaman 2 paginasi, dan pencarian lanjutan berdasarkan pengarang menghasilkan hasil.
  - Ambil screenshot.
- [ ] **Step 5: Commit.** `feat(philia): hasil pencarian dan pencarian lanjutan`

### Task 6: Detail bibliografi

**Files:**
- Modify: `detail_template.php`, `parts/_modal_social_media.php`, `citation/*.php` (hanya kelas), `assets/css/philia.css`

**Interfaces:**
- Consumes: variabel detail dari core (`$image`, `$title`, `$biblio_id`, `$availability`, `$attachment`, dll.). Semuanya tetap dipakai, tidak ada yang dihapus.

- [ ] **Step 1: Tambah tes.** Tambahkan ke `PAGES` untuk `/index.php?p=show_detail&id=2`: `mustContain: ['Linux In a Nutshell','bookMarkBook']`. Untuk ID yang tidak ada, `/index.php?p=show_detail&id=99999`: tanpa PHP warning. Jalankan.
- [ ] **Step 2: Tulis ulang tata letak.** Sampul berbingkai emas di kiri, metadata dalam `.ph-panel` di kanan, dan tabel eksemplar serta ketersediaan di bawah. Kelas `bookMarkBook`, `data-*`, dan target modal tetap.
- [ ] **Step 3: Verifikasi.** `node tests/smoke.mjs` PASS. Di Playwright: tombol penanda, bagikan, dan sitasi (APA) membuka modal yang terbaca di 360px dan 1366px.
- [ ] **Step 4: Commit.** `feat(philia): halaman detail`

### Task 7: Area anggota, buku tamu, dan halaman konten

**Files:**
- Modify: `parts/_member.php`, `parts/_other.php`, `news_template.php`, `visitor_template.php`, `assets/css/philia.css`

**Interfaces:**
- Consumes: `$main_content` (HTML core), `news_list_tpl()` dengan signature yang tetap sama.

- [ ] **Step 1: Ubah wrapper anggota dan konten.** Pada `_member.php` dan `_other.php`, ganti pembungkus dan kelas. Tambahkan judul halaman `.ph-judul`. `$main_content` tetap di-echo tanpa diubah. Pada `news_template.php`, ganti markup kartu.
- [ ] **Step 2: Gayakan `visitor_template.php`.** Panel tengah di atas langit berbintang. Form, `name` input, dan logika suara (`visitor_log_voice`) tetap.
- [ ] **Step 3: Gayakan HTML core anggota lewat CSS (Review Focus 4).** Target: `.member-area` beserta tabel, tab, form ubah sandi, `.alert`, dan login (`.login_input`, tombol `logMeIn`).
- [ ] **Step 4: Verifikasi.**
  - `node tests/smoke.mjs` PASS untuk semua halaman konten dan `?p=visitor`.
  - Di Playwright:
    - login anggota uji dengan sandi salah, lalu pastikan pesan error terlihat dan kontras.
    - login dengan sandi benar.
    - buka setiap tab anggota (pinjaman aktif, riwayat, reservasi, keranjang `sec=title_basket`, penanda `sec=bookmark`, ubah sandi).
    - pastikan tidak ada elemen berlatar putih dengan teks `--teks`: evaluasi `getComputedStyle` pada `td`, `.card`, `.tab-pane`, di mana luminansi latar harus < 0.2.
    - logout.
  - Ambil screenshot.
- [ ] **Step 5: Commit.** `feat(philia): area anggota, buku tamu, halaman konten`

### Task 8: Gerak, responsif, aksesibilitas

**Files:**
- Modify: `assets/css/philia.css`, `assets/js/vegas.js.php` (bila slide latar bawaan bertabrakan dengan langit bintang)

- [ ] **Step 1: Tambah animasi.** Bintang berkelip lewat `@keyframes kelip` (hanya opacity, durasi 6s, dua lapisan dengan jeda berbeda). Hover kartu buku dengan `translateY(-4px)`. Semuanya dimatikan di `prefers-reduced-motion: reduce`.
- [ ] **Step 2: Atur vegas.** Bila `classic_library_disableslide` = 0, slide gambar bawaan menutupi langit. Matikan slide di `vegas.js.php` untuk tema ini dan biarkan latar CSS yang tampil.
- [ ] **Step 3: Verifikasi.** Di Playwright, untuk setiap halaman di `PAGES` dan halaman anggota:
  - di 360, 768, dan 1366: `scrollWidth <= innerWidth`
  - dengan `emulateMedia({reducedMotion:'reduce'})`: `getAnimations().length === 0`
  - setiap link dan tombol bisa dicapai dengan Tab dan menampilkan outline emas

  Jalankan juga `node tests/contrast.mjs` dan `node tests/smoke.mjs`, keduanya PASS.
- [ ] **Step 4: Commit.** `feat(philia): animasi halus, responsif, a11y`

### Task 9: Paket dan petunjuk pasang

**Files:**
- Create: `dist/philia.zip` (root zip: folder `philia/`), `dist/CARA-PASANG.md`

- [ ] **Step 1: Buat zip.** Zip `slims/template/philia` dengan `Compress-Archive` sehingga isi zip diawali `philia/`.
- [ ] **Step 2: Periksa isi zip.** Cek daftar isi. Ekspektasi:
  - ada `philia/index_template.inc.php`, `philia/tinfo.inc.php`, `philia/assets/css/philia.css`, dan `philia/assets/fonts/*.woff2`
  - tidak ada `.map`, `flags/`, atau `style.css`
- [ ] **Step 3: Uji pasang ulang di lokal.** Hapus `template/philia`, ekstrak zip ke `template/`, lalu jalankan `node tests/smoke.mjs`. Ekspektasi: PASS.
- [ ] **Step 4: Tulis `CARA-PASANG.md`.** Isinya dalam Bahasa Indonesia, berupa langkah bernomor:
  1. Buka File Manager hosting, lalu masuk ke `/htdocs/template`.
  2. Pilih "Upload and extract zip file" dan unggah `philia.zip`.
  3. Di admin, buka System → Theme dan pilih Philia.
  4. Di admin, buka System → Global Settings dan atur bahasa default ke Bahasa Indonesia.
  5. Untuk kembali ke tampilan lama: pilih `default` di System → Theme.
- [ ] **Step 5: Commit.** `chore(philia): paket rilis dan petunjuk pasang`

Pengunggahan ke server dilakukan pengguna sendiri. Claude hanya mengunggah dengan mode headed bila pengguna mengizinkan secara eksplisit. Setelah dipasang, buka setiap URL di `PAGES` pada `https://libraryofphilia.site.je` lewat Playwright MCP. Fetch dari Node diblok 403 oleh hosting, jadi `smoke.mjs` tidak bisa dipakai di sini. Terapkan aturan yang sama dengan `smoke.mjs`, dan catat halaman tambahan dari plugin server yang belum tergaya.
