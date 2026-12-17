# Hero

Einstieg einer Seite mit dem wichtigsten Anliegen.

- Fläche `verlauf-hero` (Mint zu Weiß), dahinter ein Muster aus Punktraster (`mint-300`) und Leiterbahnen (`gruen-500`), rechts ausgeblendet. Die Leiterbahnen fließen langsam; bei reduzierter Bewegung stehen sie.
- Kennzeichnung (Badge dunkel), Titel im Stil `display` (56 px, mobil 36 px) als `h1`, ein Begriff mit Textmarker (`ok-mark`), Untertitel `lead`, Fakten fett mit Symbolen.
- Genau eine Primäraktion, hier als Magnet-Button (`ok-magnet`, folgt dem Zeiger um höchstens 4 px), und höchstens eine sekundäre.
- Das Motiv rechts ist austauschbar: Jahresmotive von Unterprojekten erscheinen hier. Die gezeigte Grafik ist ein Platzhalter.
- Variante Startseite (Version 0.4): statt Muster ein Punktfeld (`ok-punktfeld`), rechts ein Foto in Punktfassung (`ok-foto ok-foto--punkt`), Kennzeichnung als Badge mit Rahmen und rotem Kalendersymbol (Rotakzent). Siehe `examples/startseite.html`.
- Verhalten: `oknrw.js` (Magnet).

Klassen: `ok-section ok-section--hero`, `ok-hero__pattern`, `ok-hero`, `ok-hero__text`, `ok-mark`, `ok-magnet`, `ok-hero__art`.
