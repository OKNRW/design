# Jahresliste

Führt je Veranstaltung mit gleich benannten Verweisen zu Veranstaltungsseite, Sessions, Rückblende, Sammelband und Beiträgen.

- Geordnete Liste (`ol`), jüngste Veranstaltung zuerst. Je Zeile: Jahr (Poppins 28 px), Motto als `h3` (22 px), darunter Art, Datum und Ort in `ok-small`.
- Das Motto führt immer zur Veranstaltungsseite. Gibt es keine, bleibt es ohne Link.
- Verweise in fester Reihenfolge: Sessions, Rückblende, Sammelband, Beiträge. Fehlende Ziele entfallen und werden nie durch ein anderes ersetzt.
- „Beiträge“ ist ein natives `details` mit der Zahl der Beiträge und öffnet die Titelliste ohne JavaScript. Einladungen gehören nicht hinein.
- Gleichlautende Links tragen einen Zusatz in `ok-sr`, z. B. „Rückblende, Barcamp 2024“.
- Unter 960 px stehen die Verweise unter dem Motto, unter 720 px steht das Jahr darüber. Klickflächen sind 48 px hoch.
- Keine Zahlen zu Sessions, solange Protokollzählung und Sessionpläne voneinander abweichen.
- Shortcode `[ok_veranstaltungen]` mit `von` und `bis` (Jahre eingrenzen). Daten: `wordpress/oknrw-child/daten/veranstaltungen.json`; Prüfung mit `npm run check`, mit Netzabruf `npm run check:online`.
- Für Mottos ohne weitere Verweise (Startseite) bleibt die [Chronik](Chronik.md).

Tokens: `text-link`, `text-secondary`, `border-subtle`, `border-focus`, `font-headline`, `ziel-min`, `dur-base`, `ease`, `space-1` bis `space-8`.

Klassen: `ok-jahresliste`, `ok-jahresliste__zeile`, `ok-jahresliste__jahr`, `ok-jahresliste__motto`, `ok-jahresliste__meta`, `ok-jahresliste__verweise`, `ok-jahresliste__beitraege`.
