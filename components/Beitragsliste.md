# Beitragsliste

Zeigt die neuesten Beiträge und Stellungnahmen: einen Hauptbeitrag groß, drei weitere als Liste.

- Links der Hauptbeitrag als Beitragskarte mit Titel in 28 px, rechts eine Liste mit Bild (16:9, 168 px breit, mobil 112 px), Kategorie, Datum und Titel.
- Der ganze Eintrag ist klickbar; der Link liegt im Titel, die Fläche über `::after`. Hover und Fokus: unter dem Titel wächst ein grüner Balken; Fokus zusätzlich 2 px `border-focus`.
- Kategorie als Badge („Beitrag“, „Meldung“, „Stellungnahme“), Datum ausgeschrieben.
- Beitragsbilder mit Alternativtext; im öffentlichen Repository stehen Platzhalter.
- Unter 960 px untereinander. Fehler und Deaktiviert kommen nicht vor.

Tokens: `border-subtle`, `border-focus`, `brand-gruen`, `text-primary`, `font-headline`, `radius-base`, `dur-slow`, `ease`, `space-2` bis `space-8`.

Klassen: `ok-beitraege`, `ok-beitraege__liste`, `ok-beitraege__eintrag`, `ok-beitraege__titel` (Hauptbeitrag mit `ok-card`).
