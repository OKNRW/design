# Chronik

Ordnet Stationen eines Projekts über die Jahre auf einer durchgehenden Linie.

- Geordnete Liste (`ol`) mit `aria-label`. Je Eintrag: Jahr (Poppins 28 px), ein kurzer Satz (16 px fett), Ort und Umfang in `ok-small`.
- Linie 3 px in `text-primary`, Punkte in `brand-gruen` mit Rand in `bg-mint`; der jüngste Eintrag bekommt `is-aktuell` und einen roten Punkt (Rotakzent).
- Steht auf einer Sektionsfläche oder Mint. Sieben Spalten, unter 960 px vier, unter 720 px zwei.
- Die Linie wächst beim Scrollen von links (Entscheidung 50); bei reduzierter Bewegung steht sie.
- Nicht interaktiv; keine Zustände.

Tokens: `text-primary`, `brand-gruen`, `bg-mint`, `text-highlight`, `font-headline`, `space-2` bis `space-12`.

Klassen: `ok-chronik`, `ok-chronik__jahr`, `ok-chronik__motto`, `is-aktuell`.
