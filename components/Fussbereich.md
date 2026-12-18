# Fußbereich

Wiederkehrende Links am Seitenende.

- Fläche `bg-mint`, vier Spalten (mobil zwei).
- Spaltenüberschriften Poppins 18 px; Links `text-primary` mit Unterstreichung in `border-control`, beim Hover grün, kräftiger und mit mehr Abstand.
- Social-Links mit Symbol, wo Lucide eines bereitstellt; Mastodon als Text, bis ein freies Symbol festgelegt ist.
- Grundzeile: Vereinsname und Lizenzhinweis in `text-secondary`, am Ende der Link „Nach oben“ mit Pfeil (`ok-footer__hoch`, Entscheidung 48). Der Lizenzhinweis ist ein Platzhalter und muss vom Vorstand bestätigt werden.

Klassen: `ok-footer`, `ok-footer__cols`, `ok-footer__social`, `ok-footer__base`, `ok-footer__hoch`.

## Abschlusskarte (ab Version 0.13, Entscheidung 72)

Gegenstück zum Kopf als Karte (`ok-header--karte`); auf oknrw.de die Standardform.

- Weiße Seite, darauf eine Karte in `bg-mint` mit weißem Punktfeld, Rahmen `border-subtle`, Ecken `radius-lg`, Innenabstand `space-12` (mobil `space-6`/`space-4`), 12 px Rand auf dem Handy.
- Links die Marke: Leitlogo 40 px hoch auf weißem Feld (`radius-base`), weil es keine Mint-Fassung gibt; darunter „Mitmachen“ (primär) und „Newsletter“ (sekundär, Symbol `mail`) sowie das Siegel der Initiative Transparente Zivilgesellschaft, 48 px hoch, als Link zu den Transparenzinformationen.
- Rechts drei Spalten: Projekte, Institut, Kanäle (mobil zwei Spalten).
- Unter der Karte eine Zeile in 14 px: Vereinsname, Impressum, Datenschutz, Cookie-Richtlinie und rechts „Nach oben“; Klickflächen 48 px hoch. Ein Lizenzhinweis erscheint erst nach Bestätigung durch den Vorstand.
- Fokus: 2 px `border-focus` mit 2 px Abstand an allen Links.
- Keine neue Bewegung; die Buttons heben sich wie überall beim Hover.

Tokens: `bg-base`, `bg-mint`, `border-subtle`, `border-control`, `border-focus`, `text-primary`, `text-secondary`, `text-on-action`, `action-primary`, `radius-base`, `radius-lg`, `space-1` bis `space-12`, `ziel-min`.

Klassen: `ok-footer--karte`, `ok-footer__karte`, `ok-footer__marke`, `ok-footer__logo`, `ok-footer__aktionen`, `ok-footer__siegel`, `ok-footer__recht` zusätzlich zu den Klassen oben. In WordPress gibt `wordpress/oknrw-child/inc/fuss.php` das Markup aus; interne Links erscheinen nur, wenn die Seite veröffentlicht ist.
