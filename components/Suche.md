# Suche

Findet Beiträge und Seiten der Website: Suchfeld, Suchleiste im Kopf, Filter und Trefferliste.

- Suchfeld: Label immer sichtbar, Platzhalter nur als Beispiel, Primärbutton „Suchen“ mit Lupe. Bis 720 px zeigt der Button nur die Lupe; der Text bleibt für Screenreader erhalten.
- Suchleiste: weiße Karte unter der Kopf-Karte, geöffnet über die Lupe (`aria-expanded`, `aria-controls`). Beim Öffnen steht der Fokus im Feld; Escape oder ein Klick daneben schließt sie, nach Escape steht der Fokus wieder auf der Lupe. Ohne JavaScript führt die Lupe zur Suchseite.
- Filter: „Alle“, „Beiträge“, „Seiten“ mit Zahl der Treffer. Die Auswahl ist an Mint, dem 2 px starken Rahmen und `aria-current` zu erkennen.
- Treffer: Art als Badge, bei Beiträgen das Datum, Titel in 22 px, Textstelle mit markiertem Suchwort (`mark`: Mint und fett). Der ganze Eintrag ist klickbar; Hover unterstreicht den Titel grün.
- Seitenzahlen: Klickflächen 48 px, aktuelle Seite wie der gewählte Filter.
- Ohne Treffer: sagen, was nicht gefunden wurde, zwei Hinweise und vier Wege weiter. Fehler und Deaktiviert kommen nicht vor.

Klassen: `ok-suchfeld`, `ok-suchleiste`, `ok-filter`, `ok-treffer`, `ok-treffer__meta`, `ok-treffer__titel`, `ok-treffer__text`, `ok-seiten`, `ok-suche-leer`; dazu `ok-field`, `ok-label`, `ok-input`, `ok-btn`, `ok-badge`.

Tokens: `bg-base`, `bg-mint`, `bg-subtle`, `border-subtle`, `border-control`, `border-focus`, `action-primary`, `brand-gruen`, `text-primary`, `text-secondary`, `radius-base`, `radius-lg`, `radius-full`, `shadow-menu`, `ziel-min`, `breite-text`, `space-2` bis `space-8`.
