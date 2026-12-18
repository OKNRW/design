# Checkliste

Nennt Grundsätze oder Merkmale als kurze Aussagen mit Häkchen.

- Häkchen (Lucide „check“) in `text-success`, daneben ein fetter Anfang mit Punkt und ein erklärender Satz.
- Zwei Spalten, unter 720 px eine. Drei bis sechs Einträge.
- Nur für Aussagen, nicht für Aufgaben oder Formulare; keine Links in den Einträgen.
- Nicht interaktiv; keine Zustände.
- Einspaltig (ab 0.10): `ok-checkliste--eine`, z. B. in einer halben Breite neben einer zweiten Liste.
- Nummeriert (ab 0.10): als `<ol class="ok-checkliste">` ohne Symbol; die Zahl steht in einem Ring in `text-success`. Für Regeln oder eine feste Reihenfolge. In BeBuilder: Liste `<ol>` in einer Column `ok-bb-checkliste`.

Tokens: `text-success`, `text-primary`, `radius-full`, `font-size-klein`, `space-1`, `space-3`, `space-6`, `space-8`.

Klassen: `ok-checkliste`, `ok-checkliste--eine`.
