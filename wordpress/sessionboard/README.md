# Sessionboards OKNRW-Barcamp

HTML-Snippets für einen WordPress-Block „Individuelles HTML“. Jede Datei enthält Markup, CSS und Skript; keine weiteren Dateien nötig.

| Datei | Inhalt |
|---|---|
| `barcamp-2026-sessionboard.html` | Sessionboard 2026 mit Hashtag-Filter; Vorlage für alle erzeugten Boards |
| `barcamp-2025-sessionboard.html` | Sessionboard 2025, erzeugt aus `daten/` (nicht von Hand bearbeiten) |
| `barcamp-2025-notizen.html` | Ältere Fassung 2025 ohne Uhrzeiten, Räume und Hashtags; ersetzt durch das Sessionboard 2025 |
| `barcamp-2024-sessionboard.html` | Sessionboard 2024, erzeugt aus `daten/` (nicht von Hand bearbeiten) |
| `barcamp-2023-sessionboard.html` | Sessionboard 2023, erzeugt aus `daten/` (nicht von Hand bearbeiten) |
| `barcamp-2022-sessionboard.html` | Sessionboard 2022, erzeugt aus `daten/` (nicht von Hand bearbeiten) |
| `barcamp-2021-sessionboard.html` | Sessionboard 2021 (online), erzeugt aus `daten/` (nicht von Hand bearbeiten) |
| `barcamp-2021-opendataday-sessionboard.html` | Sessionboard Open Data Day am 6. März 2021 (online), erzeugt aus `daten/` |
| `barcamp-2020-sessionboard.html` | Sessionboard 2020 (online), erzeugt aus `daten/` |
| `barcamp-2019-sessionboard.html` | Sessionboard 2019, zwei Tage, erzeugt aus `daten/` |
| `barcamp-2018-sessionboard.html` | Sessionboard 2018, zwei Tage, erzeugt aus `daten/` |
| `barcamp-2018-kogk-sessionboard.html` | Sessionboard der Kommunalen Open Government Konferenz 2018 (KOGK), erzeugt aus `daten/` |
| `barcamp-2017-sessionboard.html` | Sessionboard 2017, zwei Tage, erzeugt aus `daten/` |
| `barcamp-2016-sessionboard.html` | Sessionboard 2016, zwei Tage, erzeugt aus `daten/` |
| `barcamp-2015-sessionboard.html` | Sessionboard 2015, zwei Tage, erzeugt aus `daten/` |
| `barcamp-2014-sessionboard.html` | Sessionübersicht 2014 ohne Zeitplan, erzeugt aus `daten/` |
| `barcamp-2013-sessionboard.html` | Sessionboard 2013, erzeugt aus `daten/` |
| `sessionboard-bauen.mjs` | Baut ein Board aus `daten/barcamp-SCHLUESSEL.json` nach dem Muster von 2026 |

Auf oknrw.de steht jedes Board auf einer eigenen Unterseite `sessionplan` der jeweiligen Veranstaltung. Aufbau und Adressen: `inhalte/seiten/bauplan-sessionplaene-0.25.md` im Repository oknrw-website.

Einfügen von Hand: Datei über „Raw“ öffnen, alles markieren (Strg+A), kopieren und im Block einfügen.

