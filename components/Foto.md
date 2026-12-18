# Foto

Zeigt Menschen und Situationen aus der Arbeit des Vereins in einer einheitlichen, ruhigen Bildbehandlung.

- Standard ist die Punktfassung (`ok-foto--punkt`, Variante A): feines gewichtetes Stippling in `gruen-700` auf Weiß, erzeugt mit `werkzeug/bildstil/punktfoto.py` (Entscheidung 42). Ausgabe in doppelter Anzeigegröße als WebP.
- Fotos ohne Punktfassung bekommen per CSS die Grundbehandlung: entsättigt, leicht aufgehellt, mit einem Schleier in `mint-300`.
- `ok-foto--artwork` (ab 0.12.2, Entscheidung 70): das Artwork (Keyvisual) eines Barcamps, etwa in Veranstaltungskarten. Originalfarben, ohne Filter und ohne Mint-Schleier. Nur für Artworks, nie für Fotos von Menschen.
- `ok-foto--band`: ein Gruppenfoto über die volle Breite, hell in Schwarz-Weiß, ohne Grünstich. Höchstens ein Band je Seite. Das Band ist das einzige Foto auf Seiten, das nicht im Punktstil erscheint (Entscheidung 82); seit 0.17.2 heller (`brightness(1.32) contrast(.82)`). Die Punktfassung aus 0.17.1 (`ok-foto--band ok-foto--punkt`) ist nicht mehr vorgesehen.
- Kein Text im Bild. Beschriftung als `figcaption` auf weißem Schild unten links, mit `ok-foto--oben` oben links.
- Alternativtext beschreibt, was zu sehen ist. Fotos von Menschen nur mit Einwilligung und mit Bildnachweis; im öffentlichen Repository stehen deshalb nur Platzhalter.
- Ecken `radius-lg`, das Band eckig. Hover: Bild zoomt langsam auf 104 %, ohne Bewegung bei reduzierter Bewegung.
- Fehler und Deaktiviert kommen nicht vor.

Tokens: `bg-mint`, `bg-base`, `mint-300`, `mint-100`, `border-subtle`, `text-primary`, `text-secondary`, `radius-lg`, `radius-base`, `dur-slow`, `ease`, `space-1`, `space-3`, `space-4`.

Klassen: `ok-foto`, `ok-foto--punkt`, `ok-foto--artwork`, `ok-foto--band`, `ok-foto--oben`, `ok-foto__platzhalter`.
