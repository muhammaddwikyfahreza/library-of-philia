// Smoke test OPAC Philia: node tests/smoke.mjs [baseUrl]
import { statSync } from 'node:fs';
const BASE = (process.argv[2] || 'http://127.0.0.1:8081').replace(/\/$/, '');
const PHP_ERRORS = ['Fatal error', 'Warning:', 'Notice:', 'Deprecated:', 'Uncaught', 'Oops Error'];
const PHILIA_CSS = 'template/philia/assets/css/philia.css';
const BRAND = 'LIBRARY OF PHILIA';

export const PAGES = [
  { url: '/index.php', mustContain: [BRAND], mustNotContain: ['flag-icon', 'google.com/maps'] },
  // Task 3: navbar + footer
  { url: '/index.php',
    mustContain: ['Beranda', 'Informasi', 'Berita', 'Bantuan', 'Pustakawan', 'Area Anggota', 'Didukung oleh SLiMS'],
    mustNotContain: ['select_lang=', 'Keep SLiMS Alive', 'Senayan Developer Community'] },
  // Task 4: beranda
  { url: '/index.php',
    mustContain: ['Di bawah langit para Titan, setiap kisah menunggu untuk dibaca.', 'Pilih rasi yang ingin kau telusuri',
      'Gulungan yang Paling Dicari', 'Baru Tiba dari Cakrawala', 'Para Pembaca Teladan Tahun Ini', 'Tanyakan pada bintang-bintang…'],
    mustNotContain: ['8-books.png', 'embed-responsive'] },
  // Task 5: hasil pencarian (keadaan kosong, XSS, kata kunci panjang)
  { url: '/index.php?search=search&keywords=zzzqqqxx', mustContain: ['Bintang-bintang belum menemukan jawabannya'] },
  { url: '/index.php?search=search&keywords=%3Cscript%3Ealert(1)%3C%2Fscript%3E',
    mustContain: ['Bintang-bintang belum menemukan jawabannya'], mustNotContain: ['<script>alert(1)</script>'] },
  { url: '/index.php?search=search&keywords=%22' + 'a'.repeat(200), mustContain: ['Bintang-bintang belum menemukan jawabannya'] },
  { url: '/index.php?search=search&keywords=linux', mustContain: ['ph-hasil', 'Linux In a Nutshell', '${encodeURIComponent(tmpObj[k].text)}'] },
  // Task 6: detail
  { url: '/index.php?p=show_detail&id=2', mustContain: ['Linux In a Nutshell', 'bookMarkBook', 'ph-detail'] },
  { url: '/index.php?p=show_detail&id=99999', status: 404, mustContain: [BRAND] },
  // Task 7: anggota, buku tamu, konten
  { url: '/index.php?p=member', mustContain: ['Masuk ke Arsip', 'name="memberID"', 'name="memberPassWord"', 'logMeIn'] },
  { url: '/index.php?p=visitor', mustContain: ['Catat Kunjungan', 'visitor-counter', 'philia.css'] },
  { url: '/index.php?p=libinfo', mustContain: ['ph-konten-judul'] },
  { url: '/index.php?p=librarian', mustContain: ['ph-pustakawan'] },
  { url: '/index.php?search=search&keywords=linux', mustContain: [BRAND] },
  { url: '/index.php?p=show_detail&id=2', mustContain: [BRAND] },
  { url: '/index.php?p=member', mustContain: [BRAND] },
  { url: '/index.php?p=libinfo', mustContain: [BRAND] },
  { url: '/index.php?p=news', mustContain: [BRAND] },
  { url: '/index.php?p=help', mustContain: [BRAND] },
  { url: '/index.php?p=librarian', mustContain: [BRAND] },
  { url: '/index.php?p=services', status: 404, mustContain: [BRAND] },
  // ?p=visitor: SLiMS hanya mengizinkan IP di allowed_counter_ip (127.0.0.1); jalankan smoke dengan http://127.0.0.1:PORT
  { url: '/index.php?callnumber=8&search=search', mustContain: [BRAND] },
];

// Versi aset harus ikut berubah saat berkas berubah, supaya pengunjung lama tidak memakai cache basi.
const version = (f) => `${f}?v=${Math.floor(statSync(new URL('../slims/template/philia/assets/' + f, import.meta.url)).mtimeMs / 1000)}`;
PAGES.push({ url: '/index.php?p=show_detail&id=6', mustContain: ['css/philia.css', 'js/app.js', 'js/app_jquery.js'].map(version) });

export function check(page, status, body) {
  const fails = [];
  if (status !== (page.status || 200)) fails.push(`status ${status}`);
  for (const e of PHP_ERRORS) if (body.includes(e)) fails.push(`PHP error "${e}"`);
  if (!body.includes(PHILIA_CSS)) fails.push('philia.css not loaded');
  for (const s of page.mustContain || []) if (!body.includes(s)) fails.push(`missing "${s}"`);
  for (const s of page.mustNotContain || []) if (body.includes(s)) fails.push(`unexpected "${s}"`);
  return fails;
}

async function main() {
  let failed = 0;
  for (const page of PAGES) {
    let fails;
    try {
      const res = await fetch(BASE + page.url, { redirect: 'follow' });
      fails = check(page, res.status, await res.text());
    } catch (e) {
      fails = [`fetch error: ${e.message}`];
    }
    if (fails.length) { failed++; console.log(`FAIL ${page.url}: ${fails.join('; ')}`); }
    else console.log(`PASS ${page.url}`);
  }
  console.log(`${PAGES.length - failed}/${PAGES.length} passed`);
  process.exit(failed ? 1 : 0);
}

if (import.meta.url === `file:///${process.argv[1].replace(/\\/g, '/')}`) main();
