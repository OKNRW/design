# Sektionsfläche

Hebt eine Sektion mit einem weichen Verlauf von Mint nach Weiß hervor, ohne harte Kante zur Nachbarsektion.

- `ok-section--flaeche`: Verlauf `verlauf-hero`, oben und unten auf 14 % nach Weiß auslaufend. Flächen wechseln mit weißen Sektionen; zwei Flächen folgen nicht direkt aufeinander.
- `ok-section--abschluss` (zusammen mit `--flaeche`): letzte Sektion vor dem Fußbereich, von Weiß nach Mint, damit der Fußbereich ohne Kante anschließt.
- Text darauf nur `text-primary`, Links `text-link` (4,5:1 auf Mint). Karten und Kacheln auf Flächen bleiben weiß.
- Ein Punktfeld (siehe Punktfeld) darf hinter dem Inhalt liegen; der Inhalt steht in `ok-section__inner` darüber.
- Erweitert Entscheidung 18d (Verläufe nur für Hero und Kacheln) um Sektionsflächen (Entscheidung 45).
- Nicht interaktiv; keine Zustände.

Tokens: `verlauf-hero`, `bg-base`, `bg-mint`, `text-primary`. Die durchsichtige Stufe `rgba(255,255,255,0)` ist `bg-base` ohne Deckkraft.

Klassen: `ok-section--flaeche`, `ok-section--abschluss` (mit `ok-section`, `ok-section__inner`).
