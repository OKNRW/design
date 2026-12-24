// Prüft die Verweise in wordpress/oknrw-child/daten/veranstaltungen.json.
// Ohne Netz: Pflichtfelder, eindeutige IDs, Reihenfolge, Adressen auf oknrw.de, keine doppelten Beiträge.
// Mit --online zusätzlich: Jede Adresse antwortet mit 200. Nacheinander, weil oknrw.de parallele Abrufe abweist.
import { readFileSync } from 'node:fs';

const { veranstaltungen } = JSON.parse(readFileSync('wordpress/oknrw-child/daten/veranstaltungen.json', 'utf8'));
const fehler = [];
const adressen = new Map();
const ids = new Set();
const beitraege = new Map();
let vorher = Infinity;

const merken = (id, feld, url) => {
  if (!/^https:\/\/oknrw\.de\/.+\/$/.test(url)) fehler.push(`${id}: ${feld} ist keine vollständige oknrw.de-Adresse: ${url}`);
  adressen.set(url, `${id} (${feld})`);
};

for (const v of veranstaltungen) {
  for (const feld of ['id', 'jahr', 'art', 'motto', 'datum', 'ort']) if (!v[feld]) fehler.push(`${v.id}: ${feld} fehlt`);
  if (ids.has(v.id)) fehler.push(`${v.id}: ID doppelt`);
  ids.add(v.id);
  if (v.jahr > vorher) fehler.push(`${v.id}: Reihenfolge, jüngste zuerst`);
  vorher = v.jahr;
  for (const feld of ['seite', 'sessions', 'rueckblende', 'sammelband']) if (v[feld]) merken(v.id, feld, v[feld]);
  for (const b of v.beitraege) {
    if (!b.titel) fehler.push(`${v.id}: Beitrag ohne Titel (${b.url})`);
    if (beitraege.has(b.url)) fehler.push(`${v.id}: Beitrag schon bei ${beitraege.get(b.url)}: ${b.url}`);
    beitraege.set(b.url, v.id);
    merken(v.id, 'beitraege', b.url);
  }
}

if (process.argv.includes('--online')) {
  for (const [url, stelle] of adressen) {
    let status = 'keine Antwort';
    for (let versuch = 0; versuch < 3 && status === 'keine Antwort'; versuch++) {
      try {
        const antwort = await fetch(url, { method: 'HEAD', signal: AbortSignal.timeout(10000) });
        status = antwort.status;
        if (status === 200 && antwort.redirected) fehler.push(`${stelle}: leitet weiter: ${url} → ${antwort.url}`);
      } catch {
        await new Promise((r) => setTimeout(r, 1000));
      }
    }
    if (status !== 200) fehler.push(`${stelle}: ${status}: ${url}`);
  }
}

fehler.forEach((f) => console.error(f));
console.log(`${veranstaltungen.length} Veranstaltungen, ${adressen.size} Adressen geprüft, ${fehler.length} Fehler.`);
process.exit(fehler.length ? 1 : 0);
