// Deploy tema Philia ke hosting lewat FTPS.
//   node deploy.mjs           cek saja: tampilkan berkas yang berbeda dengan hosting
//   node deploy.mjs --kirim   unggah berkas yang berbeda, lalu verifikasi
// Hanya menulis ke /htdocs/template/philia. Sandi dibaca curl dari .netrc-philia (diabaikan git).
// shortcut: berkas yang dihapus di lokal tidak dihapus di hosting; hapus manual bila perlu.
import { spawnSync } from 'node:child_process';
import { createHash } from 'node:crypto';
import { existsSync, readFileSync, readdirSync, writeFileSync } from 'node:fs';
import { dirname, join, relative } from 'node:path';
import { fileURLToPath } from 'node:url';

const ROOT = dirname(fileURLToPath(import.meta.url));
const SRC = join(ROOT, 'slims/template/philia');
const REMOTE = 'ftp://ftpupload.net/htdocs/template/philia/';
const PHP = process.env.PHP || join(process.env.LOCALAPPDATA,
  'Microsoft/WinGet/Packages/PHP.PHP.8.3_Microsoft.Winget.Source_8wekyb3d8bbwe/php.exe');
const slash = (p) => p.replace(/\\/g, '/');
const RECORD = join(ROOT, '.philia-deployed.json');

// -4 wajib: server tidak mendukung EPSV, dan PASV hanya jalan di IPv4.
// Server sering memutus koneksi (curl 35), jadi semua galat diulang.
function curl(args) {
  const r = spawnSync('curl', ['-4', '-sS', '--ssl-reqd', '--netrc-file', join(ROOT, '.netrc-philia'),
    '--connect-timeout', '20', '--max-time', '120', '--retry', '5', '--retry-delay', '2', '--retry-all-errors', ...args],
    { encoding: 'utf8' });
  if (r.error) throw r.error;
  return r;
}

// Ukuran tiap berkas di hosting. Folder hanya dibuka bila ada di daftar induknya,
// jadi daftar yang gagal diambil berarti koneksi bermasalah, bukan folder yang belum ada.
function remoteSizes() {
  const sizes = new Map();
  let level = [''];
  while (level.length) {
    const next = [];
    for (const dir of level) {
      const r = curl([REMOTE + encodeURI(dir)]);
      if (r.status !== 0) throw new Error(`tidak bisa membaca ${dir || 'philia/'}: ${r.stderr.trim().split(/\r?\n/).pop()}`);
      for (const line of r.stdout.split(/\r?\n/)) {
        const m = line.match(/^([d-])\S+\s+\d+\s+\S+\s+\S+\s+(\d+)\s+\S+\s+\S+\s+\S+\s(.+)$/);
        if (!m || m[3] === '.' || m[3] === '..') continue;
        if (m[1] === '-') sizes.set(dir + m[3], Number(m[2]));
        else if (existsSync(join(SRC, dir + m[3]))) next.push(dir + m[3] + '/');
      }
    }
    level = next;
  }
  return sizes;
}

try {
  const files = readdirSync(SRC, { recursive: true, withFileTypes: true })
    .filter((d) => d.isFile()).map((d) => slash(relative(SRC, join(d.parentPath ?? d.path, d.name))));
  const local = new Map(files.map((f) => {
    const data = readFileSync(join(SRC, f));
    return [f, { size: data.length, hash: createHash('sha256').update(data).digest('hex') }];
  }));
  const remote = remoteSizes();
  // Ukuran sama belum tentu isi sama, jadi bandingkan juga dengan hash saat deploy terakhir.
  // Tanpa catatan (pertama kali), berkas berukuran sama dianggap sama.
  const record = existsSync(RECORD) ? JSON.parse(readFileSync(RECORD, 'utf8')) : null;
  // File Manager hosting menyimpan ulang PNG sehingga ukurannya berubah; untuk PNG cukup cek keberadaannya.
  const fits = (sizes, f) => (f.endsWith('.png') ? sizes.has(f) : sizes.get(f) === local.get(f).size);
  const changed = files.filter((f) => !fits(remote, f) || (record && record[f] !== local.get(f).hash));
  const save = (list) => writeFileSync(RECORD, JSON.stringify(
    { ...record, ...Object.fromEntries(list.map((f) => [f, local.get(f).hash])) }, null, 1));
  if (!record) save(files.filter((f) => !changed.includes(f)));
  console.log(`${files.length} berkas dicek, ${changed.length} berbeda`);
  changed.forEach((f) => console.log(`  ${f} (hosting ${remote.get(f) ?? 'belum ada'}, lokal ${local.get(f).size})`));

  if (process.argv.includes('--kirim') && changed.length) {
    // PHP yang salah sintaks bisa mematikan situs, jadi cek semua sebelum mengunggah apa pun.
    for (const f of changed.filter((x) => x.endsWith('.php'))) {
      const r = spawnSync(PHP, ['-l', join(SRC, f)], { encoding: 'utf8' });
      if (r.error || r.status !== 0) throw new Error(`php -l gagal: ${f}\n${r.error ?? r.stdout + r.stderr}`);
    }
    for (const f of changed) {
      const r = curl(['--ftp-create-dirs', '-T', join(SRC, f), REMOTE + encodeURI(f)]);
      if (r.status !== 0) throw new Error(`unggah ${f}: ${r.stderr.trim().split(/\r?\n/).pop()}`);
      console.log('  terunggah ' + f);
    }
    const after = remoteSizes();
    const left = changed.filter((f) => !fits(after, f));
    save([...(record ? [] : files.filter((f) => !changed.includes(f))), ...changed.filter((f) => !left.includes(f))]);
    if (left.length) throw new Error(`ukuran di hosting masih berbeda: ${left.join(', ')}`);
    console.log(`${changed.length} berkas terunggah, ukuran cocok`);
  }
} catch (e) {
  console.error('GAGAL: ' + e.message);
  process.exitCode = 1;
}
