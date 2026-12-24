# Offene Punkte

- [ ] Vektorfassung (SVG) des Logo-Redesigns beschaffen; die vorhandene PDF-Datei enthält eine abweichende, leichtere Wortmarke.
- [ ] Quadratmarke im Redesign erstellen (Entscheidung 2).
- [ ] Mint-Variante des Logos mit dunklerem „R“ erstellen (Entscheidung 4).
- [ ] Abstandsstufen (`--ok-space-*`) bestätigen; bisher Vorschlag.
- [ ] Lizenzhinweis im Fußbereich und Datenschutztext beim Newsletter durch den Vorstand bestätigen lassen.
- [ ] Platzhalter ersetzen: Illustrationen, Beitragsdaten, nächster Termin, Partnerlogos (nur mit Zustimmung der Partner).
- [ ] WordPress-Child-Theme auf oknrw.de einsetzen (Entscheidungen 24, 31–36): Umstellung nach `wordpress/oknrw-child/README.md`, Namen der Theme-Optionen eintragen, Buttons, Formulare und Untermenüs auf der Live-Seite prüfen.
- [ ] Freies Symbol für Mastodon festlegen (Lucide enthält keines).
- [ ] Tokens in Penpot übernehmen (Entscheidung 22).

## Aus der UX-Prüfung vom 2026-12-17 (Inhalte in BeBuilder, nicht im Theme)

- [ ] Hero der Startseite: Barcamp vom 21. November ist vorbei; Inhalt austauschen.
- [ ] Button „Sessionplan“ ist rot; als CTA nur Grün (Farbregeln).
- [ ] Startseite hat vier H1 („AKTUELL“, „Newsletter“, „Matrix“ als H2 setzen) und zwei `main`-Bereiche.
- [ ] Links ohne zugänglichen Namen: Beitragsbilder der Startseite, Logo „Transparente Zivilgesellschaft“ (Alternativtext), Login-Symbol „➜]“ im Hauptmenü (entfernen oder beschriften).
- [ ] Unsichtbarer Mastodon-Link (`rel="me"`) ist das erste Tastaturziel; besser als `<link rel="me">` im Kopf ausgeben.
- [ ] Beitragsbilder werden in der Übersicht auf 960 × 750 beschnitten; Bildformat der Blog-Liste auf 16:9 stellen. Vermerk 2026-12-18: ab Child-Theme 0.11 über `inc/beitrag.php` gelöst, an der echten Seite prüfen.
- [ ] Buttontexte in Satzschreibung und mit Bezug: „Mehr erfahren“, „Mehr laden“, „mehr“ → „Beitrag lesen“.
- [ ] Mint-Hintergrund #ecf4e7 aus BeBuilder-Feldern durch die Klasse bzw. `--ok-bg-mint` ersetzen.

## Aus der Übernahme der Startseite (Version 0.4, 2026-12-17)

- [ ] Fotos für die Startseite in Punktfassung erzeugen (Hero, Barcamp, drei Schritte, Mitwirkung) und das Gruppenfoto für das Band auswählen; Einwilligungen und Bildnachweise klären. Die Fotos gehören in die Mediathek, nicht in dieses Repository.
- [ ] Drei Zitate für „Stimmen aus dem Barcamp“ mit schriftlicher Freigabe einholen.
- [ ] Erläuterungen zum Themenverlauf (Offene Daten als Konstante, Souveränität als Wachstumsfeld, KI als neues Thema, Methode) auf der Seite des Wissensarchivs unterbringen.
- [x] Ort des Barcamps 2027: VHS Wuppertal wie 2026 (Damian, 18.12.2026); `LOCATION` steht in `examples/oknrw-barcamp-2027.ics` (Version 0.13). Offen: Datei neu in die Mediathek laden, Anmeldung ergänzen.
- [ ] Platzhalter der Startseite füllen: Mitgliedsbeitrag, Spendenweg, Anschrift, Partnerlogos, Zeitraum Arbeitskreis Open Government.
- [x] `ok-tile--dark` mit Version 0.5 entfernt (Entscheidung 47).
- [x] Startseite als BeBuilder-Entwurf aufbauen (Repository OKNRW/oknrw-website): Entwurf mit HTML-Elementen angelegt.

## Aus dem Seitenbau mit nativen BeBuilder-Elementen (Version 0.5, 2026-12-17)

