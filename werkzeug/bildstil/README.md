# Bildstil

Werkzeuge für die Bildsprache ab Version 0.4 (Entscheidungen 42 und 43). Python 3 mit `numpy`, `scipy` und `Pillow`:

```bash
pip install numpy scipy pillow
```

## Fotos in Punktfassung (Variante A)

`punktfoto.py` setzt ein Foto in feines, gewichtetes Voronoi-Stippling um (Lloyd-Verfahren), Punkte in `gruen-700` auf Weiß.

```bash
python3 werkzeug/bildstil/punktfoto.py quelle.jpg ziel.webp 2200 1650 1100 0.08 0.9
#                                     Quelle     Ziel      Breite Höhe CSS-Breite Dichte Radius
```

- Breite und Höhe der Ausgabe: doppelte Anzeigegröße. CSS-Breite: Breite, in der das Bild auf der Seite erscheint.
- Dichte rund 0,08 Punkte je CSS-Pixel², Punktradius 0,85 bis 0,9 CSS-Pixel. Helle Motive in `punktfoto()` mit `gamma=0.8` und `power=2.0` aufhellen.
- Ausgabe als WebP. Kein Text im Bild; Alternativtext, Bildnachweis und Einwilligung gelten wie bei jedem Foto.
- Fotos von Menschen gehören nicht in dieses öffentliche Repository.

## Flache Grafiken

`grafik.py` erzeugt die reduzierten Grafiken in `assets/grafiken/` (Anliegen, Grundsätze, ab 0.6 die acht Themenfelder `feld-<Anker>.svg`, ab 0.7 `institut.svg`): schwarze Konturen, Grün und Weiß, durchsichtiger Hintergrund, höchstens ein Knoten mit roter Kontur.

```bash
python3 werkzeug/bildstil/grafik.py assets/grafiken
```

Neue Motive als eigene Funktion nach dem Muster von `anliegen_reduziert()` anlegen und die Grundformen (`knoten`, `person`, `rathaus`, `daten`, `karte`, `linien`, `punkt`) verwenden.
