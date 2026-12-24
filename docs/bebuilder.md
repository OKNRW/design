# Seitenbau in BeBuilder (ab Version 0.5)

Seiten auf oknrw.de entstehen mit nativen BeBuilder-Elementen. Die Gestaltung kommt aus Klassen, nicht aus Feldern für Farbe, Schrift oder Abstand (Entscheidung 52). Die Datenbausteine der Barcamp-Auswertung sind Shortcodes. HTML-Elemente bleiben die Ausnahme.

Die Brücke steht in `wordpress/oknrw-child/css/oknrw-betheme.css`, Teil 3. Die Shortcodes stehen in `wordpress/oknrw-child/inc/bausteine.php`, ihre Zahlen in `wordpress/oknrw-child/daten/barcamp-auswertung.json`.

## Wo die Klassen hingehören

- **Bereich** (Section), Feld „Class“: die Sektionsklassen des Designsystems. Die Felder für Innenabstand bleiben leer.
- **Wrap**, Feld „Class“: nur `ok-bb-mitte`, wenn der Wrap senkrecht mittig stehen soll.
- **Element**, Feld „Custom classes“: Brückenklassen mit `ok-bb-`. Betheme setzt diese Klassen an das äußere `.mcb-column`. Die Komponentenklassen (`ok-tile`, `ok-btn` …) würden dort doppelt wirken, deshalb tragen Elemente eigene Namen. Eine Klasse genügt: `ok-bb-tile--weiss` bringt die Grundform `ok-bb-tile` mit.

## Bereiche

| Wirkung | Klassen am Bereich |
| --- | --- |
| Weiß, 96 px oben und unten | `ok-section` |
| Verlaufsfläche Weiß → Mint | `ok-section ok-section--flaeche` |
| Hero mit Verlauf | `ok-section ok-section--hero` |
| Hero „Bühne“ (Startseite, ab 0.19): Panorama über die volle Breite, Mint-Tafel mit dem Namen in einer Zeile | `ok-section ok-section--hero ok-bb-buehne`, Stil „Default“, ohne Punktfeld; Aufbau siehe unten |
| Abschluss am Seitenende | `ok-section ok-section--flaeche ok-section--abschluss` |
| Knapper Abstand (48 px) | zusätzlich `ok-section--knapp` |
| Punktfeld Mint (Hero, Abschluss) | zusätzlich `ok-bb-punktfeld` |
| Punktfeld leicht weiß (auf Flächen) | zusätzlich `ok-bb-punktfeld--weiss` |
| Volle Breite (Laufband, Bildband) | keine ok-Klasse, Feld „Style“: `full-width` |

Innerhalb eines `ok-section`-Bereichs haben Elemente 24 px Abstand nach unten; der Bereich gleicht das aus.

## Elemente