- [ ] Startseite und Open Government nativ neu bauen (Entscheidung 52), danach im BeBuilder öffnen und speichern und die Brücke an der Vorschau prüfen.
- [ ] Ausgabe von „Plain Text“ mit Shortcode-Parser und von „Caption“ am Image-Element an einer echten Seite prüfen; beide sind bisher nur angenommen.
- [ ] Themenseite nach den Themenfeldern aufbauen; die Anker der Kacheln (`/themen/#offene-daten` …) dort setzen.

## Themenseite (Version 0.6)

- [ ] Ort der Barcamp-Protokolle klären (Wissensarchiv); bis dahin Platzhalter `[Ort der Protokolle ergänzen]` im Abschnitt Themenverlauf.
- [ ] Themenseite als BeBuilder-Entwurf nach `examples/themen.html` bauen und die bestehende Seite /themen/ (mit Platzhaltertext unter „Angebote“) ablösen.
- [ ] Ausgabe von `[ok_feldverlauf]` und `ok-bb-linkliste` an der echten Vorschau prüfen.

## Institutsseite (Version 0.7)

- [ ] Gründungsjahr des Barcamps klären: Die bisherige Seite nennt 2011, die Chronik der Barcamp-Mottos beginnt 2013.
- [ ] Mitgliedschaft: Beitrag, Ablauf und Ziel für „Mitglied werden“ ergänzen; bis dahin führt der Abschluss zum Kontakt.
- [ ] Alternativtexte der Porträts in der Mediathek prüfen: Einige enthalten den Dateinamen. Leer lassen genügt, weil der Name unter dem Foto steht.
- [ ] Die Beschriftungen der Kontaktsymbole im Element „Our Team“ setzt Betheme auf Englisch („mail“, „linkedin“, „vcard“). Prüfen, ob sich das ändern lässt.
- [ ] Ausgabe von `ok-bb-person` an der echten Vorschau prüfen.


## Transparenz- und Kontaktseite (Version 0.8)

- [ ] Tätigkeitsbericht und Jahresbericht für 2025 ergänzen.
- [ ] Angaben zur Steuerbegünstigung aktualisieren: Der genannte Freistellungsbescheid ist vom 26.06.2018 und gilt für 2018 bis 2020.
- [ ] Mittelherkunft und Mittelverwendung verweisen auf den Jahresbericht 2019. Im Beispiel verweisen sie auf den Bericht des jeweiligen Jahres; bitte bestätigen.
- [ ] Die PDF-Dateien der Jahresberichte 2021 bis 2024 heißen „Kontoführung“. Prüfen, ob es sich um Jahresberichte oder um Kontoauszüge handelt.
- [ ] Ausgabe von `ok-bb-aufklapper` an der echten Vorschau prüfen (leere Absätze, Pfeil).

## Veranstaltungsseite (Version 0.9)

- [ ] Fotos für die Karten der Barcamps 2026, 2025 und 2024 aus der Mediathek wählen. Die bisherigen Bilder der Seite sind Keyvisuals, keine Fotos.
- [ ] Anmeldung für das Barcamp 2027 ergänzen, sobald sie feststeht (Ort VHS Wuppertal seit Version 0.13 eingetragen).
- [ ] Seite des Barcamps 2026 prüfen: Sie bietet möglicherweise noch die Anmeldung an.
- [ ] Ausgabe von `ok-bb-karte` und `[ok_chronik bis="2023" links="1"]` an der echten Vorschau prüfen.

## Barcamp-Seite (Version 0.10)

- [ ] Fotos bestätigen: Sessionwand und Gesprächsrunde vom Barcamp 2026 aus der Mediathek. Die bisherigen Bilder der Seite (Barcamp-Logo, zwei Fotos von 2018) haben keinen Alternativtext.
- [ ] Anmeldung für das Barcamp 2027 ergänzen, sobald sie feststeht (Ort VHS Wuppertal seit Version 0.13 eingetragen).
- [ ] Ausgabe von `ok-bb-checkliste--eine`, der nummerierten Liste und `ok-bb-badges` an der echten Vorschau prüfen.

## Blog und Beitragsansicht (Version 0.11)

