# Grafik

Ergänzt eine Sektion um eine flache, stark reduzierte Grafik, die das Thema in wenigen Formen zeigt.

- Stil der Beitragsbilder, nicht deren Motiv: Kreise als Knoten mit 5 px schwarzer Kontur, Füllung Grün 700 oder Weiß (ab Entscheidung 87), schwarze Linien mit kleinen Knotenpunkten, Personen als schwarzes Symbol (Entscheidung 43).
- Durchsichtiger Hintergrund, keine Fläche, kein Rahmen. Höchstens ein Knoten mit roter Kontur; er zählt als Rotakzent.
- Keine Punktgrafiken und keine ovalen Hintergrundformen.
- Beschriftungen als Pillen (`ok-grafik__chip`) über der Grafik; Lage mit `--x` und `--y` in Prozent. Sie sind `aria-hidden`, weil der Alternativtext die Aussage vollständig enthält.
- Dateien in `assets/grafiken/`, erzeugt mit `werkzeug/bildstil/grafik.py`. Das Child-Theme liefert sie unter `assets/grafiken/` mit.
- Nicht interaktiv; keine Zustände.

Tokens: `bg-base`, `border-subtle`, `brand-gruen`, `radius-full`, `font-body`, `space-2`. In den SVG-Dateien: `neutral-900`, `gruen-700`, `neutral-0`, `rot-700`.

Klassen: `ok-grafik`, `ok-grafik__chip`.