| Baustein im Designsystem | BeBuilder-Element | Klasse(n) | Hinweise |
| --- | --- | --- | --- |
| Kicker | Column | `ok-bb-kicker`, `ok-bb-kicker--akzent` (rot, einmal je Bildschirm), `ok-bb-kicker--sub` (Ring) | Text als ein Absatz |
| Einleitung | Column | `ok-bb-lead` | höchstens 720 px breit |
| Fließtext, schmal | Column | `ok-bb-schmal` | höchstens 720 px breit |
| Überschrift | Heading | `ok-bb-display` (nur Hero), `ok-bb-h1`, `ok-bb-h2`, `ok-bb-h3` | Größe nach Klasse, Tag nach Gliederung wählen |
| Button primär | Button | `ok-bb-btn--primary` | `ok-bb-pfeil` ergänzt den Pfeil |
| Button sekundär | Button | `ok-bb-btn--secondary` | mit `ok-icon-calendar-plus` z. B. „Termin speichern“ |
| Buttons nebeneinander | Button | zusätzlich `ok-bb-zeile` | an jedem Button der Reihe |
| Foto, entsättigt | Image | `ok-bb-foto` | Feld „Caption“ wird zur Pille; `ok-bb-foto--oben` setzt sie nach oben |
| Foto in Punktfassung | Image | `ok-bb-foto--punkt` | Seitenverhältnis: `ok-bb-format-1-1`, `-4-3`, `-3-2`, `-16-9` |
| Bildband | Image | `ok-bb-foto--band` | im Bereich mit Stil `full-width` |
| Artwork eines Barcamps | Image | `ok-bb-foto ok-bb-foto--artwork` | Keyvisual in Originalfarben, ohne Filter und Schleier (ab 0.12.2), z. B. in Veranstaltungskarten |
| Grafik | Image | `ok-bb-grafik` | flache Grafik, durchsichtiger Grund |
| Kachel mit Link | Icon Box | `ok-bb-tile` oder `ok-bb-tile--weiss` (auf Flächen) | Feld „Link“ macht die ganze Kachel klickbar; Symbol über `ok-icon-…` |
| Kanal | Icon Box | `ok-bb-kanal` | ohne Feld „Link“; Links stehen im Text und bekommen einen Pfeil |
| Partnerlogo | Feature Box | `ok-bb-partner` | Logos unverändert; Breite setzt die Brücke (172-px-Karten, 12 px Abstand, mobil zwei je Zeile) |
| Linkliste | Column | `ok-bb-linkliste` | Liste `<ul>` mit Pfeil-Links (`ok-link ok-link--arrow`), höchstens vier |
| Aufklapper | Column | `ok-bb-aufklapper` | `details.ok-aufklapper` als HTML im Text, ohne Leerzeilen; mehrere in `div.ok-aufklapper-gruppe` |
| Personenkarte | Our Team | `ok-bb-person` | Stil „vertikal“; Foto aus der Mediathek (Alternativtext leer, der Name steht darunter); Felder E-Mail, LinkedIn, Website werden Symbol-Buttons |
| Checkliste | Column | `ok-bb-checkliste` | Liste `<ul>`, je Punkt `<strong>Stichwort.</strong> Satz` |
| Checkliste einspaltig | Column | zusätzlich `ok-bb-checkliste--eine` | z. B. im Wrap 1/2 neben einer zweiten Liste |
| Nummerierte Liste (Regeln) | Column | `ok-bb-checkliste`, Liste `<ol>` statt `<ul>` | Zahl im Ring statt Häkchen; mit `ok-bb-checkliste--eine` einspaltig |
| Badge-Gruppe | Column | `ok-bb-badges` | Liste `<ul>`, jeder Eintrag wird zum Badge, z. B. Zielgruppen |
| Stimme | Column | `ok-bb-stimme` | `<blockquote>` mit Zitat, danach ein Absatz mit Name und Rolle |
| Beiträge | Blog | `ok-bb-beitraege` | Stil „Grid“ |
| Beiträge mit Hauptbeitrag | Blog | zusätzlich `ok-bb-beitraege--hervor` | Stil „Grid“, drei Spalten; der neueste Beitrag steht auf der ersten Seite quer über die volle Breite, „mehr“ entfällt, die ganze Karte ist klickbar |
| Karte (wie Beitragskarte) | Wrap | `ok-bb-karte` am Wrap | darin Image `ok-bb-foto`, Column `ok-bb-meta`, Heading h3, Column mit genau einem Pfeil-Link; die Karte ist als Ganzes klickbar |
| Metazeile | Column | `ok-bb-meta` | Datum und Ort, 14 px gedämpft |
| Shortcode über volle Breite | Plain Text | `ok-bb-vollbreit` | z. B. Laufband |
| Bühne: Foto | Wrap 1/1 | `ok-bb-buehne__bild` am Wrap | darin ein Image ohne Klasse: Panorama in Punktfassung, 2400 px breit, Alternativtext; Höhe und Ausschnitt setzt die Brücke |
| Bühne: Tafel | Wrap 1/1 | `ok-bb-buehne__tafel` am Wrap | nach dem Foto-Wrap; darin Heading `ok-bb-display` (h1, nur der Name), Column `ok-bb-lead`, Buttons mit `ok-bb-zeile`; ab 1240 px Einleitung links, Buttons rechts |

Gleich hohe Kacheln, Kanäle, Partner und Stimmen in einer Reihe stellt die Brücke selbst her.