Hinweise
- Die Skripte enthalten keine Backslashes, weil WordPress sie beim Speichern entfernen kann.
- Eckige Klammern in den Texten stehen als `&#91;`, damit WordPress Stellen wie `[table]` nicht als Shortcode liest.
- Ab 1000 px Breite zeigen die Boards das Raster, ab fünf Spalten ab 1240 px, darunter die Liste. Das gilt auch beim Drehen eines Tablets.
- Jedes Board hat eine eigene ID (`oksp` für 2026, sonst `oksp` mit Jahr, zum Beispiel `oksp24`; dazu `oksp21odd` und `oksp18kogk`). Verschiedene Boards können auf einer Seite stehen. Ausnahme: `barcamp-2025-notizen.html` und `barcamp-2025-sessionboard.html` tragen beide `oksp25` und dürfen nicht zusammen eingesetzt werden.
- Daten 2025: Zeiten, Räume, Karten und Hashtags vom Foto des Sessionboards; Mitschriften aus der Seite „Rückblende OKNRW-Barcamp 2025“ (Stand 2026-11-25). Auf dem Foto sind 11:00 und 12:00 Uhr zu 11:15 und 12:15 Uhr überschrieben. Zwei Hashtags (Sessions 1 und 2) sind nicht lesbar und fehlen.
- Daten 2024: Karten und Räume vom Foto des Sessionboards, abgeglichen mit dem Zeitplan auf barcamps.eu; Mitschriften aus den Pads auf barcamps.eu (Stand 2026-12-23). Die Nummern der Sessions 2024 sind nachträglich vergeben, auf dem Board standen keine. ID `oksp24`.
- 2024, Session 8: Die Namen folgen dem Rückblick auf oknrw.de, auf der Karte stand „Jan + Clara“.
- Daten 2023: Karten und Räume vom Foto des Sessionboards; Mitschriften aus dem gemeinsamen Pad und dem Rückblick auf oknrw.de. ID `oksp23`. Im Pad sind in A203 (11:00) zwei und in A206 (ab 11:00) drei Karten zu je einer gemeinsamen Session zusammengefasst; so stehen sie auch im Board. Dass A206 bis 12:50 ging, ist aus den Aufnahmezeiten der Fotos im Rückblick geschlossen.
- Daten 2022: Zeiten, Räume und Sessiongebende aus dem Zeitplan auf barcamps.eu; Mitschriften aus den Pads dort (Stand 2026-12-24). Hashtags sind für 2022 nicht überliefert, deshalb fehlt der Hashtag-Filter. ID `oksp22`.
- Daten 2021 (virtuelles Barcamp am 20. November): Tracks, Zeiten, Titel und Sessiongebende aus dem Programmablauf auf oknrw.de; Mitschriften aus dem Archiv der Pads. Tracks stehen an der Stelle der Räume. Hashtags sind nicht überliefert. ID `oksp21`.
- Daten Open Data Day 2021 und 2020: Tracks, Zeiten, Titel und Sessiongebende aus dem jeweiligen Programmablauf, Mitschriften aus dem Archiv der Pads.
- Daten 2019, 2018, KOGK 2018 und 2017: Zeiten, Räume und Sessiongebende aus den Zeitplänen auf barcamps.eu, Mitschriften aus den Pads. Hashtags sind nur für 2019 überliefert. Ergänzte Sessiongebende laut Mitschrift: 2019 Session 14; 2017 Sessions 9, 29 und 31. „Creative NRW“ steht 2017 im Zeitplan zweimal (12:00 und 12:45 Uhr).
- Daten 2016 und 2015: Zeitpläne und Mitschriften aus dem Archiv. Ergänzte Sessiongebende laut Mitschrift: 2016 Sessions 2, 7 und 12. Die Abschlusssession 2015 steht im Planungspad am Sonntag um 16:00 Uhr. Ihr Text kündigt den Refugee-Hackathon vom Sonntag für „morgen“ an, deshalb steht sie im Board am Samstag; 17:00 Uhr ist erschlossen.
- Daten 2014: Titel und Mitschriften aus dem Archiv. Zeiten und Räume sind nicht überliefert, deshalb eine Kartenübersicht ohne Raster. Ein Arbeitspad zu Wahlprüfsteinen und ein doppeltes Pad sind nicht aufgenommen.
- Daten 2013: Räume A bis D, Zeiten und Titel aus der Sessionliste im Archiv, Mitschriften aus den Pads.
- Nicht nachgebildet: Barcamps 2011 und 2012 sowie der Open Data Day 2022. Im Archiv gibt es dazu keine Sessionliste.
- Endzeiten stehen nur, wo die Quelle sie nennt oder das veröffentlichte Programm sie festlegt (2022 bis 2024: 50 Minuten, 2021: 45 Minuten). Sonst zeigt das Board nur den Beginn.
- Titel stehen im Wortlaut der Quelle; nur eindeutige Tippfehler sind berichtigt.
- Mitschriften bis 2025: Namen stehen wie in den Pads (Entscheidung von Damian Paderta, 2026-12-24). Etherpad-Begrüßung und private Kontaktdaten sind entfernt: E-Mail-Adressen, Telefonnummern, Profile und eigene Webseiten, dazu eine Kontaktliste mit Medienleuten in 2016, Session 15. Diese Stellen tragen in der Regel einen Vermerk in eckigen Klammern. Zwei Fediverse-Adressen auf den Karten (2023 Session 3, 2024 Session 1) sind auf den Namen gekürzt.

Board neu bauen: `node wordpress/sessionboard/sessionboard-bauen.mjs 2024`. Der Schlüssel ist das Jahr, bei weiteren Veranstaltungen mit Zusatz: `2018-kogk`, `2021-opendataday`.

Aufbau der Daten (`daten/barcamp-SCHLUESSEL.json`)
- Ein Tag: `spalten` mit Räumen oder Tracks, je Session `zeit` und `spalte` (ab 1).
- Mehrere Tage: `tage` mit `titel`, `zusatz` und `spalten`, je Session zusätzlich `tag`.
- Ohne Zeitplan: weder `spalten` noch `tage`; die Karten stehen in der Reihenfolge der Liste.
- `plenum: true` setzt eine Session über alle Spalten.
- `notizen` nennt die Textdatei mit der Mitschrift unter `daten/`.
- `trennungen.txt` nennt Trennstellen für Wörter ab neun Buchstaben in Titeln, Untertiteln und Hashtags (`|` als Trennstelle). Fehlt ein Wort, meldet der Generator es beim Bauen.
