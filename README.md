# Philia: tema OPAC SLiMS "Langit Para Titan"

Tema tampilan pengunjung (OPAC) untuk [SLiMS 9 Bulian](https://github.com/slims/slims9_bulian), dibuat untuk perpustakaan **Library of Philia** (https://libraryofphilia.site.je). Suasananya langit malam bertabur bintang dengan nuansa Yunani kuno, terinspirasi dari Amphoreus di Honkai: Star Rail. Seluruh desainnya orisinal dan tidak memakai aset resmi HoYoverse.

![Beranda Philia](template/philia/preview.png)

- Hanya mengubah tampilan pengunjung. Panel admin dan core SLiMS tidak disentuh.
- Teks tema berbahasa Indonesia.
- Dibangun di atas kerangka PHP template `default` milik SLiMS, dengan CSS sendiri (`assets/css/philia.css`).

## Isi repo

| Folder | Isi |
|---|---|
| `template/philia/` | Tema siap pasang ke `template/` di instalasi SLiMS |
| `dist/` | Panduan pasang (`CARA-PASANG.md`) dan teks halaman Layanan |
| `tests/` | Uji asap halaman (`smoke.mjs`) dan uji kontras warna (`contrast.mjs`) |
| `deploy.mjs` | Unggah perubahan tema ke hosting lewat FTPS |
| `docs/` | Rancangan dan rencana pengerjaan |

## Memasang

Salin folder `template/philia` ke folder `template/` di SLiMS, lalu pilih **Philia** di admin (System → Theme). Langkah lengkapnya ada di [dist/CARA-PASANG.md](dist/CARA-PASANG.md).

## Pengembangan

Tes dijalankan terhadap SLiMS lokal yang memuat tema ini (bawaan `http://127.0.0.1:8081`):

```
node tests/smoke.mjs
node tests/contrast.mjs
```

`node deploy.mjs` membandingkan tema dengan hosting, dan `node deploy.mjs --kirim` mengunggah berkas yang berubah. Kredensial FTP dibaca dari `.netrc-philia`, yang tidak ikut di repo.

## Lisensi

Tema ini turunan dari template SLiMS, jadi dirilis dengan lisensi [GPL-3.0](LICENSE), sama seperti SLiMS. Huruf Cinzel dan Cormorant Garamond memakai SIL Open Font License (lihat `template/philia/assets/fonts/`). Honkai: Star Rail dan Amphoreus adalah milik HoYoverse. Proyek ini tidak berafiliasi dengan HoYoverse.
