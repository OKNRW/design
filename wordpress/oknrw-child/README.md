# OKNRW Child-Theme für Betheme

Child-Theme für Betheme, das das OKNRW Designsystem lädt und die Betheme-Farben durch die Tokens ersetzt (Entscheidungen 24, 31–36). Es enthält keine eigene Gestaltung. Geprüft gegen Betheme 29.0.6.1 auf oknrw.de.

## Bauen und installieren

Ohne Konsole: Die fertige ZIP-Datei liegt bei jedem Release unter https://github.com/OKNRW/design/releases (Datei `oknrw-child-<version>.zip`).

Mit Konsole:

```bash
npm run build      # Tokens und CSS
npm run theme      # build/oknrw-child/ und build/oknrw-child-<version>.zip
```

In WordPress unter Design → Themes → Theme hinzufügen → Theme hochladen die ZIP-Datei wählen und „OKNRW (Betheme Child)“ aktivieren. Betheme muss installiert sein (Ordnername `betheme`). Voraussetzung: WordPress 6.3 oder neuer.

## Aufbau

```
style.css               Theme-Kopf; Version wird beim Build gesetzt
functions.php           lädt nach Betheme: assets/css/oknrw.css, css/oknrw-betheme.css,
                        assets/js/oknrw.js (Footer, defer); entfernt Betheme-Schriften und Google Fonts
css/oknrw-betheme.css   Brücke: Betheme-Ausgabe auf var(--ok-…) umstellen (Teil 1 und 2),
                        Klassen ok-bb-… und ok-icon-… für BeBuilder-Elemente (Teil 3, ab 0.5),
                        Beiträge (Teil 4, ab 0.11), Textseiten und Complianz-Dokumente (Teil 5, ab 0.18)
inc/update.php          Aktualisierung aus GitHub-Releases
inc/kopf.php            Menüleiste (ab 0.12): Menüpunkte in normaler Schreibweise, Button „Mitmachen“,
                        schwebender Kopf (data-ok-kopf an #Top_bar)
inc/fuss.php            Fußbereich als Abschlusskarte (ab 0.13): eigener Fuß nach #Wrapper, Betheme-Fuß ausgeblendet,
                        nur in der Standardsprache; Filter oknrw_fuss_spalten, oknrw_fuss_recht, oknrw_fuss_lizenz
inc/seitenkopf.php      Einheitlicher Seitenkopf (ab 0.14): Kicker mit dem Menübereich über dem Seitentitel von Betheme;
                        Filter oknrw_kopf_bereiche, oknrw_kopf_bereich
inc/anmeldung.php       Anmeldefeld als Shortcode ok_login (ab 0.22); Rückkehr zur Seite bei falschen Zugangsdaten
inc/suche.php           Suche (ab 0.23): Lupe und Suchleiste im Kopf, Shortcode ok_suche, zehn Treffer je Seite, interne Seiten
                        ausgenommen; Filter oknrw_suche_intern
search.php              Suchergebnisse (ab 0.23), ersetzt die Vorlage von Betheme
inc/zwischenspeicher.php  HTML-Seiten nicht im Browser zwischenspeichern (ab 0.23.1); Filter oknrw_html_nicht_zwischenspeichern
inc/umleitung.php        Alte Adressen der Veranstaltungsseiten (ab 0.25.3): leitet /veranstaltungen/offene-kommunen-nrw-… samt Unterseiten
                        nach /vergangene-veranstaltungen/ um, nur wenn die alte Adresse „Nicht gefunden“ ergäbe
inc/beitrag.php         Kopf über (ab 0.24) und Abschluss unter Blogbeiträgen (ab 0.11)
inc/gastautor.php       Feld „Gastautor*in“ im Beitragseditor (ab 0.25)
inc/bausteine.php       Shortcodes ok_kennzahlen, ok_laufband, ok_themenfelder, ok_themenverlauf, ok_feldverlauf,
                        ok_chronik, ok_kalenderblatt (ab 0.5; ok_feldverlauf ab 0.6;
                        ok_veranstaltungen ab 0.21)
daten/                  barcamp-auswertung.json: Zahlen für die Shortcodes
assets/                 beim Build erzeugt aus dist/, js/, fonts/, muster/, assets/grafiken/, assets/icons/ und dem
                        Leitlogo aus assets/logos/ – nicht im Repository

Welche Klasse an welches BeBuilder-Element gehört: docs/bebuilder.md.
```

## Aktualisierungen

Bei jeder Aktualisierungsprüfung von WordPress (von sich aus etwa alle zwölf Stunden) liest das Theme das neueste Release unter https://github.com/OKNRW/design/releases (Entscheidung 38); die Antwort von GitHub wird bis zu einer Stunde zwischengespeichert (ab 0.13.1; vorher sechs Stunden). Ist die Version des Releases höher als die installierte, erscheint die Aktualisierung unter Dashboard → Aktualisierungen und unter Design → Themes. Dort lässt sie sich mit einem Klick installieren oder als automatische Aktualisierung einschalten. Ab 0.21.1 fragt jedes Öffnen von Dashboard → Aktualisierungen GitHub neu ab (0.18.2 bis 0.21.0 nur nach „Erneut prüfen“). Antwortet die GitHub-Schnittstelle nicht, etwa weil andere Websites auf demselben Server die Abfragegrenze ausgeschöpft haben, liest das Theme die Version aus der Weiterleitung von `releases/latest`; eine gescheiterte Abfrage wird nur noch fünf Minuten zwischengespeichert.

