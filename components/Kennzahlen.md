# Kennzahlen

Fasst den Verein in drei oder vier belegten Zahlen zusammen, jeweils mit einer kleinen Grafik.

- Zahl in Poppins 44 px (mobil 28 px) über einer 2 px Linie in `text-primary`, darunter ein kurzer Satz. Die Zahl steht immer als Text; die Grafik ist dekorativ (`aria-hidden`).
- Grafik in `text-success`, 44 px hoch: Punkte (`ok-kennzahl__grafik`, leere Punkte mit `is-leer`), Raster (`--raster`), Säulen (`--saeulen`, Höhe je Säule als `style="height:…%"`) oder Ring (SVG mit `ok-kennzahl__ring` und `--wert`).
- Nur Zahlen mit Quelle; keine geschätzten oder gerundeten Werte ohne Hinweis. Fehlende Werte als `[Zahl]`.
- Vier Spalten, unter 960 px zwei. Die Säulen wachsen beim Scrollen (Entscheidung 50); bei reduzierter Bewegung stehen sie.
- Als Liste (`ul`) ausgezeichnet; die Überschrift der Sektion darf unsichtbar sein (`ok-sr`).
- Nicht interaktiv; keine Zustände.

Tokens: `text-primary`, `text-success`, `border-subtle`, `font-headline`, `space-1`, `space-4`, `space-8`.

Klassen: `ok-kennzahlen`, `ok-kennzahl`, `ok-kennzahl__grafik` plus `--raster` | `--saeulen`, `is-leer`, `ok-kennzahl__ring`, `ok-kennzahl__ring--wert`.
