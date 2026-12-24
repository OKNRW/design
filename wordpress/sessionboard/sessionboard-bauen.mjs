// Baut ein Sessionboard aus einer Datendatei.
// Aufruf: node wordpress/sessionboard/sessionboard-bauen.mjs 2024
//
// Muster ist barcamp-2026-sessionboard.html: CSS, Symbole, Werkzeugleiste, Detailfenster
// und Skript kommen von dort. Karten, Hashtags und Raster kommen aus daten/barcamp-JJJJ.json,
// die Mitschriften aus daten/JJJJ/sNN.txt.
//
// Weitere Veranstaltungen eines Jahres tragen einen Zusatz, zum Beispiel 2021-opendataday.
// Mehrtägige Barcamps haben „tage“ (je Tag eigene Spalten und Endzeiten) und „tag“ je Session.
// Sind weder Zeiten noch Räume überliefert, entsteht statt des Rasters eine Kartenfläche.
import { readFileSync, writeFileSync } from 'node:fs';
import { dirname, join } from 'node:path';
import { fileURLToPath } from 'node:url';

const ordner = dirname(fileURLToPath(import.meta.url));
const jahr = process.argv[2];
if (!/^\d{4}(-[a-z]+)?$/.test(jahr ?? '')) {
  console.error('Aufruf: node sessionboard-bauen.mjs <Jahr>[-<Zusatz>]');
  process.exit(1);
}
const muster = readFileSync(join(ordner, 'barcamp-2026-sessionboard.html'), 'utf8');
const daten = JSON.parse(readFileSync(join(ordner, 'daten', `barcamp-${jahr}.json`), 'utf8'));
const id = daten.id;
const mehrtaegig = Boolean(daten.tage);
const ohnePlan = !mehrtaegig && !daten.spalten;
const tage = daten.tage ?? [{ spalten: daten.spalten ?? [], ende: daten.ende }];
const tagVon = (s) => tage[(s.tag ?? 1) - 1];

// Eckige Klammern als Zeichenverweis, damit WordPress Stellen wie [table] nicht als Shortcode liest.
const esc = (s) => s.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/\[/g, '&#91;');