Eine neue Version entsteht so:

1. Version in `package.json` erhöhen, etwa von 0.3.0 auf 0.3.1, und auf `main` zusammenführen.
2. GitHub Actions baut das Theme und legt das Release `v0.3.1` mit `oknrw-child-0.3.1.zip` an.
3. WordPress zeigt die Aktualisierung unter Dashboard → Aktualisierungen an, sobald das Release steht.

Voraussetzung: Das Theme ist aktiv und liegt im Ordner `oknrw-child` (so wie in der ZIP-Datei). Theme-Optionen und Inhalte bleiben bei der Aktualisierung erhalten; ersetzt werden nur die Dateien des Child-Themes.

## Umstellung auf oknrw.de

Reihenfolge, damit die Seite zwischendurch nicht ohne Farben dasteht:

1. Sicherung der Theme-Optionen anlegen (Export in den Betheme-Optionen) und den Inhalt des Feldes „custom CSS“ kopieren.
2. Child-Theme hochladen und aktivieren. Danach prüfen, ob die Theme-Optionen erhalten sind; sonst die Sicherung importieren.
3. Feld „custom CSS“ durch `wordpress/migration/betheme-custom-css-ohne-farben.css` ersetzen (Entscheidung 33).
4. Farben in den Theme-Optionen nach der Tabelle unten setzen (Entscheidung 36).
5. Schriften von Betheme in den Theme-Optionen abschalten, falls möglich (Entscheidung 35). `functions.php` entfernt die Datei `mfn-local-fonts.css` ohnehin.
6. Cache leeren (LiteSpeed Cache) und Startseite, eine Unterseite, das mobile Menü und ein Formular ansehen.

## Theme-Optionen in Betheme

Die Brücke setzt die Farben auch ohne diese Einträge durch. Die Optionen sind trotzdem nachzuziehen, damit von Betheme erzeugtes CSS (`uploads/betheme/css/static.css`) und die Vorschau im Seiten-Builder stimmen. Die genauen Namen der Optionen sind an der installierten Version zu prüfen; die bisherigen Werte stammen aus `static.css` von oknrw.de.

| Zweck | Option in Betheme | bisher | Token | neu |
|---|---|---|---|---|
| Theme-Farbe (Links, Akzente) | [Name prüfen] | #00ad2c | `action-primary` | #287a25 |
| Theme-Button Hintergrund | [Name prüfen] | #00ad2c | `action-primary` | #287a25 |
| Theme-Button Hover | [Name prüfen] | #00a01f | `action-primary-hover` | #287a25 |
| Theme-Button Schrift | [Name prüfen] | #ffffff | `text-on-action` | #ffffff |
| Standard-Button Hintergrund | [Name prüfen] | #1ea64c | `action-primary` | #287a25 |
| Standard-Button Schrift | [Name prüfen] | #ffffff | `text-on-action` | #ffffff |
| Links | [Name prüfen] | #00ad2c | `text-link` | #287a25 |
| Links Hover | [Name prüfen] | #303030 | `text-primary` | #1a1a1a |
| Fließtext, Überschriften | [Name prüfen] | #020202 | `text-primary` | #1a1a1a |
| Hauptmenü | [Name prüfen] | #303030 | `text-primary` | #1a1a1a |
| Seitenhintergrund | [Name prüfen] | rgba(235,246,227,0.94) | `bg-base` | #ffffff |
| Unterkopf (Subheader) | [Name prüfen] | rgba(235,245,226,1) | `bg-base` | #ffffff |
| Fußbereich Hintergrund | [Name prüfen] | #ffffff | `bg-mint` | #dff1d9 |
| Fußbereich Links | [Name prüfen] | #d1d1d1 | `text-primary` | #1a1a1a |
| Formularfelder Hintergrund | [Name prüfen] | rgba(216,234,214,1) | `bg-base` | #ffffff |
| Formularfelder Rahmen | [Name prüfen] | #00ad2c | `border-control` | #4f6672 |

Werte stammen aus `dist/oknrw-tokens.json`. Ändert sich ein Token, ist diese Tabelle nachzuziehen.

## Offen

- Namen der Theme-Optionen in der Tabelle eintragen.
- Der Aktions-Button von Betheme (`--mfn-button-action-*`, bisher Rot #dd3333 mit weißer Schrift) ist nicht umgestellt; auf der geprüften Seite nicht verwendet.
- Layout-Regeln aus `wordpress/migration/` schrittweise ins Child-Theme übernehmen.
- Komponenten (`ok-`-Klassen) im Seiten-Builder nutzbar machen, etwa als Blockmuster oder Vorlagen.
