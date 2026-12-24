# Akzent

Setzt Rot als kleines Erkennungszeichen, damit die Landesfarben Grün, Weiß und Rot auf jeder Bildschirmseite vorkommen.

- Genau eine kleine Stelle je Bildschirmseite: ein Symbol (`ok-akzent`), der Hinweis „neu“ (`ok-neu`), ein Kicker-Punkt (`ok-kicker--akzent`), der jüngste Punkt der Chronik oder der markierte Tag im Kalenderblatt (Entscheidung 44).
- Keine roten Unterstreichungen, weder bei Links noch bei Text (Entscheidung 94). `ok-akzent-linie` ist ohne Wirkung und wird nicht mehr verwendet.
- Rot nie als Fläche, nie für Buttons, nie als einziges Unterscheidungsmerkmal. Der Inhalt muss auch ohne die Farbe verständlich sein („neu“ ist ein Wort, kein Farbpunkt).
- Farbe ist immer `text-highlight` (`rot-700`, 6,2:1 auf Weiß, 5,3:1 auf Mint). `rot-500` bleibt dem Logo vorbehalten.
- Fehlermeldungen nutzen dieselbe Farbe, aber immer mit Symbol und Text (siehe Meldung); sie zählen nicht als Akzent.
- Nicht interaktiv; keine Zustände.

Tokens: `text-highlight`, `font-body`, `space-2`.

Klassen: `ok-akzent`, `ok-neu`.
