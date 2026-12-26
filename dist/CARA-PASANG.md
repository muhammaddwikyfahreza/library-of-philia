# Cara Memasang Tema Philia

Tema **Philia** ("Langit Para Titan") hanya mengubah tampilan untuk pengunjung (OPAC). Panel admin tidak berubah.

## Yang dibutuhkan

- Berkas `philia.zip` (ada di folder ini).
- Akses ke File Manager hosting, yaitu filemanager.ai.
- Akun admin SLiMS.

## Langkah pemasangan

1. Buka File Manager hosting, lalu masuk ke folder `/htdocs/template`.
   Di folder itu sudah ada folder `default`.
2. Pilih **Upload and extract zip file**, lalu unggah `philia.zip`.
   Setelah diekstrak, harus muncul folder `/htdocs/template/philia`. Jangan sampai `philia/philia`.
3. Masuk ke admin SLiMS: `https://libraryofphilia.site.je/admin`.
4. Buka **Sistem → Tema** (System → Theme). Pada bagian Public Template, pilih **Philia**, lalu simpan.
5. Buka **Sistem → Pengaturan Global** (System → Global Settings). Ubah **Default App. Language** ke **Indonesian**, lalu simpan.
   Langkah ini membuat teks bawaan SLiMS, seperti tab anggota dan label filter, tampil dalam bahasa Indonesia.
6. Buka situs di jendela penyamaran (incognito) untuk melihat hasilnya.
   Jika tampilan lama masih muncul, tekan Ctrl+F5.

## Jika hasil pencarian masih bergaya tema lama

Sebagian versi SLiMS 9 memilih tampilan daftar hasil pencarian dari berkas konfigurasi, bukan dari pilihan tema di admin. Buat berkas `/htdocs/config/template.php` berisi:

```php
<?php
return ['theme' => 'philia', 'dir' => 'template'];
```

Hapus berkas ini bila kelak kembali ke tema lain.

## Jika "Gulungan yang Paling Dicari" kosong atau masih lama

SLiMS menyimpan cache daftar koleksi. Cache akan diperbarui sendiri. Untuk memperbaruinya sekarang, hapus berkas `cache_biblio_*` di folder `/htdocs/files/cache`.

## Cara kembali ke tema lama

Di admin, buka **Sistem → Tema**, pilih **default**, lalu simpan. Folder `philia` boleh tetap ada atau dihapus.

## Catatan

- Fon Cinzel dan Cormorant Garamond memakai lisensi SIL Open Font License. Berkas lisensinya ada di `philia/assets/fonts/`.
- Tema ini tidak memakai aset resmi HoYoverse.
- Halaman buku tamu (`?p=visitor`) hanya terbuka dari alamat IP yang diizinkan di pengaturan SLiMS.
