# Fußbereich

Wiederkehrende Links am Seitenende.

- Fläche `bg-mint`, vier Spalten (mobil zwei).
- Spaltenüberschriften Poppins 18 px; Links `text-primary` mit Unterstreichung in `border-control`, beim Hover grün, kräftiger und mit mehr Abstand.
- Social-Links mit Symbol, wo Lucide eines bereitstellt; Mastodon als Text, bis ein freies Symbol festgelegt ist.
- Grundzeile: Vereinsname und Lizenzhinweis in `text-secondary`, am Ende der Link „Nach oben“ mit Pfeil (`ok-footer__hoch`, Entscheidung 48). Der Lizenzhinweis ist ein Platzhalter und muss vom Vorstand bestätigt werden.

Klassen: `ok-footer`, `ok-footer__cols`, `ok-footer__social`, `ok-footer__base`, `ok-footer__hoch`.

## Fußbereich über die volle Breite (ab Version 0.13, Entscheidung 72; Breite ab 0.15, Entscheidung 75)

Auf oknrw.de die Standardform. Bis 0.14 war es eine Karte in der Inhaltsbreite; ab 0.15 reicht die Fläche über die ganze Breite.

- Fläche `bg-mint` mit weißem Punktfeld über die ganze Breite, oben eine feine Linie `border-subtle`; der Inhalt steht in der Inhaltsbreite (1200 px), Innenabstand oben `space-16` (mobil `space-12`).
- Oben eine Zeile: links das Leitlogo, 40 px hoch auf weißem Feld (`radius-base`), weil es keine Mint-Fassung gibt; rechts „Mitmachen“ (primär), „Newsletter“ (sekundär, Symbol `mail`) und das Siegel der Initiative Transparente Zivilgesellschaft, 48 px hoch, als Link zu den Transparenzinformationen. Mobil untereinander. Darunter eine feine Linie.
- Drei Spalten mit 48 px Abstand: Projekte, Institut, Kanäle (mobil zwei Spalten); 12 px zwischen den Links.
- Unten, durch eine feine Linie getrennt, eine Zeile in 14 px: Vereinsname, Impressum, Datenschutz, Cookie-Richtlinie und rechts „Nach oben“; Klickflächen 48 px hoch. Ein Lizenzhinweis erscheint erst nach Bestätigung durch den Vorstand.
- Fokus: 2 px `border-focus` mit 2 px Abstand an allen Links.
- Keine neue Bewegung; die Buttons heben sich wie überall beim Hover.

Tokens: `bg-mint`, `border-subtle`, `border-control`, `border-focus`, `text-primary`, `text-secondary`, `text-on-action`, `action-primary`, `radius-base`, `radius-lg`, `space-1` bis `space-12`, `ziel-min`.

Klassen: `ok-footer--karte`, `ok-footer__karte` (Name aus 0.13, heute ohne Karte), `ok-footer__marke`, `ok-footer__logo`, `ok-footer__aktionen`, `ok-footer__siegel`, `ok-footer__recht` zusätzlich zu den Klassen oben. In WordPress gibt `wordpress/oknrw-child/inc/fuss.php` das Markup aus; interne Links erscheinen nur, wenn die Seite veröffentlicht ist.
