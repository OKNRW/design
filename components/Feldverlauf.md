# Feldverlauf

Zeigt für ein Themenfeld, welcher Anteil der Gesprächsrunden je Barcamp-Jahr dazu gehörte, als Säulen von 2013 bis 2026.

- Oben die Zahl der Runden des Felds (Poppins 44 px über einer 2 px Linie) mit „von 349 Gesprächsrunden“. Darunter die Säulen, darunter ein Satz mit dem höchsten Anteil und der Fallzahl dieses Jahres.
- Alle Felder nutzen dieselbe Skala (höchster Anteil aller Felder, auf 10 aufgerundet, derzeit 70 Prozent), damit sich die Felder vergleichen lassen. Die Skala steht oben links.
- Säulen in `text-success`, 4 px gerundet am Kopf, 3 px Abstand; Nullwerte als 2 px hohe Linie in `border-subtle`. Nur der höchste Wert ist direkt beschriftet.
- Beim Zeigen färbt sich die Säule dunkel, und ein Hinweis nennt Jahr, Anteil und Zahl der Runden, z. B. „2021: 67 % der 33 Runden“. Die Werte stehen zusätzlich als Tabelle für Screenreader in der Figur; das Diagramm selbst ist `aria-hidden`.
- Die Säulen wachsen beim Scrollen (Entscheidung 50), bei reduzierter Bewegung stehen sie.
- Ausgabe über den Shortcode `[ok_feldverlauf thema="<Anker>"]` (Child-Theme, `inc/bausteine.php`); die Zahlen kommen aus `daten/barcamp-auswertung.json`. Ein unbekanntes Thema ergibt nur einen HTML-Kommentar.
- Kein eigener Fehlerzustand, nicht bedienbar.

Tokens: `text-primary`, `text-secondary`, `text-success`, `border-subtle`, `bg-base`, `shadow-menu`, `radius-base`, `font-headline`, `font-size-klein`, `dur-base`, `ease`, `space-2`, `space-3`, `space-4`, `space-6`, `space-8`.

Klassen: `ok-feldverlauf`, `ok-feldverlauf__zahl`, `ok-feldverlauf__diagramm`, `ok-feldverlauf__skala`, `ok-feldverlauf__saeulen`, `ok-feldverlauf__max`, `ok-feldverlauf__achse`, `ok-feldverlauf__text`, `is-null`, `is-max`, `is-hover`.