## Symbole

Klasse `ok-icon-<Name>` an Icon Box oder Button, Name wie auf lucide.dev, z. B. `ok-icon-book-open`. Im Feld „Icon“ muss irgendein Betheme-Symbol gewählt sein, damit Betheme den Platz ausgibt; die Brücke ersetzt es durch das Lucide-Symbol (Entscheidung 53). Verfügbar sind die Dateien in `assets/icons/`. Ein weiteres Symbol: SVG aus Lucide 0.400.0 dort ablegen und in Teil 3.15 der Brücke eine Zeile `.ok-icon-<Name> { --ok-icon: url(../assets/icons/<Name>.svg); }` ergänzen.

## Shortcodes

In ein Element „Plain Text“ mit eingeschaltetem Shortcode-Parser setzen. Die Ausgabe entspricht dem Markup in `examples/startseite.html`.

| Shortcode | Ausgabe | Attribute |
| --- | --- | --- |
| `[ok_kennzahlen]` | vier Kennzahlen mit Grafik | keine |
| `[ok_laufband]` | Laufband mit Stopp-Button | keine; im Bereich `full-width` mit `ok-bb-vollbreit` |
| `[ok_themenfelder]` | Themenkacheln mit Anteilsbalken | `gruppe="kern"`, `"gewachsen"` oder `"alle"`; `link="/themen/"` (Anker je Thema; `link=""` springt auf derselben Seite zum Anker); `ebene="3"`; `zahlen="nein"` lässt Anteilsbalken und Zahl weg (Startseite, Entscheidung 85) |
| `[ok_themenverlauf]` | Tabelle 2013 bis 2026 | keine |
| `[ok_feldverlauf thema="offene-daten"]` | Säulen je Jahr für ein Feld, mit Zahl der Sessions | `thema` = Anker des Felds (siehe unten) |
| `[ok_chronik]` | Mottos der Barcamps | `von`, `bis` (Jahre), `links="1"` (Motto verlinkt auf die Seite des Jahres); `zahlen="nein"` zeigt nur den Ort ohne Zahl der Sessions (Startseite, Entscheidung 85); endet die Reihe vor dem jüngsten Jahr, entfällt der rote Punkt |
| `[ok_veranstaltungen]` | Jahresliste mit Verweisen je Veranstaltung | `von`, `bis` (Jahre); Daten in `daten/veranstaltungen.json` (Entscheidung 88) |
| `[ok_login]` | Anmeldefeld für WordPress, angemeldet mit „Abmelden“ | `ziel="/intern/"` (Adresse nach der Anmeldung, sonst Dashboard); auch im Block-Editor im Block „Shortcode“ (Entscheidung 89) |
| `[ok_suche]` | Suchfeld für die ganze Website | `label="Website durchsuchen"` (sichtbare Beschriftung); Ergebnisse zeigt `search.php` (Entscheidung 90) |
| `[ok_kalenderblatt datum="2027-11-20" notiz="VHS Wuppertal, Anmeldung folgt"]` | Kalenderblatt mit Notiz | `datum` (JJJJ-MM-TT), `kicker`, `notiz`; das Datum gehört zusätzlich in den Text |

Neue Jahre oder Themen kommen in `daten/barcamp-auswertung.json`; die Seiten bleiben unverändert.

## Themenseite (ab 0.6)

Vorlage: `examples/themen.html`. Je Feld ein Bereich mit Bereichs-ID = Anker, Weiß und Fläche im Wechsel; links Kicker, Überschrift h2, Text und `ok-bb-linkliste`, rechts Image `ok-bb-grafik` mit `assets/grafiken/feld-<Anker>.svg` und Plain Text `[ok_feldverlauf thema="<Anker>"]`. Überblick oben mit `[ok_themenfelder link=""]`.

