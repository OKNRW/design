# Aufklapper

Blendet lange, nachrangige Abschnitte ein und aus, zum Beispiel die Tätigkeitsberichte je Jahr.

- Natives `details` mit `summary`: ohne JavaScript bedienbar, mit Tastatur über Enter und Leertaste, Bildschirmleser lesen „aufgeklappt“ und „zugeklappt“.
- Kopf im Stil `h4` (Poppins 600, 22 px), mindestens 48 px hoch, rechts der Lucide-Pfeil `chevron-down`, der sich beim Öffnen dreht.
- Einträge stehen in einer Gruppe `ok-aufklapper-gruppe` und sind durch feine Linien in `border-subtle` getrennt. Den neuesten oder wichtigsten Eintrag mit `open` geöffnet zeigen, die übrigen geschlossen.
- Nicht für Inhalte, die alle lesen sollen (Pflichtangaben, Kontaktwege), und nicht als Navigation. Eine eigene Überschrift `h2` steht über der Gruppe.
- Hover: Fläche `bg-subtle` (Dunkelmint) mit `text-primary`. Fokus: 2 px `border-focus` mit 2 px Abstand. Fehler und Deaktiviert kommen nicht vor.
- Bewegung: Drehung des Pfeils in `dur-base`; unter `prefers-reduced-motion: reduce` ohne Übergang.
- In BeBuilder: Element „Column“ mit der Klasse `ok-bb-aufklapper`; die `details`-Elemente stehen als HTML im Text, ohne Leerzeilen. Fehlt das SVG im Kopf, zeichnet die Brücke den Pfeil.

Tokens: `border-subtle`, `bg-subtle`, `text-primary`, `text-secondary`, `border-focus`, `radius-base`, `ziel-min`, `breite-text`, `dur-base`, `ease`, `space-2` bis `space-8`.

Klassen: `ok-aufklapper-gruppe`, `ok-aufklapper`, `ok-aufklapper__kopf`, `ok-aufklapper__zeichen`, `ok-aufklapper__inhalt`.
