# Sessionboards OKNRW-Barcamp

HTML-Snippets für einen WordPress-Block „Individuelles HTML“. Jede Datei enthält Markup, CSS und Skript; keine weiteren Dateien nötig.

| Datei | Inhalt |
|---|---|
| `barcamp-2025-notizen.html` | Notizen aller Sessions 2025: 6 Tracks × 4 Runden, Suche, „nur mit Notizen“, Detailfenster |
| `barcamp-2026-sessionboard.html` | Sessionboard 2026 mit Hashtag-Filter |
| `barcamp-2024-sessionboard.html` | Sessionboard 2024, erzeugt aus `daten/` (nicht von Hand bearbeiten) |
| `barcamp-2023-sessionboard.html` | Sessionboard 2023, erzeugt aus `daten/` (nicht von Hand bearbeiten) |
| `barcamp-2022-sessionboard.html` | Sessionboard 2022, erzeugt aus `daten/` (nicht von Hand bearbeiten) |
| `barcamp-2021-sessionboard.html` | Sessionboard 2021 (online), erzeugt aus `daten/` (nicht von Hand bearbeiten) |
| `sessionboard-bauen.mjs` | Baut ein Board aus `daten/barcamp-JJJJ.json` nach dem Muster von 2026 |

Einfügen: Datei über „Raw“ öffnen, alles markieren (Strg+A), kopieren und im Block einfügen.

Hinweise
- Die Skripte enthalten keine Backslashes, weil WordPress sie beim Speichern entfernen kann.
- Das Board 2025 hat die ID `oksp25`, das Board 2026 die ID `oksp`; beide können auf einer Seite stehen.
- Daten 2025: aus der Seite „Rückblende OKNRW-Barcamp 2025“ (Stand 2026-11-25). Keine Uhrzeiten, Räume und Hashtags vorhanden; Sessiongebende nur, wo die Notizen sie nennen.
- Daten 2024: Karten und Räume vom Foto des Sessionboards, abgeglichen mit dem Zeitplan auf barcamps.eu; Mitschriften aus den Pads auf barcamps.eu (Stand 2026-12-23). Die Nummern der Sessions 2024 sind nachträglich vergeben, auf dem Board standen keine. ID `oksp24`.
- Daten 2023: Karten und Räume vom Foto des Sessionboards; Mitschriften aus dem gemeinsamen Pad und dem Rückblick auf oknrw.de. ID `oksp23`. Im Pad sind in A203 (11:00) zwei und in A206 (ab 11:00) drei Karten zu je einer gemeinsamen Session zusammengefasst; so stehen sie auch im Board. Dass A206 bis 12:50 ging, ist aus den Aufnahmezeiten der Fotos im Rückblick geschlossen.
- Daten 2022: Zeiten, Räume und Sessiongebende aus dem Zeitplan auf barcamps.eu; Mitschriften aus den Pads dort (Stand 2026-12-24). Hashtags sind für 2022 nicht überliefert, deshalb fehlt der Hashtag-Filter. ID `oksp22`.
- Daten 2021 (virtuelles Barcamp am 20. November): Tracks, Zeiten, Titel und Sessiongebende aus dem Programmablauf auf oknrw.de; Mitschriften aus dem Archiv der Pads. Tracks stehen an der Stelle der Räume. Hashtags sind nicht überliefert. ID `oksp21`.
- Endzeiten nach dem veröffentlichten Programm: 2022 bis 2024 Sessions zu 50 Minuten, 2021 zu 45 Minuten.
- Mitschriften 2021 bis 2024: Etherpad-Begrüßung, Namen von Teilnehmenden und persönliche Kontaktdaten sind entfernt; die Stellen tragen in der Regel einen Vermerk in eckigen Klammern. Namen von Sessiongebenden bleiben.

Board neu bauen: `node wordpress/sessionboard/sessionboard-bauen.mjs 2024` (Jahr anpassen)
