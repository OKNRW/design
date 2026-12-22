# Hero

Einstieg einer Seite mit dem wichtigsten Anliegen.

- Fläche `verlauf-hero` (Mint zu Weiß), dahinter ein Muster aus Punktraster (`mint-300`) und Leiterbahnen (`brand-gruen`), rechts ausgeblendet. Die Leiterbahnen fließen langsam; bei reduzierter Bewegung stehen sie.
- Kennzeichnung (Badge dunkel), Titel im Stil `display` (56 px, mobil 36 px) als `h1`, ein Begriff mit Textmarker (`ok-mark`), Untertitel `lead`, Fakten fett mit Symbolen.
- Genau eine Primäraktion, hier als Magnet-Button (`ok-magnet`, folgt dem Zeiger um höchstens 4 px), und höchstens eine sekundäre.
- Das Motiv rechts ist austauschbar: Jahresmotive von Unterprojekten erscheinen hier. Die gezeigte Grafik ist ein Platzhalter.
- Variante Startseite (Version 0.4): statt Muster ein Punktfeld (`ok-punktfeld`), rechts ein Foto in Punktfassung (`ok-foto ok-foto--punkt`), Kennzeichnung als Badge mit Rahmen und rotem Kalendersymbol (Rotakzent). Siehe `examples/startseite.html`.
- Verhalten: `oknrw.js` (Magnet).
- Variante Bühne (Version 0.19, Entscheidung 86, Startseite): Panoramafoto in Punktfassung über die volle Breite, oben weich ausgeblendet. Darunter eine Mint-Tafel, die 96 px über das Foto reicht (mobil 24 px), 40 px vor der Textkante beginnt und bis zum rechten Fensterrand läuft. Der Name steht ab 961 px in einer Zeile (bis 76 px, Token `font-size.buehne`), bis 960 px in zwei Zeilen (bis 56 px); die Größe folgt der Spaltenbreite (cqi) und ist auf „Offene Kommunen.NRW Institut“ abgestimmt. Ab 1240 px stehen Einleitung und Buttons nebeneinander. Oben Weiß, unter dem Foto Mint. Ohne Kennzeichnung, ohne Bewegung. Auf oknrw.de als `ok-bb-buehne` (siehe `docs/bebuilder.md`).

Klassen: `ok-section ok-section--hero`, `ok-hero__pattern`, `ok-hero`, `ok-hero__text`, `ok-mark`, `ok-magnet`, `ok-hero__art`; Variante Bühne: `ok-buehne`, `ok-buehne__bild`, `ok-buehne__tafel`, `ok-buehne__titel` (zwei `span` für die Zeilen), `ok-buehne__zeile`, `ok-buehne__aktionen`.

Tokens der Variante Bühne: `font-size.buehne`, `bg-base`, `bg-mint`, `radius-lg`, `breite-inhalt`, `line-height.display`, `tracking.display`.