- [ ] Nach dem Theme-Update einen Beitrag ansehen: Lesespalte, Autorenzeile, weitere Beiträge und Abschluss; prüfen, dass der Autorenkasten von Betheme nicht doppelt erscheint.
- [ ] Bildbeschnitt prüfen: Übersicht und Startseite (Aktuelles) zeigen Beitragsbilder vollständig in 16:9. Ältere Beiträge ohne 16:9-Bild werden mittig beschnitten.
- [ ] Profiltexte der Autorinnen und Autoren in WordPress ergänzen (Biografische Angaben); ohne Text bleibt nur der Name.
- [ ] „Mehr laden“ des Elements Blog mit dem Raster `ok-bb-beitraege--hervor` an der echten Vorschau prüfen (nachgeladene Karten).
- [ ] Übersicht als BeBuilder-Entwurf bauen (Bauplan in OKNRW/oknrw-website, `inhalte/seiten/bauplan-blog-0.11.md`).

## Menüleiste als schwebende Karte (Version 0.12)

- [ ] Nach dem Theme-Update an oknrw.de prüfen: Karte oben, schwebende Pille nach dem Scrollen (Desktop, Tablet, Handy), Seitenmenü mit „Mitmachen“, Untermenü „Institut“.
- [x] Ziel von „Mitmachen“ festlegen. Vermerk 2026-12-18 (0.17.2): Der Button führt auf /mitmachen/, sobald die Seite veröffentlicht ist, bis dahin auf /kontakt/ (`inc/kopf.php`, Filter `oknrw_mitmachen_url` bleibt).
- [ ] Menüpunkte in WordPress (Design → Menüs) in normaler Schreibweise benennen; der Filter in `inc/kopf.php` wandelt bis dahin Großbuchstaben um.
- [ ] Login-Punkt im Menü ist ausgeblendet; Anmeldung über /wp-admin/. Wenn er dauerhaft entfallen soll, auch aus dem Menü entfernen.
- [ ] Auf Unterseiten mit Bereich `ok-section--hero` entfällt der Seitentitel von Betheme. In den Entwürfen prüfen, dass genau ein h1 bleibt.
- [ ] Startseite (bisheriger Kopf mit eigenem Hero): Karte liegt jetzt 24 px unter dem oberen Rand und schließt knapp an den Hero an; ansehen.

## Textseiten in der Lesespalte (Version 0.18.0)

- [ ] Nach dem Theme-Update Impressum, Datenschutz und Cookie-Richtlinie ansehen (Desktop und Handy): Text 720 px breit unter dem Titel, Aufklapper der Cookie-Richtlinie als Karten.
- [ ] Datenschutz (/institut/datenschutz/): Die Seite zeigt die Cookie-Richtlinie von Complianz zweimal (Seiteninhalt und BeBuilder-Bereich) und keine eigene Datenschutzerklärung. Klären, welcher Text dort stehen soll.
- [ ] Ältere Veranstaltungsseiten mit klassischem Inhalt erscheinen ebenfalls in der Lesespalte; Stichprobe 2014, 2017 ansehen.
- [ ] /institut/logos/ hat neben dem BeBuilder-Inhalt einen fast leeren Seiteninhalt (ein Leerzeichen); er erzeugt jetzt einen kleinen Abstand unter dem Seitenkopf. Bei Gelegenheit im Editor leeren.

## Partnerlogos enger, KI ohne Rot (Version 0.17.3)

- [ ] Nach dem Theme-Update die Startseite (Bereich „Netzwerk und Transparenz“) und die Partnerseite ansehen: Logos enger, linksbündig unter der Überschrift.
- [ ] Bildschirmseiten mit Themenfeldern haben ohne das rote KI-Symbol keinen Rotakzent mehr; bei Bedarf eine andere kleine Stelle wählen (Entscheidung 44).
- [ ] Seite „Save the Date“ (Entwurf 7168): Motto und Programm 2027 ergänzen, veröffentlichen; erst dann führt der Button im Kopf der Startseite dorthin.

## Fotos im Punktstil, Bildband heller (Version 0.17.2)

- [x] Fotos auf den neuen Seiten durch Punktfassungen ersetzen (Klasse `ok-bb-foto--punkt`). Vermerk 2026-12-18: zwei Fotos auf /oknrw-barcamp/ ersetzt, alle übrigen waren schon Punktbilder.
- [x] Porträts in Personenkarten (Vorstand, Team): Punktstil oder Graustufen klären. Vermerk 2026-12-18: Graustufen bleiben (Damian).
- [ ] Nach dem Theme-Update das Bildband der Startseite ansehen: Gruppenfoto in Schwarz-Weiß, heller, Bildunterschrift lesbar.
- [ ] Seite „Mitmachen“ (Entwurf 7162): Platzhalter füllen, veröffentlichen; danach zeigt der Button „Mitmachen“ im Kopf dorthin.

