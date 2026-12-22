// Prüft alle zulässigen Farbpaare nach WCAG 2.2 AA und schreibt docs/kontrastprotokoll.tsv.
// Ein Paar mit "pflicht: true" muss bestehen, sonst endet das Skript mit Fehlercode 1.
import { readFileSync, writeFileSync } from 'node:fs';
const flat = JSON.parse(readFileSync('dist/oknrw-tokens.json', 'utf8'));
const tok = (n) => flat['ok-' + n] ?? flat[n] ?? flat[n.replace(/-/g, '')];
// mix:<token>:<Prozent>:<token> wie color-mix(in srgb, …) im CSS, z. B. Themenverlauf Stufe 3.
const get = (n) => {
  if (!n.startsWith('mix:')) return tok(n);
  const [, a, p, b] = n.split(':'); const x = tok(a), y = tok(b); if (!x || !y) return undefined;
  const ch = (h, i) => parseInt(h.replace('#', '').slice(i, i + 2), 16);
  return '#' + [0, 2, 4].map((i) => Math.round(ch(x, i) * p / 100 + ch(y, i) * (100 - p) / 100).toString(16).padStart(2, '0')).join('');
};
const lum = (hex) => {
  const h = hex.replace('#', '');
  const c = [0, 2, 4].map((i) => parseInt(h.slice(i, i + 2), 16) / 255).map((x) => (x <= 0.04045 ? x / 12.92 : ((x + 0.055) / 1.055) ** 2.4));
  return 0.2126 * c[0] + 0.7152 * c[1] + 0.0722 * c[2];
};
const ratio = (a, b) => { const [x, y] = [lum(a), lum(b)].sort((p, q) => q - p); return (x + 0.05) / (y + 0.05); };
// [Vordergrund, Hintergrund, Anforderung, Pflicht, Hinweis]
const pairs = [
  ['text-primary', 'bg-base', 4.5, true], ['text-primary', 'bg-mint', 4.5, true], ['text-primary', 'bg-subtle', 4.5, true],
  ['text-secondary', 'bg-base', 4.5, true], ['text-secondary', 'bg-mint', 4.5, true], ['text-secondary', 'bg-subtle', 4.5, false, 'unzulässig: auf bg-subtle nur text-primary'],
  ['text-link', 'bg-base', 4.5, true], ['text-link', 'bg-mint', 4.5, true], ['text-link', 'bg-subtle', 4.5, false, 'unzulässig'],
  ['text-highlight', 'bg-base', 4.5, true], ['text-highlight', 'bg-mint', 4.5, true],
  ['text-success', 'bg-base', 4.5, true], ['text-success', 'bg-mint', 4.5, true],
  ['text-on-action', 'action-primary', 4.5, true], ['text-on-action', 'action-primary-hover', 4.5, true],
  ['text-on-dark', 'neutral-900', 4.5, true], ['text-on-dark', 'rot-700', 4.5, true],
  ['border-control', 'bg-base', 3, true], ['border-control', 'bg-mint', 3, true], ['border-focus', 'bg-mint', 3, true],
  ['text-primary', 'mint-300', 4.5, true, 'dunkelster Punkt von verlauf-kachel-hover'],
  ['action-primary', 'bg-mint', 3, true, 'Buttonfläche auf Mint (ab Entscheidung 87 Dunkelgrün)'], ['action-primary', 'bg-base', 3, true, 'Buttonfläche auf Weiß'],
  ['brand-gruen', 'bg-mint', 3, true, 'Grüne Punkte, Linien und Grafiken auf Mint'],
  // v0.4: Themenverlauf (fünf Stufen mit Zahl im Feld), Kalenderblatt, Rotakzent
  ['text-primary', 'mint-100', 4.5, true, 'Themenverlauf, Stufe 1 (Stufe 0: text-secondary auf bg-base, oben)'],
  ['text-primary', 'mint-300', 4.5, true, 'Themenverlauf, Stufe 2'], ['text-primary', 'mix:gruen-700:55:bg-base', 4.5, true, 'Themenverlauf, Stufe 3 (gruen-700 zu 55 % auf Weiß)'],
  ['text-on-dark', 'gruen-700', 4.5, true, 'Themenverlauf, Stufe 4'],
  ['text-on-dark', 'text-highlight', 4.5, true, 'Markierter Tag im Kalenderblatt'],
  ['text-highlight', 'mint-100', 3, true, 'Rotes Symbol oder roter Punkt auf Mint (Grafik, 3:1)'],
];
const fmt = (n) => n.toFixed(2).replace('.', ',') + ':1';
let fail = 0;
const rows = ['Vordergrund\tWert\tHintergrund\tWert\tKontrast\tAnforderung\tErgebnis\tPflicht\tHinweis'];
for (const [fg, bg, req, must, note = ''] of pairs) {
  const a = get(fg), b = get(bg);
  if (!a || !b) { console.error('Token fehlt: ' + (a ? bg : fg)); process.exit(1); }
  const r = ratio(a, b), ok = r >= req;
  if (must && !ok) fail++;
  rows.push([fg, a, bg, b, fmt(r), fmt(req), ok ? 'erfüllt' : 'nicht erfüllt', must ? 'ja' : 'nein', note].join('\t'));
}
writeFileSync('docs/kontrastprotokoll.tsv', rows.join('\n') + '\n');
console.log(rows.length - 1 + ' Paare geprüft, ' + fail + ' Pflichtpaare nicht erfüllt. Protokoll: docs/kontrastprotokoll.tsv');
process.exit(fail ? 1 : 0);
