# Artikel

Kopf und Lesespalte für einen einzelnen Blogbeitrag: Titel, Name und Datum links, Beitragsbild rechts, darunter der Text auf derselben linken Kante.

- Breite: Der Kopf ist so breit wie der Seiteninhalt (in WordPress wie die Kopf-Karte mit dem Menü). Text und Autorenzeile `breite-text` (720 px) beginnen auf seiner linken Kante, ohne Einrückung (ab 0.24, Entscheidung 96).
- Kopf (`ok-beitragskopf`): `verlauf-hero` mit Punktfeld, nach unten zu Weiß auslaufend. Kicker „Blog“, Titel als `h1` in der Stufe `h2` (mobil `h3`), darunter Porträt (40 px), Name und Datum. Bis 959 px steht das Bild unter dem Titel; bis 767 px entfällt das Punktfeld.
- Gastbeiträge: Ist im Editor das Feld „Gastautor*in“ ausgefüllt, nennen Kopf und Autorenzeile diesen Namen, ohne Porträt und Link; die Autorenzeile ergänzt „Gastbeitrag“ (ab 0.25, Entscheidung 97).
- Beitragsbild ungeschnitten (16:9) mit `radius-lg` und feinem Rahmen; Alternativtext aus der Mediathek. Ohne Bild nutzt der Titel die ganze Breite (`ok-beitragskopf--ohne-bild`).
- Text: Absätze mit Zeilenabstand 1,7 und 24 px Abstand; Zwischenüberschriften `h2` (28 px) und `h3` (22 px) mit mehr Abstand oben als unten; Listen mit Punkten und Zahlen in `text-secondary`; Zitat mit grüner Linie links auf Mint.
- Tabellen: Karte mit feinem Rahmen und Mint-Kopfzeile, linksbündig, ohne Hover (ab 0.25.1, Entscheidung 98); mobil werden Zeilen mit Zeilentitel gestapelt.
- Links im Text unterstrichen in `text-link`; Hover macht die Linie kräftiger, Fokus zeigt 2 px `border-focus`.
- Autorenzeile (`ok-autor`): rundes Bild (64 px), Name als Link zum Autorenarchiv, Kurzbeschreibung aus dem Profil. Getrennt durch eine feine Linie.
- Keine Seitenleiste; was nach dem Text kommt (weitere Beiträge, Newsletter), steht in eigenen Sektionen über die volle Breite.

In WordPress (ab 0.11, Entscheidung 68): Die Beitragsansicht von Betheme wird über Teil 4 von `wordpress/oknrw-child/css/oknrw-betheme.css` auf diese Lesespalte umgestellt; Kopf, Autorenzeile, weitere Beiträge und Abschluss ergänzt `wordpress/oknrw-child/inc/beitrag.php`. Für Beiträge ist kein BeBuilder-Entwurf nötig.

Tokens: `breite-inhalt`, `breite-text`, `verlauf-hero`, `font-size-h2`, `font-size-h3`, `font-size-h4`, `font-size-klein`, `font-headline`, `text-primary`, `text-secondary`, `text-link`, `border-subtle`, `border-focus`, `brand-gruen`, `bg-mint`, `radius-lg`, `radius-full`, `space-1` bis `space-12`.

Klassen: `ok-beitragskopf`, `ok-beitragskopf--ohne-bild`, `ok-beitragskopf__inner`, `__titel`, `__meta`, `__portraet`, `__name`, `__bild`, `ok-artikel`, `ok-artikel__text`, `ok-autor`, `ok-autor__bild`, `__name`, `__text`.
