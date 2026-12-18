# OKNRW Designsystem

Designsystem von Offene Kommunen.NRW Institut e.V. für Website, Webanwendungen und Kommunikationsmaterial. Version 0.17.0 (Entwurf), Stand 2026-12-18. Gestaltung: Damian Paderta.

Enthalten sind Design-Tokens im W3C-Format (DTCG), daraus erzeugte CSS-Variablen, CSS-Komponenten mit Vorschauseiten, ein kleines Skript für Interaktionen, Schriften, Logos, Icons, Richtlinien und Protokolle.

## Schnellstart

```bash
npm install        # installiert Style Dictionary und baut dist/
npm run build      # Tokens -> dist/oknrw-tokens.css, dann dist/oknrw.css
npm run check      # Kontrastprüfung -> docs/kontrastprotokoll.tsv
npm run theme      # WordPress-Child-Theme -> build/oknrw-child-<version>.zip
```

Ohne Konsole: Unter [Releases](https://github.com/OKNRW/design/releases) liegt zu jeder Version das WordPress-Child-Theme als ZIP-Datei. Ein Release entsteht automatisch, wenn auf `main` die Version in `package.json` erhöht wird, oder von Hand unter Actions → Release → Run workflow (`.github/workflows/release.yml`).

Danach `examples/startseite.html` oder eine Datei unter `components/` im Browser öffnen. Die erzeugten Dateien in `dist/` liegen im Repository, damit die Vorschauen auch ohne Build funktionieren.

## Einbinden

```html
<link rel="stylesheet" href="dist/oknrw.css">
<!-- … Markup mit ok-Klassen, siehe components/ … -->
<script src="js/oknrw.js" defer></script>
```

`dist/oknrw.css` enthält Tokens, Schriften und Komponenten. Einzeln: `dist/oknrw-tokens.css`, `css/oknrw-fonts.css`, `css/oknrw-components.css` (in dieser Reihenfolge).

## Aufbau

```
tokens/                 Quelle der Wahrheit (DTCG): farben, typografie, form
dist/                   erzeugt: oknrw-tokens.css, oknrw-tokens.json, oknrw.css
css/                    oknrw-components.css (Komponenten), oknrw-fonts.css
js/oknrw.js             Spotlight, Magnet-Button, Laufband, mobiles Menü, Themenverlauf
components/             je Komponente .html (Vorschau) und .md (Richtlinien)
examples/               startseite.html (Startseite nach dem Mockup vom 17.12.2026), themen.html (Themenseite, acht Felder), institut.html (Institutsseite mit Personenkarten), transparenz.html (Transparenzseite mit Aufklappern), kontakt.html (Kontaktseite mit Kanälen), veranstaltungen.html (Veranstaltungen mit Fotokarten und Zeitleiste), barcamp.html (Barcamp-Seite mit Ablauf, Regeln und Sessionthemen), blog.html (Blog-Übersicht mit Querkarte), beitrag.html (Beitrag in der Lesespalte), Kalenderdatei
docs/                   leitfaden.md, bebuilder.md, entscheidungen.tsv, kontrastprotokoll.tsv, offene-punkte.md
assets/                 logos/, icons/ (Lucide), grafiken/ (flache Grafiken)
muster/                 Punktfelder als SVG (Hintergrund, von der CSS geladen)
fonts/                  Poppins, Open Sans (woff2, Latin)
scripts/                build-css.mjs, check-contrast.mjs, build-theme.mjs
werkzeug/bildstil/      Punktstil für Fotos und flache Grafiken (Python, siehe README.md dort)
wordpress/oknrw-child/  Child-Theme für Betheme mit Brücke für BeBuilder und Shortcodes (siehe dortige README.md, docs/bebuilder.md)
CLAUDE.md               Arbeitsregeln für Claude Code
```

## Lizenzen

- Code (CSS, JS, Skripte, Tokens): MIT, siehe `LICENSE`.
- Richtlinien und Dokumentation: CC BY 4.0, siehe `LICENSE-docs.md`.
- Logo und Name „Offene Kommunen.NRW“ sind von den offenen Lizenzen ausgenommen.
- Schriften: SIL Open Font License 1.1 (`fonts/OFL-*.txt`). Icons: Lucide, ISC-Lizenz (`assets/icons/LICENSE-lucide.txt`).