// Webadressen verlinken; Satzzeichen und überzählige Klammern am Ende gehören nicht zur Adresse.
function mitLinks(text) {
  return text.split(/(https?:\/\/[^\s<>"„“]+)/).map((teil, i) => {
    if (i % 2 === 0) return esc(teil);
    let url = teil;
    for (;;) {
      const ueberzaehlig = url.endsWith(')') && url.split(')').length > url.split('(').length;
      if (!ueberzaehlig && !/[.,;:!?]$/.test(url)) break;
      url = url.slice(0, -1);
    }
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
#${id} .oksp-grid{grid-template-columns:64px repeat(${mehrtaegig ? 'var(--oksp-spalten)' : Math.max(tage[0].spalten.length, 1)},minmax(0,1fr))}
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
#${id} .oksp-sub,#${id} .oksp-host span{overflow-wrap:anywhere;hyphens:auto}
#${id} .oksp-tags .oksp-tag{max-width:100%;overflow-wrap:anywhere;text-align:left}
@media (prefers-reduced-motion:reduce){#${id} .oksp-btn:hover,#${id} .oksp-card:hover{transform:none}}
${mehrtaegig ? `#${id} .oksp-day{font-family:var(--oksp-head);font-weight:700;font-size:22px;line-height:1.3;margin:28px 0 12px}
#${id} .oksp-day:first-of-type{margin-top:0}
#${id} .oksp-day span{font-weight:500;color:var(--ok-text-2)}
` : ''}${ohnePlan ? `#${id} .oksp-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(min(260px,100%),1fr))}
` : ''}`;

// Weiche Trennzeichen für lange Wörter; nicht jeder Browser kennt deutsche Trennregeln (Liste: daten/trennungen.txt).
const trennungen = new Map(readFileSync(join(ordner, 'daten', 'trennungen.txt'), 'utf8').split('\n').filter(Boolean).map((z) => [z.replaceAll('|', ''), z.replaceAll('|', '&shy;')]));
const trenne = (html) => html.replace(/[A-Za-zÄÖÜäöüß]{9,}/g, (wort) => {
  if (!trennungen.has(wort)) console.warn(`Ohne Trennstelle: ${wort} (daten/trennungen.txt ergänzen)`);
  return trennungen.get(wort) ?? wort;
});
// Umbruchstellen in langen Titeln: nach einem Schrägstrich ohne Leerzeichen und vor der Endung einer Adresse.
const umbruch = (html) => trenne(html.replace(/([^\s<]\/)(?=[^\s/])/g, '$1<wbr>').replace(/([A-Za-z]{6,})(\.(?:de|org|com|nrw)\b)/g, '$1<wbr>$2'));

// Eine Karte hat einen Teil oder, bei zusammengelegten Sessions, mehrere Teile.
function kartenteil(teil) {
  const tags = teil.hashtags ?? [];
  return `<div class="oksp-part"><h4 class="oksp-title">${umbruch(esc(teil.titel))}</h4>`
    + (teil.untertitel ? `<p class="oksp-sub">${umbruch(esc(teil.untertitel))}</p>` : '')
    + (teil.gebende ? `<p class="oksp-host">${icPerson}<span>${esc(teil.gebende)}</span></p>` : '')
    + (tags.length ? `<div class="oksp-tags">${tags.map((t) => `<button type="button" class="oksp-tag" data-tag="${esc(t)}">${trenne(esc(t))}</button>`).join('')}</div>` : '')
    + '</div>';
}

const teileVon = (s) => s.teile ?? [s];
const tagsVon = (s) => [...new Set(teileVon(s).flatMap((x) => x.hashtags ?? []))];

function karte(s, zeile) {
  const tag = tagVon(s);
  const spalte = s.plenum ? { titel: 'Plenum', forum: true } : tag.spalten[s.spalte - 1];
  const notizen = s.notizen ? readFileSync(join(ordner, 'daten', s.notizen), 'utf8').replace(/\n+$/, '') : '';
  const teile = teileVon(s);
  const tags = tagsVon(s);
  const titel = teile.map((x) => x.titel).join(' & ');
  const beginn = s.beginn ?? s.zeit;
  const bis = s.bis ?? tag.ende?.[s.zeit];
  const zeit = (mehrtaegig ? `${tag.titel}, ` : '') + (bis ? `${beginn}–${bis}` : `${beginn} Uhr`);
  const suche = [`session ${s.nr}`, ...teile.flatMap((x) => [x.titel, x.untertitel, x.gebende]), tags.join(' '), notizen].filter(Boolean).join(' ').toLowerCase();
  const platz = ohnePlan ? '' : ` style="grid-row:${zeile}${s.runden ? ` / span ${s.runden}` : ''};grid-column:${s.plenum ? '2 / -1' : s.spalte + 1}"`;
  return `<article class="oksp-card${s.plenum ? ' oksp-card--plenum' : ''}${notizen ? '' : ' oksp-card--empty'}" id="${id}-s${s.nr}" data-id="s${s.nr}" data-lane="${spalte?.forum ? 0 : s.spalte ?? 1}" data-tags="${esc(tags.join('|'))}" data-notes="${notizen ? 1 : 0}" data-search="${esc(suche)}" data-pad="${esc(s.quelle ?? '')}"${s.quellentext ? ` data-padtext="${esc(s.quellentext)}"` : ''}${platz}>`
    + `<div class="oksp-meta"><span class="oksp-num">Session ${s.nr}</span>${spalte ? `<span class="oksp-room">${icRaum}${esc(spalte.titel)}</span>` : ''}${s.zeit ? `<span class="oksp-time">${icZeit}${zeit}</span>` : ''}</div>`
    + `<button type="button" class="oksp-open" aria-haspopup="dialog">Details zu Session ${s.nr}: ${esc(titel)} öffnen</button>`
    + teile.map(kartenteil).join('<p class="oksp-and" aria-hidden="true">&amp;</p>')
    + (notizen
      ? `<div class="oksp-foot"><span class="oksp-flag oksp-flag--yes">${icNotiz}Notizen</span></div><details class="oksp-notes"><summary>Notizen aus dem Pad</summary><div class="oksp-notes-body">${mitLinks(notizen)}</div></details>`
      : '<div class="oksp-foot"><span class="oksp-flag oksp-flag--no">keine Notizen</span></div>')
    + '</article>';
}

// Raster eines Tages: Kopfzeile mit den Räumen, darunter je Runde eine Zeile.
function raster(tag, nummer) {
  const sessions = daten.sessions.filter((s) => (s.tag ?? 1) === nummer);
  const zeiten = [...new Set(sessions.map((s) => s.zeit))].sort();
  // Geht eine Session über mehrere Runden, bleibt ihr Platz in den folgenden Runden ohne Lückenfeld.
  const belegt = (spalte, runde) => sessions.some((s) => {
    const start = zeiten.indexOf(s.zeit);
    return s.spalte === spalte && start < runde && runde < start + (s.runden ?? 1);
  });
  const h = mehrtaegig ? 'h4' : 'h3';

  const kopf = '<div class="oksp-head oksp-corner" style="grid-row:1;grid-column:1" aria-hidden="true"></div>'
    + tag.spalten.map((c, i) => `<div class="oksp-head" style="grid-row:1;grid-column:${i + 2}" aria-hidden="true"><span class="oksp-head-t">${esc(c.titel)}</span>${c.zusatz ? `<span class="oksp-head-r">${esc(c.zusatz)}</span>` : ''}</div>`).join('');

  const zeilen = zeiten.map((z, i) => {
    const zeile = i + 2;
    const slot = `${id}-slot-${mehrtaegig ? `${nummer}-` : ''}${z.replace(':', '')}`;
    const plenum = sessions.find((x) => x.zeit === z && x.plenum);
    const felder = plenum ? karte(plenum, zeile) : tag.spalten.map((_, c) => {
      const s = sessions.find((x) => x.zeit === z && x.spalte === c + 1);
      if (s) return karte(s, zeile);
      return belegt(c + 1, i) ? '' : `<div class="oksp-gap" style="grid-row:${zeile};grid-column:${c + 2}" aria-hidden="true"></div>`;
    }).join('');
    return `<section class="oksp-slot" aria-labelledby="${slot}"><${h} class="oksp-slot-h" id="${slot}" style="grid-row:${zeile};grid-column:1"><span>${z}</span><small>Uhr</small></${h}>${felder}</section>`;
  }).join('\n');

  const ueberschrift = mehrtaegig ? `<h3 class="oksp-day">${esc(tag.titel)}${tag.zusatz ? ` <span>${esc(tag.zusatz)}</span>` : ''}</h3>\n` : '';
  return `${ueberschrift}<div class="oksp-grid"${mehrtaegig ? ` style="--oksp-spalten:${tag.spalten.length}"` : ''}>\n${kopf}\n${zeilen}\n</div>`;
}

for (const s of ohnePlan ? [] : daten.sessions) {
  const doppelt = daten.sessions.some((x) => x !== s && (x.tag ?? 1) === (s.tag ?? 1) && x.zeit === s.zeit && x.spalte === s.spalte);
  if (doppelt || (!s.plenum && !tagVon(s).spalten[s.spalte - 1])) throw new Error(`Platz doppelt oder unbekannt: Session ${s.nr}`);
}

const plan = ohnePlan
  ? `<div class="oksp-grid">\n${daten.sessions.map((s) => karte(s)).join('\n')}\n</div>`
  : tage.map((t, i) => raster(t, i + 1)).join('\n');

// Hashtags: mehrfach vergebene zuerst, die übrigen hinter „weitere Hashtags“. Bis zu acht stehen alle offen.
const zahl = new Map();
for (const s of daten.sessions) for (const t of tagsVon(s)) zahl.set(t, (zahl.get(t) ?? 0) + 1);
const sortiert = [...zahl].sort((a, b) => b[1] - a[1] || a[0].localeCompare(b[0], 'de'));
const knopf = ([t, n]) => `<button type="button" class="oksp-tag oksp-filter" data-tag="${esc(t)}" aria-pressed="false">${esc(t)}<span class="oksp-count">${n}</span></button>`;
const offen = sortiert.length <= 8;
const vorn = sortiert.filter(([, n]) => offen || n > 1);
const rest = sortiert.filter(([, n]) => !offen && n === 1);
const mehr = rest.length
  ? `<span class="oksp-more" id="${id}-more">${rest.map(knopf).join('')}</span><button type="button" class="oksp-moretoggle" aria-expanded="false" aria-controls="${id}-more" data-n="${rest.length}">+ ${rest.length} weitere Hashtags</button>`
  : '';
const wolke = vorn.map(knopf).join('') + mehr;

const rasterStart = muster.indexOf('<div class="oksp-grid">');
const dialogStart = muster.indexOf('<dialog class="oksp-dialog"');
let oben = muster.slice(0, rasterStart);
let unten = muster.slice(dialogStart);

oben = ersetze(oben, 'id="oksp"', `id="${id}"`);
oben = ersetze(oben, '</style>', `${anpassung}</style>`);
oben = ersetze(oben, 'for="oksp-q"', `for="${id}-q"`);
oben = ersetze(oben, 'id="oksp-q"', `id="${id}-q"`);
const w = oben.match(/(<div class="oksp-tagcloud"[^>]*>)[\s\S]*?(<\/div>\s*<button type="button" class="oksp-reset")/);
// Ohne Hashtags entfällt die ganze Gruppe.
oben = ersetze(oben, w[0], wolke ? w[1] + wolke + w[2] : w[2].replace(/^<\/div>\s*/, ''));

// Ohne Zeiten und Räume gibt es nur eine Ansicht.
if (ohnePlan) {
  const ansicht = oben.match(/<div class="oksp-views"[\s\S]*?<\/div>\s*/);
  oben = ersetze(oben, ansicht[0], '');
}

unten = ersetze(unten, 'aria-labelledby="oksp-d-title"', `aria-labelledby="${id}-d-title"`);
unten = ersetze(unten, 'id="oksp-d-title"', `id="${id}-d-title"`);
unten = ersetze(unten, "getElementById('oksp')", `getElementById('${id}')`);
unten = ersetze(unten, "setItem('oksp-view'", `setItem('${id}-view'`);
unten = ersetze(unten, "getItem('oksp-view'", `getItem('${id}-view'`);
unten = ersetze(unten, '/^#oksp-/', `/^#${id}-/`);
unten = ersetze(unten, '#oksp-s5', `#${id}-s5`);
unten = ersetze(unten, '>Pad öffnen<svg', `>'+(c.getAttribute('data-padtext')||'Pad öffnen')+'<svg`);
// Ansicht auch beim Drehen des Tablets oder Verkleinern des Fensters anpassen.
// Ab fünf Spalten braucht das Raster die volle Inhaltsbreite, sonst brechen Wörter mitten im Wort um.
// Betheme gibt sie erst ab 1240 px frei, darunter ist der Inhalt nur 916 px breit.
const rasterAb = Math.max(...tage.map((t) => t.spalten.length)) >= 5 ? 1240 : 1000;
oben = ersetze(oben, '@media (max-width:999px){', `@media (max-width:${rasterAb - 1}px){`);
unten = ersetze(unten,
  `if(window.matchMedia('(min-width:1000px)').matches){setView(saved==='list'?'list':'grid');}`,
  `var breit=window.matchMedia('(min-width:${rasterAb}px)');
    function anpassen(){if(breit.matches){setView(saved==='list'?'list':'grid');}else{root.setAttribute('data-view','auto');}}
    anpassen();if(breit.addEventListener){breit.addEventListener('change',anpassen);}`);
unten = ersetze(unten, `setView(b.getAttribute('data-view'));`, `saved=b.getAttribute('data-view');setView(saved);`);
if (!mehr) unten = ersetze(unten, 'mt.addEventListener', 'if(mt)mt.addEventListener');
if (unten.includes('\\')) throw new Error('Das Skript enthält einen Backslash; WordPress kann ihn entfernen.');

const ziel = join(ordner, `barcamp-${jahr}-sessionboard.html`);
writeFileSync(ziel, `${oben}${plan}\n${unten}`);
const mit = daten.sessions.filter((s) => s.notizen).length;
console.log(`${ziel}: ${daten.sessions.length} Sessions, ${mit} mit Notizen, ${sortiert.length} Hashtags`);
