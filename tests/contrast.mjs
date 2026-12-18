// WCAG contrast check for Philia color tokens: node tests/contrast.mjs
// Tokens are read from philia.css when it exists, so the test tracks the real stylesheet.
import { readFileSync, existsSync } from 'node:fs';

const CSS = new URL('../slims/template/philia/assets/css/philia.css', import.meta.url);
const SPEC = {
  '--malam-1': '#0c1128', '--malam-2': '#1d2a52', '--emas': '#e6c77a',
  '--teks': '#e8e2cf', '--teks-redup': '#b9b3a0', '--panel': 'rgba(12,17,40,.72)',
};

function tokens() {
  if (!existsSync(CSS)) throw new Error('philia.css not found');
  const css = readFileSync(CSS, 'utf8');
  const t = {};
  for (const name of Object.keys(SPEC)) {
    const m = css.match(new RegExp(`${name}\\s*:\\s*([^;]+);`));
    if (!m) throw new Error(`token ${name} missing in philia.css`);
    t[name] = m[1].trim();
  }
  return t;
}

function parse(c) {
  if (c.startsWith('#')) return [1, 3, 5].map(i => parseInt(c.slice(i, i + 2), 16)).concat(1);
  const [r, g, b, a = 1] = c.match(/[\d.]+/g).map(Number);
  return [r, g, b, a];
}
const over = (fg, bg) => fg.slice(0, 3).map((v, i) => v * fg[3] + bg[i] * (1 - fg[3])).concat(1);
const lum = ([r, g, b]) => [r, g, b].map(v => { v /= 255; return v <= 0.03928 ? v / 12.92 : ((v + 0.055) / 1.055) ** 2.4; })
  .reduce((s, v, i) => s + v * [0.2126, 0.7152, 0.0722][i], 0);
export const ratio = (a, b) => { const [x, y] = [lum(a), lum(b)].sort((p, q) => q - p); return (x + 0.05) / (y + 0.05); };

const PAIRS = [
  ['--teks', '--malam-1'], ['--teks', '--malam-2'], ['--teks-redup', '--malam-1'], ['--teks-redup', '--malam-2'],
  ['--emas', '--malam-1'], ['--emas', '--malam-2'], ['--teks', '--panel'], ['--malam-1', '--emas'],
];

let t;
try { t = tokens(); } catch (e) { console.log(`FAIL ${e.message}`); process.exit(1); }
for (const [k, v] of Object.entries(SPEC)) if (t[k].replace(/\s/g, '').toLowerCase() !== v) { console.log(`FAIL ${k} = ${t[k]}, spec ${v}`); process.exit(1); }
const base = parse(t['--malam-1']);
let failed = 0;
for (const [fg, bg] of PAIRS) {
  let b = parse(t[bg]); if (b[3] < 1) b = over(b, base);
  const r = ratio(parse(t[fg]), b);
  const ok = r >= 4.5; if (!ok) failed++;
  console.log(`${ok ? 'PASS' : 'FAIL'} ${fg} on ${bg}: ${r.toFixed(2)}`);
}
process.exit(failed ? 1 : 0);
