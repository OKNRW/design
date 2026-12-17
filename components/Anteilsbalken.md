# Anteilsbalken

Zeigt in einer Kachel, welchen Anteil ein Thema an einer Gesamtzahl hat.

- 6 px hoch, Grund `bg-base`, Wert in `text-success`, Ecken `radius-full`. Steht direkt über der Zahl (`ok-tile__kicker`, z. B. „116 von 349 Gesprächsrunden“); die Zahl ist immer als Text da, der Balken ist `aria-hidden`.
- Breite als `style="width:…%"` am inneren `i`; kleinste sichtbare Breite 2 %.
- Alle Balken einer Gruppe beziehen sich auf dieselbe Gesamtzahl.
- Wächst beim Scrollen von links (Entscheidung 50); bei reduzierter Bewegung steht er.
- Hover und Fokus gehören zur Kachel (siehe Projektraster).

Tokens: `bg-base`, `text-success`, `radius-full`.

Klassen: `ok-anteil` (mit innerem `i`).
