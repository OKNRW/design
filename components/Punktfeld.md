# Punktfeld

Gibt Hero, Flächen und dem Seitenabschluss eine ruhige, organische Textur aus gestreuten Punkten.

- `ok-punktfeld`: Punkte in `mint-300` (`muster/punktfeld-mint.svg`), für Hero und Abschluss.
- `ok-punktfeld--weiss`: leichte weiße Punkte (`muster/punktfeld-weiss.svg`), nur auf Mint-Flächen; auf Weiß unsichtbar.
- `ok-punktfeld--links` spiegelt das Feld, wenn der Inhalt rechts steht.
- An allen vier Kanten blendet eine Maske das Feld aus, damit Punkte rund bleiben und im Hintergrund auslaufen (Entscheidung 101); im Abschluss läuft es unten schon ab 45 % der Höhe aus.
- Höchstens drei Punktfelder je Seite (Entscheidung 46). Immer `aria-hidden="true"` und als erstes Kind der Sektion; der Inhalt liegt in `ok-section__inner` darüber.
- Punktgrafiken, Punktporträts und ovale Hintergrundformen sind keine Punktfelder und nicht zulässig (Entscheidung 43).
- Die Dateien liegen in `muster/`; das Child-Theme kopiert sie nach `assets/muster/`. Der Pfad in der CSS (`../muster/`) gilt für `dist/` und das Theme.
- Unter 960 px wird das Feld kleiner und rückt an den Rand. Nicht interaktiv; keine Zustände.

Tokens: `mint-300` (in der SVG-Datei), `bg-base`.

Klassen: `ok-punktfeld`, `ok-punktfeld--weiss`, `ok-punktfeld--links`.
