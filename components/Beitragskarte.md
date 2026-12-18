# Beitragskarte

Vorschau auf einen Blogbeitrag in Listen und auf der Startseite.

- Die ganze Karte ist klickbar (Link im Titel, Fläche über `::after`); nur ein Link je Karte.
- Reihenfolge: Bild, Kategorie und Datum, Titel (`h4`), Anreißer (2–3 Zeilen), „Weiterlesen“.
- Bild 16:9, kontrastreiche Illustration; Fotos nur dokumentarisch. Ohne Bild entfällt die Fläche.
- Hover: Karte hebt sich um 4 px mit `shadow-hover`, das Bild zoomt auf 104 %, unter dem Titel wächst ein grüner Balken von links, der Pfeil gleitet. Fokus: 2 px `border-focus` um die Karte. Ohne Bewegung bei `prefers-reduced-motion`.
- Ecken `radius-lg` (12 px).
- Spotlight (`ok-spot`): ein weicher grüner Lichtfleck folgt dem Zeiger; Position setzt `oknrw.js`.
- Scroll-Einblendung (`ok-reveal`): Karten blenden beim Scrollen gestaffelt ein (CSS, ohne JavaScript; Browser ohne Unterstützung zeigen sie sofort).
- Karte immer `bg-base`, auch auf Mint-Sektionen.

In BeBuilder (ab 0.9): Wrap mit der Klasse `ok-bb-karte`; darin Image (`ok-bb-foto`), Column `ok-bb-meta`, Heading und eine Column mit genau einem Pfeil-Link, der die ganze Karte klickbar macht.

Querkarte (ab 0.11, Entscheidung 68): `ok-card--quer` stellt den neuesten Beitrag über die volle Breite, Bild links (7 Teile), Text rechts (5 Teile), Titel eine Stufe größer (`h3`). Unter 768 px wie eine normale Karte. Darunter folgen die übrigen Beiträge im `ok-grid`. In BeBuilder: Element Blog mit den Klassen `ok-bb-beitraege ok-bb-beitraege--hervor` (Stil Grid); die Brücke macht den ersten Beitrag zur Querkarte, blendet „mehr“ aus und macht die ganze Karte klickbar.

Klassen: `ok-card`, `ok-card--quer`, `ok-card__media`, `__body`, `__meta`, `__title`, `__text`, `__foot`.
