# Projektraster

Projekte als Bento-Raster: Kacheln unterschiedlicher Größe statt gleich großer Kästen.

- Vier Spalten; `ok-tile--xl` belegt 2 × 2 Felder (wichtigstes Projekt), `ok-tile--wide` 2 × 1, sonst 1 × 1. Mobil eine Spalte.
- Fläche `verlauf-kachel`, beim Hover `verlauf-kachel-hover`, Anheben um 4 px mit `shadow-hover`; das Icon dreht sich leicht, der Pfeil gleitet nach rechts oben. Spotlight (`ok-spot`) wie bei Karten.
- Auf den Verläufen steht nur `text-primary` (Dunkelmint verträgt kein Grün und kein Grau als Textfarbe). Daher ist „Zum …“ schwarz und unterstrichen.
- `ok-tile--dark` wird nicht mehr verwendet: keine schwarzen oder dunklen Kacheln (Entscheidung 47). Die Klasse bleibt bis Version 0.5 für bestehende Seiten erhalten. Abgeschlossene Projekte bekommen stattdessen eine Kennzeichnung im Kicker.
- Themenkacheln dürfen über der Zahl einen Anteilsbalken tragen (siehe Anteilsbalken).
- `ok-tile--weiss` für Kacheln auf einer Sektionsfläche: weiße Fläche, Symbol auf Mint; beim Hover bleibt die Fläche weiß.
- Zwischen 721 und 960 px stehen die Kacheln in zwei Spalten.
- Unter 720 px steht das Symbol neben dem Titel (44 px), damit eine Reihe von Kacheln mobil kompakt bleibt.
- Die ganze Kachel ist ein Link. Externe Ziele mit Pfeil nach rechts oben.

Klassen: `ok-bento`, `ok-tile` plus `--xl` | `--wide` | `--weiss` (`--dark` veraltet), `ok-tile__icon`, `__kicker`, `__title`, `__text`, `__more`.
