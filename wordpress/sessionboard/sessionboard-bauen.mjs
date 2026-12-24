// Baut ein Sessionboard aus einer Datendatei.
// Aufruf: node wordpress/sessionboard/sessionboard-bauen.mjs 2024
//
// Muster ist barcamp-2026-sessionboard.html: CSS, Symbole, Werkzeugleiste, Detailfenster
// und Skript kommen von dort. Karten, Hashtags und Raster kommen aus daten/barcamp-JJJJ.json,
// die Mitschriften aus daten/JJJJ/sNN.txt.
import { readFileSync, writeFileSync } from 'node:fs';
import { dirname, join } from 'node:path';
import { fileURLToPath } from 'node:url';

const ordner = dirname(fileURLToPath(import.meta.url));
const jahr = process.argv[2];
if (!/^\d{4}$/.test(jahr ?? '')) {
  console.error('Aufruf: node sessionboard-bauen.mjs <Jahr>');
  process.exit(1);
}
const muster = readFileSync(join(ordner, 'barcamp-2026-sessionboard.html'), 'utf8');
const daten = JSON.parse(readFileSync(join(ordner, 'daten', `barcamp-${jahr}.json`), 'utf8'));
const id = daten.id;

const esc = (s) => s.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');

// Webadressen verlinken; Satzzeichen am Ende gehören nicht zur Adresse.
function mitLinks(text) {
  return text.split(/(https?:\/\/[^\s<>"„“)]+)/).map((teil, i) => {
    if (i % 2 === 0) return esc(teil);
    const url = teil.replace(/[.,;:!?]+$/, '');
    return `<a href="${esc(url)}" target="_blank" rel="noopener">${esc(url)}</a>${esc(teil.slice(url.length))}`;
  }).join('');
}

// Ersetzt genau eine Fundstelle und bricht ab, wenn das Muster sich geändert hat.
function ersetze(text, alt, neu) {
  if (text.split(alt).length !== 2) throw new Error(`Nicht genau eine Fundstelle im Muster: ${alt}`);
  return text.replace(alt, () => neu);
}

function symbol(klasse) {
  const treffer = muster.match(new RegExp(`class="${klasse}">(<svg.*?</svg>)`));
  if (!treffer) throw new Error(`Symbol fehlt im Muster: ${klasse}`);
  return treffer[1];
}
const icRaum = symbol('oksp-room');
const icZeit = symbol('oksp-time');
const icPerson = symbol('oksp-host');
const icNotiz = symbol('oksp-flag oksp-flag--yes');

// Anpassungen an die aktuellen Farb- und Schriftregeln (Entscheidung 87, kleinste Größe 14 px).
const anpassung = `
/* Dunkelgrün mit weißer Schrift, Schrift ab 14 px, Klickflächen 48 px */
#${id}{--ok-green:#287A25;--ok-green-hover:#287A25;--ok-radius:6px}
#${id} .oksp-grid{grid-template-columns:64px repeat(${daten.spalten.length},minmax(0,1fr))}
#${id} .oksp-btn,#${id} .oksp-filter[aria-pressed="true"],#${id} .oksp-onlynotes[aria-pressed="true"],#${id} .oksp-tag.is-on,#${id} .oksp-tag[aria-pressed="true"] .oksp-count{color:var(--ok-white)}
#${id} .oksp-onlynotes[aria-pressed="true"]{background:var(--ok-green);border-color:var(--ok-green)}
#${id} .oksp-btn{transition:transform .18s,box-shadow .18s}
#${id} .oksp-btn:hover{transform:translateY(-2px);box-shadow:0 6px 18px rgba(26,26,26,.12)}
#${id} .oksp-btn,#${id} .oksp-search,#${id} .oksp-view,#${id} .oksp-d-nav{min-height:48px}
#${id} .oksp-d-close{min-width:48px;min-height:48px;align-items:center;justify-content:center}
#${id} .oksp-filters .oksp-tag,#${id} .oksp-moretoggle,#${id} .oksp-reset{min-height:48px;font-size:14px}
#${id} .oksp-count,#${id} .oksp-head-r,#${id} .oksp-slot-h small,#${id} .oksp-meta,#${id} .oksp-num,#${id} .oksp-sub,#${id} .oksp-host,#${id} .oksp-tags .oksp-tag,#${id} .oksp-flag,#${id} .oksp-d-pos{font-size:14px}
#${id} .oksp-d-body .oksp-sub,#${id} .oksp-d-body .oksp-host{font-size:16px}
#${id} .oksp-notes-body,#${id} .oksp-d-notes{tab-size:2}
@media (prefers-reduced-motion:reduce){#${id} .oksp-btn:hover,#${id} .oksp-card:hover{transform:none}}
`;

const zeiten = [...new Set(daten.sessions.map((s) => s.zeit))].sort();

function karte(s, zeile) {
  const raum = daten.spalten[s.spalte - 1].titel;
  const notizen = s.notizen ? readFileSync(join(ordner, 'daten', s.notizen), 'utf8').replace(/\n+$/, '') : '';
  const tags = s.hashtags ?? [];
  const zeit = s.bis ? `${s.zeit}–${s.bis}` : `${s.zeit} Uhr`;
  const suche = [`session ${s.nr}`, s.titel, s.untertitel, s.gebende, tags.join(' '), notizen].filter(Boolean).join(' ').toLowerCase();
  return `<article class="oksp-card${notizen ? '' : ' oksp-card--empty'}" id="${id}-s${s.nr}" data-id="s${s.nr}" data-lane="${s.spalte}" data-tags="${esc(tags.join('|'))}" data-notes="${notizen ? 1 : 0}" data-search="${esc(suche)}" data-pad="${esc(s.quelle ?? '')}" style="grid-row:${zeile};grid-column:${s.spalte + 1}">`
    + `<div class="oksp-meta"><span class="oksp-num">Session ${s.nr}</span><span class="oksp-room">${icRaum}${esc(raum)}</span><span class="oksp-time">${icZeit}${zeit}</span></div>`
    + `<button type="button" class="oksp-open" aria-haspopup="dialog">Details zu Session ${s.nr}: ${esc(s.titel)} öffnen</button>`
    + `<div class="oksp-part"><h4 class="oksp-title">${esc(s.titel)}</h4>`
    + (s.untertitel ? `<p class="oksp-sub">${esc(s.untertitel)}</p>` : '')
    + (s.gebende ? `<p class="oksp-host">${icPerson}<span>${esc(s.gebende)}</span></p>` : '')
    + (tags.length ? `<div class="oksp-tags">${tags.map((t) => `<button type="button" class="oksp-tag" data-tag="${esc(t)}">${esc(t)}</button>`).join('')}</div>` : '')
    + '</div>'
    + (notizen
      ? `<div class="oksp-foot"><span class="oksp-flag oksp-flag--yes">${icNotiz}Notizen</span></div><details class="oksp-notes"><summary>Notizen aus dem Pad</summary><div class="oksp-notes-body">${mitLinks(notizen)}</div></details>`
      : '<div class="oksp-foot"><span class="oksp-flag oksp-flag--no">keine Notizen</span></div>')
    + '</article>';
}

const kopf = '<div class="oksp-head oksp-corner" style="grid-row:1;grid-column:1" aria-hidden="true"></div>'
  + daten.spalten.map((c, i) => `<div class="oksp-head" style="grid-row:1;grid-column:${i + 2}" aria-hidden="true"><span class="oksp-head-t">${esc(c.titel)}</span>${c.zusatz ? `<span class="oksp-head-r">${esc(c.zusatz)}</span>` : ''}</div>`).join('');

const raster = zeiten.map((z, i) => {
  const zeile = i + 2;
  const slot = `${id}-slot-${z.replace(':', '')}`;
  const felder = daten.spalten.map((_, c) => {
    const s = daten.sessions.find((x) => x.zeit === z && x.spalte === c + 1);
    return s ? karte(s, zeile) : `<div class="oksp-gap" style="grid-row:${zeile};grid-column:${c + 2}" aria-hidden="true"></div>`;
  }).join('');
  return `<section class="oksp-slot" aria-labelledby="${slot}"><h3 class="oksp-slot-h" id="${slot}" style="grid-row:${zeile};grid-column:1"><span>${z}</span><small>Uhr</small></h3>${felder}</section>`;
}).join('\n');

// Hashtags: mehrfach vergebene zuerst, die übrigen hinter „weitere Hashtags“.
const zahl = new Map();
for (const s of daten.sessions) for (const t of s.hashtags ?? []) zahl.set(t, (zahl.get(t) ?? 0) + 1);
const sortiert = [...zahl].sort((a, b) => b[1] - a[1] || a[0].localeCompare(b[0], 'de'));
const knopf = ([t, n]) => `<button type="button" class="oksp-tag oksp-filter" data-tag="${esc(t)}" aria-pressed="false">${esc(t)}<span class="oksp-count">${n}</span></button>`;
const vorn = sortiert.filter(([, n]) => n > 1);
const rest = sortiert.filter(([, n]) => n === 1);
const wolke = `${vorn.map(knopf).join('')}<span class="oksp-more" id="${id}-more">${rest.map(knopf).join('')}</span><button type="button" class="oksp-moretoggle" aria-expanded="false" aria-controls="${id}-more" data-n="${rest.length}">+ ${rest.length} weitere Hashtags</button>`;

const rasterStart = muster.indexOf('<div class="oksp-grid">');
const dialogStart = muster.indexOf('<dialog class="oksp-dialog"');
let oben = muster.slice(0, rasterStart);
let unten = muster.slice(dialogStart);

oben = ersetze(oben, 'id="oksp"', `id="${id}"`);
oben = ersetze(oben, '</style>', `${anpassung}</style>`);
oben = ersetze(oben, 'for="oksp-q"', `for="${id}-q"`);
oben = ersetze(oben, 'id="oksp-q"', `id="${id}-q"`);
const w = oben.match(/(<div class="oksp-tagcloud"[^>]*>)[\s\S]*?(<\/div>\s*<button type="button" class="oksp-reset")/);
oben = ersetze(oben, w[0], w[1] + wolke + w[2]);

unten = ersetze(unten, 'aria-labelledby="oksp-d-title"', `aria-labelledby="${id}-d-title"`);
unten = ersetze(unten, 'id="oksp-d-title"', `id="${id}-d-title"`);
unten = ersetze(unten, "getElementById('oksp')", `getElementById('${id}')`);
unten = ersetze(unten, "setItem('oksp-view'", `setItem('${id}-view'`);
unten = ersetze(unten, "getItem('oksp-view'", `getItem('${id}-view'`);
unten = ersetze(unten, '/^#oksp-/', `/^#${id}-/`);
unten = ersetze(unten, '#oksp-s5', `#${id}-s5`);
if (unten.includes('\\')) throw new Error('Das Skript enthält einen Backslash; WordPress kann ihn entfernen.');

const ziel = join(ordner, `barcamp-${jahr}-sessionboard.html`);
writeFileSync(ziel, `${oben}<div class="oksp-grid">\n${kopf}\n${raster}\n</div>\n${unten}`);
const mit = daten.sessions.filter((s) => s.notizen).length;
console.log(`${ziel}: ${daten.sessions.length} Sessions, ${mit} mit Notizen, ${sortiert.length} Hashtags`);
