# Kopfbereich

Logo links, Hauptmenü rechts, Suche als Icon-Button und eine Primäraktion.

- Logo: Rechteck-Redesign (zugeschnittene Fassung), 40 px hoch, verlinkt zur Startseite; Alternativtext „Offene Kommunen.NRW – zur Startseite“.
- Menüpunkte 16 px fett. Aktive Seite: 3 px Balken `brand-gruen` plus `aria-current="page"`. Hover: runde Mint-Fläche, der Balken gleitet von links ein.
- Der Kopfbereich bleibt beim Scrollen oben (`position: sticky`) und ist leicht durchscheinend (Weiß 86 %, Weichzeichner).
- Untermenüs öffnen per Button mit `aria-expanded`, nicht per Hover allein.
- Abschluss 1 px `border-subtle`.
- Primäraktion („Mitmachen“) als Primärbutton rechts neben dem Menü (`ok-header__cta`); unter 960 px entfällt sie dort und steht im mobilen Menü (Entscheidung 48).
- Sprunglink „Zum Inhalt springen“ (`ok-skip`) als erstes Element im `body`; er erscheint erst mit Tastaturfokus und führt zu `main`. Anker in `main` und Sektionen halten 96 px Abstand zum fixierten Kopfbereich.
- Unter 960 px Breite: mobiles Menü.

## Schwebende Karte (ab 0.12, Entscheidung 69)

Modifikator `ok-header--karte`, auf oknrw.de als Kopf von Betheme umgesetzt (Brücke Abschnitt 2.10).

- Oben: weiße Karte ohne Rahmen (ab 0.16, Entscheidung 78; vorher 1 px `border-subtle`) mit Ecken `radius-lg`, 24 px vom Rand, höchstens 1200 px breit. Auf weißen Seiten hebt sich die Karte nur über den Verlauf des Seitenkopfs ab.
- Hintergrund (ab 0.17, Entscheidung 79): Der Verlauf des Seitenkopfs mit Punktfeld reicht hinter der Karte bis an den oberen Rand, ohne weiße Fläche dazwischen. Auf oknrw.de rückt der erste Bereich `ok-section--hero` um die Kopfhöhe nach oben (Brücke 2.13, `--ok-kopf-hoehe`: 141 px ab 1240 px, 228 px von 1008 bis 1239 px, 138 px von 768 bis 1007 px, 100 px darunter); Seiten mit Betheme-Seitentitel tragen den Verlauf auf `#Header_wrapper`. Beiträge bleiben oben weiß.
- Menüpunkte als Pillen in Poppins 600, 16 px. Hover `bg-subtle` (Dunkelmint), aktive Seite `bg-mint` mit grünem Balken, damit sie nicht nur an der Farbe zu erkennen ist.
- Nach dem Herunterscrollen (`is-schwebend`): kompakte Pille oben in der Mitte, 12 px vom Rand, Weiß 86 % (`bg-base` halbtransparent) mit Weichzeichner, Menüpunkte 15 px, kleiner Primärbutton. Einblenden mit `ok-kopf-ein` (320 ms), unter `prefers-reduced-motion` ohne Bewegung.
- Unter 960 px: Karte mit 12 px Rand, Menü-Button rund mit Rahmen `border-control`; schwebend als Leiste über die Breite.
- Suche (ab 0.23, Entscheidung 90): Lupe vor „Mitmachen“, unter 1008 px links neben dem Menü-Button. Sie öffnet die Suchleiste unter der Karte (Komponente [Suche](Suche.md)); geöffnet zeigt der Button ein Kreuz auf `bg-mint`.
- Verhalten: `js/oknrw.js` setzt `is-schwebend` am Kopf und `ok-kopf-schwebt` an `html`, sobald die Unterkante der Karte 40 px aus dem Bild ist. Mit `data-ok-kopf="fest"` behält das Elternelement seine Höhe, der Inhalt springt nicht. Ohne Skript bleibt die Karte oben stehen.
- Logo: Leitlogo (Rechteck) in allen Zuständen, mindestens 40 px hoch (mobil 28 px). Die alte Quadratmarke nicht verwenden.

Klassen: `ok-header`, `ok-header--karte`, `is-schwebend`, `ok-header__logo`, `ok-nav`, `ok-header__cta`, `ok-header__menu`, `ok-header__panel`, `ok-skip`. Attribut: `data-ok-kopf`.

Tokens: `bg-base`, `bg-mint`, `bg-subtle`, `border-subtle`, `border-control`, `brand-gruen`, `action-primary`, `radius-lg`, `radius-full`, `space-2` bis `space-6`, `dur-slow`, `ease`.

Klassen (Standard): `ok-header`, `ok-header__logo`, `ok-nav`, `ok-header__cta`, `ok-skip`.