## Sessions, Bildband als Punktbild (Version 0.17.1)

- [ ] Nach dem Theme-Update auf /themen/, /oknrw-barcamp/ und /wissensarchiv/ prüfen, dass Kennzahlen, Themenfelder, Themenverlauf und Chronik „Sessions“ zeigen.
- [x] Bildband der Startseite (Punktbild, Medium 7118) in der Vorschau ansehen. Vermerk 2026-12-18: durch Entscheidung 82 überholt, das Band ist wieder Schwarz-Weiß.

## Kopf und Fuß ohne Kante (Version 0.17)

- [ ] Nach dem Theme-Update an /kontakt/, /newsletter/ und einem Beitrag bei Desktop, Tablet (um 1100 px) und Handy ansehen: kein weißer Streifen über dem Seitenkopf, kein Absatz vor dem Fuß.
- [ ] Ändert sich die Höhe des Kopfes (neues Menü nach Tätigkeit, anderes Logo), `--ok-kopf-hoehe` in Brücke 2.13 neu messen; sonst erscheint oben ein weißer Streifen.
- [ ] Steht auf einer BeBuilder-Seite klassischer Seiteninhalt über dem ersten Bereich, überdeckt der hochgerückte Seitenkopf ihn; solche Seiten gibt es derzeit nicht.
- [ ] `examples/*.html` zeigen noch den einfachen Fußbereich mit Linie und den Standardkopf; bei Gelegenheit auf `ok-footer--karte` und `ok-header--karte` umstellen.

## Fußbereich schlicht, Kopf ohne Rahmen (Version 0.16)

- [ ] Nach dem Theme-Update ansehen, ob sich die Kopfkarte ohne Rahmen auf Seiten mit weißem Inhalt noch genug abhebt (auf dem Verlauf des Seitenkopfs ist sie klar zu sehen).
- [x] Übergang zum Fußbereich auf Seiten, deren letzter Bereich Mint oder Verlauf ist, ansehen (in 0.17 ohne Kante, Entscheidung 80).

## Fußbereich und Beitragskopf (Version 0.15)

- [ ] Nach dem Theme-Update an einem Beitrag prüfen: Titel und Bild enden rechts auf einer Linie, Text und Autorenzeile stehen auf der linken Kante, der Abschluss reicht über die volle Breite.
- [ ] Zwischen 960 und 1239 px ist der Beitragskopf (960 px) etwas breiter als die Kopfkarte von Betheme (940 px); ansehen.
- [ ] Betheme-Einstellung für den Fußbereich wieder auf „Default“ stellen (derzeit „Sliding“); die Brücke hebt die Wirkung auf, nötig ist die Einstellung nicht.

## Einheitlicher Seitenkopf (Version 0.14)

- [ ] Nach dem Theme-Update an alten Seiten prüfen (z. B. /newsletter/, /institut/impressum/, eine Seite unter /vergangene-veranstaltungen/): Kicker, Verlauf mit Punktfeld, Titel in Poppins.
- [ ] Einige Archivseiten haben den Seitentitel von Betheme abgeschaltet und eigene h1 im Inhalt (z. B. Offene Kommunen.NRW 2024); dort greift 2.12 nicht.
- [ ] Zuordnung der Kicker in `inc/seitenkopf.php` anpassen, sobald das Menü nach Tätigkeit live ist oder neue Hauptseiten entstehen.

## Fußbereich als Abschlusskarte (Version 0.13)

- [ ] Nach dem Theme-Update an oknrw.de prüfen: Karte am Seitenende, Betheme-Fuß ausgeblendet, Desktop und Handy, Cookie-Banner überdeckt nichts Wichtiges.
- [ ] Lizenzhinweis für die Grundzeile vom Vorstand bestätigen lassen; dann über den Filter `oknrw_fuss_lizenz` setzen.
- [ ] Mint-Fassung des Leitlogos erstellen (Entscheidung 4); bis dahin steht das Logo auf einem weißen Feld.
- [ ] Der Kopf zeigt noch das Logo aus den Betheme-Optionen (Logo.svg von 2022, dünne Schrift), der Fuß das Leitlogo (Entscheidung 1). Für ein einheitliches Bild das Logo in Betheme ersetzen, sobald eine Vektorfassung des Leitlogos vorliegt.
- [ ] Seiten in anderen Sprachen (WPML) behalten den Betheme-Fuß; bei Bedarf eigene Spalten über `oknrw_fuss_spalten` je Sprache.
- [ ] Die Betheme-Widgets im Fußbereich (Menüs footer-1 und footer-2, Bild ITZ) werden in der Standardsprache nicht mehr gezeigt; erst entfernen, wenn die Abschlusskarte live geprüft ist.
- [ ] „Wissensarchiv“ erscheint in der Spalte Projekte automatisch, sobald /wissensarchiv/ veröffentlicht ist.

