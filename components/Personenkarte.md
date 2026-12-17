# Personenkarte

Stellt Menschen aus Vorstand und Team mit Foto, Name, Rolle und Kontaktwegen vor.

- Foto quadratisch mit `radius-lg`, hell in Graustufen wie das Gruppenfoto im Bildband (Entscheidung 58), beim Zeigen Zoom auf 104 %. Ohne Foto steht `ok-foto__platzhalter` im Rahmen.
- Name in Poppins 600, 22 px, als Überschrift der nächsten Stufe (unter einer `h2` also `h3`); Rolle 14 px in `text-secondary`.
- Kontaktwege als runde Symbol-Buttons (`ok-btn ok-btn--icon`, 48 px) mit Lucide-Symbolen `mail`, `linkedin`, `globe`. Jeder Link braucht ein `aria-label` mit Namen, etwa „E-Mail an [Name]“. Hover dunkelmint, Fokus 2 px mit Abstand.
- Raster `ok-personen` als Liste: alle Karten einer Gruppe in einer Reihe, solange jede mindestens 148 px breit bleibt; sonst umbrechen, mobil zwei nebeneinander. Für eine Reihe mit wenigen Personen die Breite der Liste begrenzen.
- Alternativtext des Fotos leer lassen, weil der Name direkt darunter steht. Fotos nur mit Einwilligung; in diesem öffentlichen Repository keine Fotos von Menschen, nur Platzhalter.
- In BeBuilder: Element „Our Team“ (Stil vertikal) mit der Klasse `ok-bb-person`, siehe `docs/bebuilder.md`.

Tokens: `bg-mint`, `bg-subtle`, `text-primary`, `text-secondary`, `border-focus`, `font-headline`, `font-size-klein`, `radius-lg`, `radius-full`, `space-1` bis `space-8`, `dur-slow`, `ease`.

Klassen: `ok-personen`, `ok-person`, `ok-person__foto`, `ok-person__name`, `ok-person__rolle`, `ok-person__links` (mit `ok-btn ok-btn--icon`).
