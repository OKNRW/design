# Badge

Ein bis zwei Wörter für Kategorie, Format oder Status.

- Form: Pille (`radius-full`).
- Standard (`bg-subtle`): Kategorie oder Thema.
- Kontur: Format, z. B. „Stellungnahme“.
- Dunkel (`text-primary` als Fläche): Termine, Projektnamen.
- Hinweis (`text-highlight` als Fläche, Schrift `text-on-dark`, 6,2:1): seltene Hervorhebung wie „Neu“ oder „Frist läuft“; höchstens eine je Ansicht.
- Badges sind nicht klickbar. Für Filter einen Button verwenden.
- Badge-Gruppe (ab 0.10): `<ul class="ok-badges">` mit `<li class="ok-badge">` je Eintrag, z. B. Zielgruppen. In BeBuilder: Liste `<ul>` in einer Column `ok-bb-badges`; jeder Eintrag wird zum Standard-Badge.

Klassen: `ok-badge` plus `--outline` | `--dark` | `--hinweis`; Gruppe `ok-badges`.
