# Themenverlauf

Zeigt als Tabelle, welche Themen in welchem Jahr wie häufig vorkamen.

- Echte Tabelle (`table`, `caption`, `th scope`); Jahre als Spalten, Themen als Zeilen, gruppiert mit `tbody` und einer Gruppenzeile. Die erste Spalte bleibt beim waagerechten Scrollen stehen.
- Jedes Feld zeigt die Zahl. Fünf Stufen ergänzen sie: 0 (`bg-base` mit Rahmen, Zahl in `text-secondary`), 1 bis 14 (`mint-100`), 15 bis 29 (`mint-300`), 30 bis 44 (`gruen-700` zu 55 % auf Weiß gemischt, ab Entscheidung 87), ab 45 (`gruen-700`, Zahl weiß). Alle Paare sind im Kontrastprotokoll.
- Eine Legende nennt die Stufen. Zeile „Sessions (n)“ nennt die Fallzahl; Jahre mit weniger als 15 Sessions kursiv.
- Mit `oknrw.js`: Anzeige über der Tabelle (Jahr, Thema, Wert und Fallzahl beim Zeigen auf ein Feld) und der Button „Weitere Themen zeigen“ für das `tbody` mit `ok-verlauf__weitere`. Ohne Skript sind alle Zeilen sichtbar und der Button bleibt verborgen.
- Neue Themen bekommen `ok-neu` hinter dem Namen (Rotakzent).
- Der Rahmen ist fokussierbar (`tabindex="0"`, `role="region"`), damit die Tabelle per Tastatur scrollt. Fokus: 2 px `border-focus`.
- Hover über einem Feld: 2 px Rahmen in `border-focus`. Fehler und Deaktiviert kommen nicht vor.
- Erläuterungen zur Methode stehen nicht unter der Tabelle, sondern auf der Seite des Wissensarchivs (Entscheidung 51).

Tokens: `bg-base`, `mint-100`, `mint-300`, `gruen-700`, `text-primary`, `text-secondary`, `text-on-dark`, `border-subtle`, `border-focus`, `radius-lg`, `space-2` bis `space-6`.

Klassen: `ok-verlauf`, `__anzeige` (`is-wert`), `__rahmen`, `__tabelle`, `__n`, `__gruppe`, `__wert` plus `--0` bis `--4`, `__weitere`, `__legende`, `__farbe`, `__aktion` (Absatz mit dem Button „Weitere Themen zeigen“, 24 px Abstand zur Legende); `is-kompakt` setzt das Skript.