## Wissensarchiv und Artworks (Version 0.12.2)

- [ ] `examples/startseite.html` und `examples/themen.html` zeigen noch die große Tabelle beziehungsweise die Feldverläufe; an die Entwürfe angleichen (Teaser „Zum Wissensarchiv“, Entscheidung 71) und `examples/wissensarchiv.html` anlegen.
- [ ] Seite „Wissensarchiv“ (Entwurf 7070): Ort der älteren Protokolle ergänzen, SEO-Felder setzen, veröffentlichen; erst dann führen die Teaser auf /wissensarchiv/.

## Ein Dunkelgrün (Version 0.20, Entscheidung 87)

- Beitragsbilder der Blogbeiträge sind fertige Bilddateien mit dem hellen Grün (gruen-500). Sie ändern sich erst, wenn sie neu erzeugt werden.
- Die Sessionboard-Snippets in `wordpress/sessionboard/` setzen eigene Farben (`--ok-green` #3AAA35, dunkle Buttonschrift). Für ein einheitliches Grün müssen sie angepasst und auf der Website neu eingesetzt werden.

## Jahresliste (Version 0.21, Entscheidung 88)

- [ ] Nach dem Theme-Update `[ok_veranstaltungen]` an der echten Vorschau prüfen: Shortcode-Ausgabe, Listenpunkte und Abstände in BeBuilder, geöffnete Beiträge, Handy.
- [ ] `sessions` in `daten/veranstaltungen.json` ergänzen, sobald die Sessionpläne auf oknrw.de stehen (bisher ohne Ziel: 2014 bis 2016, 2018, 2019, 2022 bis 2024 und die Konferenz 2018).
- [ ] `rueckblende` für 2026 ergänzen, sobald der Rückblick veröffentlicht ist.
- [ ] Rückverweis von Rückblenden und Beiträgen auf ihre Veranstaltung aus derselben Datei ausgeben.

## Suche (Version 0.23, Entscheidung 90)

- [ ] Nach dem Theme-Update an oknrw.de prüfen: Zahlen der Filter, Textstellen von BeBuilder-Seiten (Aufbau `mfn-page-items`, ab 0.23.2), interne Seiten nicht in den Ergebnissen und mit noindex, Lupe auf Desktop und Handy.
- [ ] `[ok_suche]` in den Seitenkopf der Seite „Wissensarchiv“ einsetzen.
- [ ] Der schwebende Kopf (Entscheidung 69) startete mit LiteSpeed nicht, weil das Skript vor `oknrw.js` lief; ab 0.23 behoben, live prüfen.

## Zwischenspeicher und Kacheln (Version 0.23.1, Entscheidung 91)

- [ ] Geprüft am 24.12.2026 an oknrw.de mit den Regeln aus 0.23.1: Bei 768 px bleibt der Text in den Dreier-Kacheln von Open Government, Themen und Startseite in der Kachel, bei 1.024 px auch auf Institut. Nach dem Theme-Update live gegenprüfen.
- [ ] Ab 0.23.2 blendet das Theme den leeren Link `<a rel="me">` zum Mastodon-Konto aus (Link ohne Namen für Screenreader). Sauberer: in den Betheme-Optionen durch `<link rel="me" href="…">` ersetzen.

- [ ] Nach dem Theme-Update an oknrw.de prüfen: Seiten antworten mit `Cache-Control: no-cache, must-revalidate, max-age=0`, auch wenn sie aus dem LiteSpeed-Cache kommen (vorher LiteSpeed-Cache leeren).
- [ ] Die Frist von 30 Tagen für HTML stammt vermutlich aus der `.htaccess` oder vom Hoster; dort für `text/html` entfernen, dann kann `inc/zwischenspeicher.php` entfallen.
- [ ] Institut, Bereich „Arbeitsfelder“: Bei 1.000 bis 1.239 px stehen vier Kacheln von je rund 210 px nebeneinander. Die Silbentrennung hält den Text in der Kachel; ruhiger wären dort zwei Spalten (Einstellung „Laptop“ im BeBuilder).
