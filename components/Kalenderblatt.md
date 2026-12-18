# Kalenderblatt

Kündigt einen festen Termin als Grafik an, bevor alle Angaben feststehen, etwa die Anmeldung.

- Kalenderblatt (`ok-kalender`) mit großer Tageszahl, Monat, Wochentag und Monatsraster; der Tag als roter Kreis mit weißer Zahl (6,2:1, Rotakzent). Die Grafik ist `aria-hidden`, das Datum steht immer zusätzlich im Text daneben.
- Die Tageszahl (96 px, mobil 72 px) ist Teil der Grafik, keine Schriftstufe (Entscheidung 51).
- Notiz (`ok-notiz`) unten links über dem Blatt (`ok-collage`), Fläche `mint-100`, für „Save the Date“. Notizkästen nur hier, nicht als Dekoration in anderen Sektionen.
- Daneben „Termin speichern“ als sekundärer Button mit einer Kalenderdatei (`.ics`, ganztägig, Titel, Ort sobald bekannt) und einem Satz zum Format. Primäraktion ist die Anmeldung, sobald es sie gibt.
- Notiz beim Hover: hebt sich um 4 px mit `shadow-hover`; ohne Bewegung bei reduzierter Bewegung. Fehler und Deaktiviert kommen nicht vor.

Tokens: `bg-base`, `border-subtle`, `mint-100`, `mint-300`, `text-secondary`, `text-highlight`, `text-on-dark`, `brand-gruen`, `shadow-hover`, `lift-card`, `font-headline`, `radius-lg`, `radius-base`, `radius-full`, `space-1` bis `space-8`.

Klassen: `ok-collage`, `ok-kalender`, `ok-kalender__tag`, `ok-kalender__zahl`, `ok-kalender__monat` (`is-tag`), `ok-notiz`, `ok-notiz__kicker`, `ok-notiz__titel`.