| Feld | Anker | Grafik |
| --- | --- | --- |
| Offene Verwaltung und Transparenz | `offene-verwaltung` | `feld-offene-verwaltung.svg` |
| Offene Daten und Standards | `offene-daten` | `feld-offene-daten.svg` |
| Beteiligung | `beteiligung` | `feld-beteiligung.svg` |
| Kommunale Verwaltungsentwicklung | `verwaltungsentwicklung` | `feld-verwaltungsentwicklung.svg` |
| Digitale Souveränität, freie Software und Gemeingüter | `digitale-souveraenitaet` | `feld-digitale-souveraenitaet.svg` |
| Gemeinschaft und digitales Ehrenamt | `digitales-ehrenamt` | `feld-digitales-ehrenamt.svg` |
| Demokratie und Zusammenhalt | `demokratie` | `feld-demokratie.svg` |
| KI im Gemeinwohl | `ki` | `feld-ki.svg` |

## Institutsseite (ab 0.7)

Vorlage: `examples/institut.html`. Personenkarten als Element „Our Team“ mit `ok-bb-person`, im Vorstand Breite 1/5, im Team 1/6, auf Tablets 1/3 und mobil 1/2. Die sieben Ziele als Icon Box `ok-bb-tile` ohne Link (Breite 1/4), Barcamp und Manifest als Icon Box `ok-bb-tile--weiss` mit Link. Grafik im Leitbild: `assets/grafiken/institut.svg`.

| Ziel | Symbol |
| --- | --- |
| Forschung | `ok-icon-file-search` |
| Bildung | `ok-icon-graduation-cap` |
| Publikationen | `ok-icon-newspaper` |
| Kooperationen | `ok-icon-handshake` |
| Gremienarbeit | `ok-icon-landmark` |
| Wissensarchiv | `ok-icon-archive` |
| Beratung und Förderung | `ok-icon-lightbulb` |

## Transparenzseite (ab 0.8)

Vorlage: `examples/transparenz.html`. Die zehn Angaben als nummerierte Liste in einer Column `ok-bb-schmal` (die Checkliste passt nicht: höchstens sechs Einträge, keine Links). Satzung und Jahresberichte als Columns `ok-bb-linkliste`, die Jahresberichte in zwei Listen zu je drei. Die Tätigkeitsberichte in einer Column `ok-bb-aufklapper`, ein `details` je Jahr, das neueste mit `open`.

## Kontaktseite (ab 0.8)

Vorlage: `examples/kontakt.html`. Sechs Kanäle als Icon Box `ok-bb-kanal` ohne Feld „Link“, je Breite 1/3 (Tablet 1/2, mobil 1/1).

| Kanal | Symbol |
| --- | --- |
| E-Mail | `ok-icon-mail` |
| Mastodon | `ok-icon-at-sign` |
| LinkedIn | `ok-icon-linkedin` |
| Facebook | `ok-icon-facebook` |
| Newsletter | `ok-icon-newspaper` |
| Matrix | `ok-icon-messages-square` |

## Veranstaltungsseite (ab 0.9)

Vorlage: `examples/veranstaltungen.html`. Seitenkopf mit `[ok_kalenderblatt datum="2027-11-20" kicker="Save the Date" notiz="VHS Wuppertal, Anmeldung folgt"]` neben dem Text. Die letzten drei Barcamps als Wraps 1/3 mit `ok-bb-karte` (Tablet 1/3, mobil 1/1). Alle Veranstaltungen mit `[ok_veranstaltungen]` auf einer Sektionsfläche mit der ID `chronik` (ab 0.21, Entscheidung 88); der Bereich „Weitere Veranstaltungen“ entfällt.

## Barcamp-Seite (ab 0.10)

Vorlage: `examples/barcamp.html`. Seitenkopf mit Foto `ok-bb-foto ok-bb-format-4-3 ok-bb-foto--oben` neben dem Text. Ablauf als drei Wraps 1/3 mit Badge „Schritt n“, Heading h3 und Text, ohne Fotos (die Startseite zeigt die Schritte schon mit Fotos). Grundsätze und Regeln als zwei Wraps 1/2 mit je einer Column `ok-bb-checkliste ok-bb-checkliste--eine`, die Regeln als `<ol>`. Zielgruppen als Column `ok-bb-badges`. Sessionthemen mit `[ok_kennzahlen]` auf einer Sektionsfläche, danach `[ok_laufband]` über die volle Breite. Abschluss mit `[ok_kalenderblatt datum="2027-11-20" kicker="Save the Date" notiz="VHS Wuppertal, Anmeldung folgt"]`.

