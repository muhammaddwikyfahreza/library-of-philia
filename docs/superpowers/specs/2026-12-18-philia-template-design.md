# Desain: Template OPAC "Philia" untuk Library of Philia

Tanggal: 2026-12-18
Situs: https://libraryofphilia.site.je (SLiMS 9 "Bulian", saat ini memakai template `default`)

## Maksud dan alasan

Pemilik ingin tampilan OPAC Library of Philia dirombak total. Pemilik tidak cocok dengan template bawaan SLiMS dan tidak mau memakainya. Tujuannya: pengunjung merasa **masuk ke dunia fiksi**, yaitu dunia yang terinspirasi Amphoreus dari Honkai: Star Rail. Nama-nama anggota yang sudah ada (Phainon Khaslana, Ir. Anaxagoras, Cyrene Elysiae) memang berasal dari dunia itu.

Arah visual yang dipilih pemilik lewat mockup: **"Langit Para Titan"**. Suasananya perpustakaan di bawah langit malam: misterius, epik, seperti membaca takdir di antara bintang.

## Tujuan

- Template SLiMS baru bernama `philia` yang mengubah tampilan **semua halaman OPAC** (sisi pengunjung).
- Tampilan sama sekali tidak terasa seperti template bawaan: susunan, warna, huruf, dan ornamen baru.
- Semua fungsi OPAC yang sekarang jalan tetap jalan.
- Bisa dipasang dan dicabut dari panel admin (System → Theme) tanpa menyentuh core SLiMS.

## Bukan tujuan

- Panel admin pustakawan (`/admin`). Tidak diubah. Keputusan pemilik.
- Mengisi konten perpustakaan (teks lorem ipsum di modul konten, data katalog, berita). Itu diisi lewat admin, bukan lewat template.
- Mengubah core SLiMS, database, atau menambah fitur baru.

## Anti-tujuan (gagal walau secara teknis jalan)

- Teks sulit dibaca karena latar gelap. Kontras harus memenuhi WCAG AA (≥ 4.5:1 untuk teks isi).
- Pengunjung tersesat: menu dan pencarian harus tetap jelas walau labelnya bernuansa fiksi.
- Fungsi rusak: pencarian, filter, detail buku, login anggota, daftar pinjaman, reservasi, atau unduhan lampiran.
- Memakai aset resmi HoYoverse (logo, gambar karakter, artwork, font khusus game, musik). Semua ornamen dibuat orisinal: nuansa Yunani kuno dan langit berbintang, bukan salinan.
- Halaman berat atau lambat karena ornamen dan animasi berlebihan.

## Batasan

- SLiMS 9 Bulian, PHP. Template berada di `template/philia/` dan mengikuti kontrak template SLiMS 9 (nama file, variabel, dan hook yang dibaca core).
- Skrip core yang dimuat dari `/js/` (gui.js, toastr, colorbox, ion.rangeSlider, dll.) harus tetap dimuat bila dipakai fungsi OPAC.
- Responsif: ponsel, tablet, desktop.
- Pemilik hanya bisa memasang template dengan mengunggah folder ke server lalu memilihnya di admin.

## Pendekatan yang dipertimbangkan

1. **Template baru `philia` di atas kerangka PHP template `default`** (DIPILIH oleh pemilik). Salin `template/default` → `template/philia`. File PHP penghubung (logika pencarian, detail, member area, partial yang memanggil fungsi core) dipertahankan. Semua markup tampilan, CSS, dan aset visual ditulis ulang. Alasan: hasil visual penuh, risiko rendah karena kabel ke core sudah terbukti, mudah kembali ke `default`.
2. **Template dari nol seluruhnya.** Kontrol penuh, tapi kerja paling banyak dan rawan ada bagian yang terlupa (error login, paginasi, hasil kosong). Hasil visualnya sama dengan pendekatan 1. Ditolak.
3. **Hanya menimpa CSS template bawaan.** Paling cepat, tapi struktur halaman tetap sama dengan bawaan, padahal justru itu yang tidak disukai pemilik. Ditolak.

## Keputusan pemilik

- Restyle total, tidak memakai template bawaan.
- Suasana dunia fiksi, terinspirasi Amphoreus.
- Arah visual "Langit Para Titan" (mockup B).
- Cakupan hanya OPAC, tanpa panel admin.
- Pendekatan 1.
- **Halaman yang HTML-nya dibuat core SLiMS** (area anggota, sebagian detail dan hasil pencarian, pesan error) cukup diganti **warna, huruf, dan ornamennya** lewat CSS. Tata letaknya boleh tetap seperti bawaan. Tata letak baru penuh hanya untuk bagian yang markupnya dikendalikan template.
- **Bahasa: Bahasa Indonesia saja.** Teks bernuansa fiksi ditulis langsung (hard-coded) dalam Bahasa Indonesia, tidak lewat `__()`.
- **Akses server:** pemilik tidak memakai FTP. Server dikelola lewat web File Manager hosting (`filemanager.ai`, folder `/htdocs`) yang terbuka di browser Brave pemilik.

## Bahasa visual (usulan Claude, sudah dipaparkan ke pemilik)

