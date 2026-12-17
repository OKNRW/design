# Gedanke

Gliedert zwei bis vier kurze Grundgedanken untereinander, jeweils mit Titel und einem Satz.

- Oben eine 3 px Linie in `border-subtle`; beim Hover wächst darüber eine Linie in `brand-gruen` von links (320 ms).
- Titel als `h3` im Stil `h4`, darunter ein Absatz. Keine Links im Gedanken.
- Blendet beim Scrollen gestaffelt ein (`ok-reveal`).
- Bei reduzierter Bewegung erscheint die Linie ohne Übergang. Fokus, Fehler und Deaktiviert kommen nicht vor.

Tokens: `border-subtle`, `brand-gruen`, `dur-slow`, `ease`, `space-3`, `space-6`.

Klassen: `ok-gedanken`, `ok-gedanke`, `ok-gedanke__titel`, `ok-gedanke__text`.
