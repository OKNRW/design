# Fußbereich

Wiederkehrende Links am Seitenende.

- Fläche `bg-mint`, vier Spalten (mobil zwei).
- Spaltenüberschriften Poppins 18 px; Links `text-primary` mit Unterstreichung in `border-control`, beim Hover grün, kräftiger und mit mehr Abstand.
- Social-Links mit Symbol, wo Lucide eines bereitstellt; Mastodon als Text, bis ein freies Symbol festgelegt ist.
- Grundzeile: Vereinsname und Lizenzhinweis in `text-secondary`, am Ende der Link „Nach oben“ mit Pfeil (`ok-footer__hoch`, Entscheidung 48). Der Lizenzhinweis ist ein Platzhalter und muss vom Vorstand bestätigt werden.

Klassen: `ok-footer`, `ok-footer__cols`, `ok-footer__social`, `ok-footer__base`, `ok-footer__hoch`.

## Fußbereich über die volle Breite (ab Version 0.13, Entscheidung 72; Breite ab 0.15, Entscheidung 75; schlicht ab 0.16, Entscheidung 77)

Auf oknrw.de die Standardform. Bis 0.14 eine Karte, 0.15 über die volle Breite mit Logo und Buttons, ab 0.16 schlicht: ohne Logo, ohne Buttons, ohne Linien.

- Fläche `bg-mint` mit weißem Punktfeld über die ganze Breite, ohne Rahmen und Trennlinien; der Inhalt steht in der Inhaltsbreite (1200 px), Innenabstand oben `space-16` (mobil `space-12`).
- Übergang ohne Kante (ab 0.17, Entscheidung 80): Folgt der Fuß auf einen Abschlussbereich (`ok-section--abschluss`), beginnt er in Mint wie dessen Unterkante. Sonst beginnt er in Weiß und läuft in 96 px (`space-24`) zu Mint. Das Punktfeld liegt in `::before` und blendet oben über 240 px ein.
- Drei Spalten mit 48 px Abstand: Projekte, Institut, Kanäle (mobil zwei Spalten); 12 px zwischen den Links.
- Darunter eine Zeile in 14 px: Vereinsname, Impressum, Datenschutz, Cookie-Richtlinie; rechts das Siegel der Initiative Transparente Zivilgesellschaft (48 px hoch, Link zu den Transparenzinformationen) und „Nach oben“. Klickflächen 48 px hoch. Ein Lizenzhinweis erscheint erst nach Bestätigung durch den Vorstand.
- Fokus: 2 px `border-focus` mit 2 px Abstand an allen Links.
- Keine Bewegung außer der Unterstreichung beim Hover.

Tokens: `bg-mint`, `bg-base`, `border-control`, `border-focus`, `text-primary`, `text-secondary`, `space-1` bis `space-16`, `ziel-min`.

Klassen: `ok-footer--karte`, `ok-footer__karte` (Name aus 0.13, heute ohne Karte), `ok-footer__siegel`, `ok-footer__recht` zusätzlich zu den Klassen oben. In WordPress gibt `wordpress/oknrw-child/inc/fuss.php` das Markup aus; interne Links erscheinen nur, wenn die Seite veröffentlicht ist.