- **Warna:** dasar biru malam (`#0c1128` → `#1d2a52`, gradien radial dari atas). Aksen emas lembut `#e6c77a` untuk judul, garis, dan fokus. Teks isi krem pucat (sekitar `#e8e2cf`). Teks sekunder `#b9b3a0`. Semua pasangan warna diuji kontrasnya.
- **Huruf:** Cinzel untuk logo, judul, dan menu (kapital, letter-spacing lebar). Cormorant Garamond untuk teks isi. Keduanya berlisensi OFL. **Keputusan Claude:** di-host sendiri sebagai woff2 di `template/philia/assets/fonts/`, tidak memuat dari Google Fonts, supaya lebih cepat dan tidak bergantung pada layanan luar.
- **Ornamen:** titik-titik bintang di latar, garis emas tipis sebagai pemisah, dan sampul buku dengan bingkai emas yang sedikit bercahaya. Boleh ditambah garis rasi bintang dan motif meander atau laurel Yunani, asal hemat. Semua dibuat sebagai CSS atau SVG orisinal.
- **Gerak:** opsional dan halus (misalnya bintang berkelip pelan). Wajib dimatikan saat `prefers-reduced-motion`.
- **Nada label:** sebagian teks bernuansa fiksi, misalnya placeholder pencarian "Tanyakan pada bintang-bintang…" dan judul bagian seperti "Gulungan yang Paling Dicari". Nama menu utama tetap lugas (Beranda, Informasi, Berita, Bantuan, Pustakawan, Area Anggota) supaya navigasi jelas.
- Mockup acuan: `.superpowers/brainstorm/1122-1797600554/content/arah-visual.html`, kartu B.

## Halaman yang dicakup

Semua yang dirender template di sisi OPAC, minimal:

- Beranda: hero, pencarian, topik, koleksi populer, koleksi baru, pembaca teratas.
- Hasil pencarian: daftar, facet/filter, paginasi, keadaan kosong.
- Pencarian lanjutan.
- Detail bibliografi: sampul, metadata, eksemplar dan ketersediaan, lampiran, tombol reservasi/keranjang, ekspor/sitasi bila ada.
- Area anggota: login, dasbor, pinjaman aktif, riwayat, reservasi, keranjang, ubah kata sandi, dan pesan error.
- Halaman konten: Informasi, Berita, Bantuan, Pustakawan, Layanan.
- Header, navigasi (termasuk menu ponsel dan pemilih bahasa), dan footer.
- Halaman lain yang dirender template `default` (misalnya visitor counter dan halaman error) juga ikut digaya ulang.

## Sumber kode dan pemasangan (keputusan Claude)

Yang diketahui tentang server:
- `/htdocs` adalah clone git SLiMS. Ada `.git`, `Dockerfile`, dan `composer.json` dengan nama `slims/slims9_bulian`.
- Aset template dimuat dengan penanda versi `?v=8dcfa`.
- `/.git` tidak bisa diakses publik.

Kode sumber:
- Template dibangun di atas `template/default` dari repo resmi `slims/slims9_bulian`, tidak dari salinan server.
- Sebelum membangun, cocokkan file publik `template/default/assets/css/style.css` dan `assets/js/app.js` di situs langsung dengan file di repo. Tujuannya memastikan template server belum dimodifikasi.
- Kalau ada perbedaan, pakai commit repo yang cocok. Kalau tidak ada yang cocok, minta pemilik mengunduh `template/default` lewat File Manager.

Pemasangan:
- Hasil diserahkan sebagai `philia.zip` yang isinya folder `philia/`.
- Pemilik membuka `/htdocs/template` di File Manager, memakai "Upload and extract zip file", lalu memilih tema Philia di admin (System → Theme).
- Claude bisa melakukan langkah ini di Brave hanya dengan mode *headed* (menggerakkan mouse dan mengambil fokus), dan hanya kalau pemilik mengizinkan secara eksplisit.

## Keputusan Claude tentang isi template

- Peta Google Maps bawaan (Perpustakaan Kemendikbud) dan tautan media sosial bawaan SLiMS di beranda dan footer **dihapus** dari template baru, karena itu milik template default, bukan milik Library of Philia. Footer berisi nama perpustakaan, tautan menu, dan kredit "Powered by SLiMS".
- Pemilih bahasa **dihapus** dari navigasi, karena situs hanya berbahasa Indonesia. Pemilik perlu mengubah bahasa default di admin (System → Global Settings) ke Bahasa Indonesia supaya label bawaan core juga berbahasa Indonesia.
- Logo: wordmark teks "LIBRARY OF PHILIA" dalam Cinzel emas, tanpa gambar. `og:image` memakai gambar orisinal sederhana yang dibuat untuk template ini.

## Diserahkan ke pembangun

- Daftar pasti file dan variabel template SLiMS 9: baca dari repo resmi `slims/slims9_bulian` di GitHub.
- Periksa juga apakah plugin di `plugins/` menambah halaman atau hook OPAC yang perlu digaya. Plugin yang menambah halaman OPAC akan terlihat di situs langsung.
- Fitur OPAC yang aktif di situs (reservasi, keranjang, dll.): cek di situs langsung saat membangun.
- Lingkungan uji lokal (misalnya SLiMS 9 di Docker atau XAMPP dengan data demo) untuk menguji semua halaman di atas.
- Struktur CSS dan apakah Bootstrap/Tailwind/Vue bawaan tetap dimuat. Pertahankan hanya yang dibutuhkan fungsi.
- Detail ornamen dan copy fiksi, dalam batas bahasa visual di atas.
- Paket hasil: folder `template/philia/` siap unggah (plus zip) dan petunjuk singkat cara memasang dan kembali ke `default`.