## Blog und Beitragsansicht (ab 0.11)

Vorlagen: `examples/blog.html` und `examples/beitrag.html` (Entscheidungen 67 und 68).

- **Übersicht /blog/** als BeBuilder-Entwurf: Seitenkopf mit Kicker, H1 „Blog“ und Einleitung; Element Blog im Stil „Grid“ mit drei Spalten, `ok-bb-beitraege ok-bb-beitraege--hervor`, ohne Filter, mit „Mehr laden“; Abschluss mit Newsletter und Matrix.
- **Einzelbeitrag** ohne BeBuilder: Betheme gibt Beiträge mit seiner Vorlage aus. Teil 4 der Brücke stellt sie auf die Lesespalte der Komponente Artikel um (keine Seitenleiste, 720 px, linke Kante wie das Menü). `inc/beitrag.php` setzt ab 0.24 den Kopf mit Titel, Name, Datum und Beitragsbild davor (Entscheidung 96) und hängt Autorenzeile, drei weitere Beiträge und den Abschluss an den Inhalt an. Die Änderung gilt für alle Beiträge, sobald das Child-Theme 0.11 aktiv ist.
- Beitragsbilder in Übersichten kommen ungeschnitten (Größe „large“ statt 960 × 750 mit Beschnitt); das Seitenverhältnis 16:9 setzt Teil 3.13.

## Kopfbereich und Seitentitel (ab 0.12)

- Der Kopf (Menüleiste) ist kein BeBuilder-Element. Gestaltung und Verhalten kommen aus dem Child-Theme: Brücke Abschnitt 2.10, `inc/kopf.php`, `assets/js/oknrw.js` (Entscheidung 69).
- Eine Seite mit eigenem Seitenkopf trägt im ersten Bereich `ok-section ok-section--hero`. Dann blendet das Child-Theme den Seitentitel von Betheme (#Subheader mit h1) aus; die Überschrift im Seitenkopf ist das einzige h1. Seiten ohne diesen Bereich behalten den Seitentitel.

## Einheitlicher Seitenkopf (ab 0.14, Entscheidung 74)

Alle Seiten außer der Startseite beginnen gleich: Kicker, h1, bei BeBuilder-Seiten danach Einleitung und höchstens zwei Buttons, kein Bild.

- **BeBuilder-Seiten:** erster Bereich `ok-section ok-section--hero ok-bb-punktfeld`, ein Wrap 1/1 mit Column `ok-bb-kicker`, Heading h1 `ok-bb-h1`, Column `ok-bb-lead`, höchstens zwei Buttons. Bilder stehen erst im zweiten Bereich.
- **Kicker = Menübereich:** Barcamp, Themen, Projekte, Blog oder Institut. Heißt die Seite wie ihr Bereich (Blog, Projekte), steht „Offene Kommunen.NRW“.
- **Übrige Seiten:** Das Child-Theme gestaltet den Seitentitel von Betheme (#Subheader) genauso (Brücke 2.12) und setzt den Kicker über `inc/seitenkopf.php` nach der obersten Elternseite. Brotkrumen entfallen. Beiträge behalten ihre Lesespalte (Teil 4).

## Textseiten ohne BeBuilder (ab 0.18, Entscheidung 84)

- Seiten, deren Text im normalen Editor steht (Impressum, Datenschutz, Cookie-Richtlinie, ältere Veranstaltungsseiten), brauchen keinen Umbau: Teil 5 der Brücke stellt den Text unter dem Seitentitel in die Lesespalte (720 px, linke Kante wie der Titel), Überschriften h2 und h3 wie in Beiträgen.
- Dokumente von Complianz (Shortcode der Cookie-Richtlinie) bekommen Schrift, Aufklapper und Tabellen des Designsystems, auch in einem BeBuilder-Bereich.
- Für neue Textseiten genügt der normale Editor mit Absätzen, h2, h3 und Listen; keine Schriftgrößen oder Farben im Editor setzen.
