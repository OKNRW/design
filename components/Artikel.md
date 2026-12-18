# Artikel

Lesespalte für einen einzelnen Blogbeitrag: Titel, Datum und Beitragsbild bis 960 px breit, Text und Autorenzeile bis 720 px auf derselben linken Kante.

- Breite `breite-weit` (960 px), mittig, für Kopf und Bild; Text und Autorenzeile `breite-text` (720 px), linksbündig darunter (ab 0.15, Entscheidung 76). Titel und Bild enden rechts auf einer Linie, lange Titel brauchen weniger Zeilen, und der Text bleibt gut lesbar.
- Kopf: Titel als `h1` (Poppins 600, Stufe `h1`, mobil `h2`) über die ganze Breite, Zeilenumbruch mit `text-wrap: pretty` (keine einzelnen Wörter in der letzten Zeile), darunter Kategorie als Badge (nur wenn es eine andere als „Blog“ gibt) und Datum in `text-secondary`.
- Beitragsbild 16:9 mit `radius-lg` und feinem Rahmen; Alternativtext aus der Mediathek. Ohne Bild entfällt die Fläche.
- Text: Absätze mit Zeilenabstand 1,7 und 24 px Abstand; Zwischenüberschriften `h2` (28 px) und `h3` (22 px) mit mehr Abstand oben als unten; Listen mit Punkten und Zahlen in `text-secondary`; Zitat mit grüner Linie links auf Mint.
- Links im Text unterstrichen in `text-link`; Hover macht die Linie kräftiger, Fokus zeigt 2 px `border-focus`.
- Autorenzeile (`ok-autor`): rundes Bild (64 px), Name als Link zum Autorenarchiv, Kurzbeschreibung aus dem Profil. Getrennt durch eine feine Linie.
- Keine Seitenleiste; was nach dem Text kommt (weitere Beiträge, Newsletter), steht in eigenen Sektionen über die volle Breite.

In WordPress (ab 0.11, Entscheidung 68): Die Beitragsansicht von Betheme wird über Teil 4 von `wordpress/oknrw-child/css/oknrw-betheme.css` auf diese Lesespalte umgestellt; Autorenzeile, weitere Beiträge und Abschluss ergänzt `wordpress/oknrw-child/inc/beitrag.php`. Für Beiträge ist kein BeBuilder-Entwurf nötig.

Tokens: `breite-weit`, `breite-text`, `font-size-h1`, `font-size-h2`, `font-size-h3`, `font-size-h4`, `font-size-klein`, `font-headline`, `text-primary`, `text-secondary`, `text-link`, `border-subtle`, `border-focus`, `brand-gruen`, `bg-mint`, `radius-lg`, `radius-full`, `space-1` bis `space-12`.

Klassen: `ok-artikel`, `ok-artikel__kopf`, `__titel`, `__meta`, `__bild`, `__text`, `ok-autor`, `ok-autor__bild`, `__name`, `__text`.
