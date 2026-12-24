<?php
/**
 * Datenbausteine als Shortcodes für BeBuilder (Designsystem 0.5, Entscheidung 52).
 *
 * Die Bausteine geben dasselbe Markup aus wie examples/startseite.html, damit die Komponenten
 * aus assets/css/oknrw.css ohne Brücke greifen. Die Zahlen stehen in daten/barcamp-auswertung.json.
 * In BeBuilder gehören die Shortcodes in ein Element „Plain Text“ mit eingeschaltetem Shortcode-Parser;
 * die Ausgabe enthält keine Zeilenumbrüche, damit kein wpautop dazwischenkommt.
 *
 *   [ok_kennzahlen]
 *   [ok_laufband]
 *   [ok_themenfelder gruppe="kern|gewachsen|alle" link="/themen/" ebene="3" zahlen="nein"]
 *   [ok_themenverlauf]
 *   [ok_feldverlauf thema="offene-daten"]
 *   [ok_chronik zahlen="nein"]
 *   [ok_veranstaltungen von="" bis=""]
 *   [ok_kalenderblatt datum="2027-11-20" kicker="Save the Date" notiz="VHS Wuppertal, Anmeldung folgt"]
 *
 * @package oknrw-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Daten der Barcamp-Auswertung, einmal je Aufruf gelesen. */
function oknrw_daten() {
	static $daten = null;
	if ( null === $daten ) {
		$datei = get_stylesheet_directory() . '/daten/barcamp-auswertung.json';
		$json  = is_readable( $datei ) ? file_get_contents( $datei ) : '';
		$daten = $json ? json_decode( $json, true ) : array();
		if ( ! is_array( $daten ) ) {
			$daten = array();
		}
	}
	return $daten;
}

/** Lucide-Symbol aus assets/icons/ als Inline-SVG wie in den Komponenten (20 px, aria-hidden). */
function oknrw_icon( $name, $klasse = '' ) {
	if ( ! preg_match( '/^[a-z0-9-]+$/', $name ) ) {
		return '';
	}
	$datei = get_stylesheet_directory() . '/assets/icons/' . $name . '.svg';
	if ( ! is_readable( $datei ) || ! preg_match( '#<svg[^>]*>(.*)</svg>#s', file_get_contents( $datei ), $m ) ) {
		return '';
	}
	$inhalt = preg_replace( array( '/>\s+</', '/\s+\/>/' ), array( '><', '/>' ), trim( $m[1] ) );
	$klasse = trim( 'ok-icon ' . $klasse );
	return '<svg aria-hidden="true" focusable="false" class="' . esc_attr( $klasse ) . '" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">' . $inhalt . '</svg>';
}

/** Hinweis statt leerer Ausgabe, wenn die Datendatei fehlt. */
function oknrw_ohne_daten( $name ) {
	return '<!-- ' . esc_html( $name ) . ': daten/barcamp-auswertung.json fehlt oder ist ungültig -->';
}

/** Zahl mit Dezimalpunkt und einer Nachkommastelle, unabhängig von der Spracheinstellung. */
function oknrw_zahl( $wert ) {
	return number_format( $wert, 1, '.', '' );
}

/* ---- [ok_kennzahlen]: vier Kennzahlen mit kleiner Grafik ---- */
function oknrw_sc_kennzahlen() {
	$d = oknrw_daten();
	if ( empty( $d['jahre'] ) ) {
		return oknrw_ohne_daten( 'ok_kennzahlen' );
	}
	$jahre  = $d['jahre'];
	$erstes = $jahre[0]['jahr'];
	$letztes = $jahre[ count( $jahre ) - 1 ]['jahr'];
	$online = array();
	$punkte = '';
	$max    = max( array_column( $jahre, 'runden' ) );
	$saeule = '';
	foreach ( $jahre as $j ) {
		$ist_online = ( 'online' === $j['ort'] );
		if ( $ist_online ) {
			$online[] = $j['jahr'];
		}
		$punkte .= $ist_online ? '<i class="is-leer"></i>' : '<i></i>';
		$saeule .= '<i style="height:' . (int) round( $j['runden'] / $max * 100 ) . '%"></i>';
	}
	$ring    = 2 * M_PI * 18;
	$anteil  = min( 1, $d['minuten_je_runde'] / 60 );
	$raster  = str_repeat( '<i></i>', (int) $d['veranstaltungen'] );
	$o = '<ul class="ok-kennzahlen">';
	$o .= '<li class="ok-kennzahl"><span class="ok-kennzahl__grafik" aria-hidden="true">' . $punkte . '</span><strong>seit ' . (int) ( isset( $d['beginn'] ) ? $d['beginn'] : $erstes ) . '</strong>Barcamps in Wuppertal' . ( $online ? ', ' . esc_html( implode( ' und ', $online ) ) . ' online' : '' ) . '</li>';
	$o .= '<li class="ok-kennzahl"><span class="ok-kennzahl__grafik ok-kennzahl__grafik--raster" aria-hidden="true">' . $raster . '</span><strong>' . (int) $d['veranstaltungen'] . '</strong>Veranstaltungen ausgewertet</li>';
	$o .= '<li class="ok-kennzahl"><span class="ok-kennzahl__grafik ok-kennzahl__grafik--saeulen" aria-hidden="true">' . $saeule . '</span><strong>' . (int) $d['runden_gesamt'] . '</strong>Sessions dokumentiert, ' . (int) $erstes . ' bis ' . (int) $letztes . '</li>';
	$o .= '<li class="ok-kennzahl"><span class="ok-kennzahl__grafik" aria-hidden="true"><svg viewBox="0 0 44 44" aria-hidden="true" focusable="false"><circle class="ok-kennzahl__ring" cx="22" cy="22" r="18"/><circle class="ok-kennzahl__ring ok-kennzahl__ring--wert" cx="22" cy="22" r="18" stroke-dasharray="' . oknrw_zahl( $ring * $anteil ) . ' ' . oknrw_zahl( $ring ) . '" transform="rotate(-90 22 22)"/></svg></span><strong>' . (int) $d['minuten_je_runde'] . '</strong>Minuten dauert eine Session</li>';
	return $o . '</ul>';
}
add_shortcode( 'ok_kennzahlen', 'oknrw_sc_kennzahlen' );

/* ---- [ok_laufband]: Titel von Sessions mit Stopp-Button ---- */
function oknrw_sc_laufband() {
	$d = oknrw_daten();
	if ( empty( $d['laufband'] ) ) {
		return oknrw_ohne_daten( 'ok_laufband' );
	}
	$liste = '';
	foreach ( $d['laufband'] as $titel ) {
		$liste .= '<li>' . esc_html( $titel ) . '</li>';
	}
	return '<div class="ok-marquee" role="region" aria-label="Sessions der letzten Barcamps"><div class="ok-marquee__viewport"><div class="ok-marquee__track"><ul class="ok-marquee__list">' . $liste . '</ul><ul class="ok-marquee__list" aria-hidden="true">' . $liste . '</ul></div></div><button class="ok-btn ok-btn--icon ok-marquee__toggle" type="button" aria-label="Laufband anhalten" aria-pressed="false">' . oknrw_icon( 'pause', 'ok-pause' ) . oknrw_icon( 'play', 'ok-play' ) . '</button></div>';
}
add_shortcode( 'ok_laufband', 'oknrw_sc_laufband' );

/* ---- [ok_themenfelder]: Kacheln mit Anteilsbalken; Zahl steht immer als Text daneben.
 * zahlen="nein" lässt Balken und Zahl weg (Startseite, Entscheidung 85). ---- */
function oknrw_sc_themenfelder( $atts ) {
	$a = shortcode_atts(
		array(
			'gruppe' => 'alle',
			'link'   => '/themen/',
			'ebene'  => '3',
			'zahlen' => 'ja',
		),
		$atts,
		'ok_themenfelder'
	);
	$d = oknrw_daten();
	if ( empty( $d['themen'] ) ) {
		return oknrw_ohne_daten( 'ok_themenfelder' );
	}
	$ebene  = in_array( $a['ebene'], array( '2', '3', '4' ), true ) ? $a['ebene'] : '3';
	$gesamt = (int) $d['runden_gesamt'];
	$zahlen = 'nein' !== $a['zahlen'];
	$raster = function ( $gruppe ) use ( $d, $a, $ebene, $gesamt, $zahlen ) {
		$o = '<div class="ok-bento">';
		foreach ( $d['themen'] as $t ) {
			if ( $t['gruppe'] !== $gruppe || empty( $t['name'] ) ) {
				continue;
			}
			$zahl = (int) $t['runden'] . ' von ' . $gesamt . ' Sessions' . ( $t['hinweis'] ? ', ' . $t['hinweis'] : '' );
			$o   .= '<a class="ok-tile ok-spot" href="' . esc_url( $a['link'] . ( '#' === $a['link'] ? '' : '#' . $t['anker'] ) ) . '">'
				. '<span class="ok-tile__icon">' . oknrw_icon( $t['icon'], $t['akzent'] ? 'ok-akzent' : '' ) . '</span>'
				. '<h' . $ebene . ' class="ok-tile__title">' . esc_html( $t['name'] ) . '</h' . $ebene . '>'
				. '<p class="ok-tile__text">' . esc_html( $t['text'] ) . '</p>'
				. ( $zahlen
					? '<span class="ok-anteil" aria-hidden="true"><i style="width:' . (int) round( $t['runden'] / $gesamt * 100 ) . '%"></i></span>'
						. '<span class="ok-tile__kicker">' . esc_html( $zahl ) . '</span>'
					: '' )
				. '</a>';
		}
		return $o . '</div>';
	};
	if ( 'kern' === $a['gruppe'] || 'gewachsen' === $a['gruppe'] ) {
		return $raster( $a['gruppe'] );
	}
	return '<p class="ok-kicker ok-kicker--sub">Kernfelder laut Satzung</p>' . $raster( 'kern' )
		. '<p class="ok-kicker ok-kicker--sub" style="margin-top:var(--ok-space-8)">Gewachsene Felder</p>' . $raster( 'gewachsen' );
}
add_shortcode( 'ok_themenfelder', 'oknrw_sc_themenfelder' );

/* ---- [ok_themenverlauf]: Tabelle Thema × Jahr mit fünf Wertstufen ---- */
function oknrw_stufe( $wert ) {
	if ( $wert <= 0 ) {
		return 0;
	}
	return $wert < 15 ? 1 : ( $wert < 30 ? 2 : ( $wert < 45 ? 3 : 4 ) );
}

function oknrw_sc_themenverlauf() {
	$d = oknrw_daten();
	if ( empty( $d['jahre'] ) || empty( $d['themen'] ) ) {
		return oknrw_ohne_daten( 'ok_themenverlauf' );
	}
	$jahre  = $d['jahre'];
	$spalten = count( $jahre ) + 1;
	$erstes = (int) $jahre[0]['jahr'];
	$letztes = (int) $jahre[ count( $jahre ) - 1 ]['jahr'];
	$kopf   = '<tr><th scope="col"><span class="ok-sr">Thema</span></th>';
	$n      = '<tr class="ok-verlauf__n"><th scope="row">Sessions (n)</th>';
	foreach ( $jahre as $j ) {
		$kopf .= '<th scope="col">' . (int) $j['jahr'] . '</th>';
		$n    .= '<td' . ( $j['runden'] < 15 ? ' class="is-wenig"' : '' ) . '>' . (int) $j['runden'] . '</td>';
	}
	$o  = '<div class="ok-verlauf"><p class="ok-verlauf__anzeige" aria-live="polite">Wert und Fallzahl erscheinen hier, wenn Sie auf ein Feld zeigen.</p>';
	$o .= '<div class="ok-verlauf__rahmen" role="region" aria-label="Themenverlauf, waagerecht scrollbar" tabindex="0"><table class="ok-verlauf__tabelle">';
	$o .= '<caption class="ok-sr">Anteil der Sessions je Thema und Jahr in Prozent, ' . $erstes . ' bis ' . $letztes . '</caption>';
	$o .= '<thead>' . $kopf . '</tr>' . $n . '</tr></thead>';
	foreach ( array( 'kern', 'gewachsen', 'weitere' ) as $gruppe ) {
		$o .= ( 'weitere' === $gruppe ) ? '<tbody class="ok-verlauf__weitere" id="verlauf-weitere">' : '<tbody>';
		$o .= '<tr class="ok-verlauf__gruppe"><th scope="colgroup" colspan="' . $spalten . '">' . esc_html( $d['gruppen'][ $gruppe ] ) . '</th></tr>';
		foreach ( $d['themen'] as $t ) {
			if ( $t['gruppe'] !== $gruppe ) {
				continue;
			}
			$o .= '<tr><th scope="row">' . esc_html( $t['kurz'] ) . ( ! empty( $t['neu'] ) ? '<span class="ok-neu">neu</span>' : '' ) . '</th>';
			foreach ( $t['anteile'] as $wert ) {
				$o .= '<td class="ok-verlauf__wert ok-verlauf__wert--' . oknrw_stufe( $wert ) . '">' . (int) $wert . '</td>';
			}
			$o .= '</tr>';
		}
		$o .= '</tbody>';
	}
	$o .= '</table></div>';
	$o .= '<ul class="ok-verlauf__legende"><li>Anteil der Sessions in Prozent:</li><li><i class="ok-verlauf__farbe ok-verlauf__wert--0"></i>0</li><li><i class="ok-verlauf__farbe ok-verlauf__wert--1"></i>1 bis 14</li><li><i class="ok-verlauf__farbe ok-verlauf__wert--2"></i>15 bis 29</li><li><i class="ok-verlauf__farbe ok-verlauf__wert--3"></i>30 bis 44</li><li><i class="ok-verlauf__farbe ok-verlauf__wert--4"></i>45 und mehr</li></ul>';
	$o .= '<p class="ok-verlauf__aktion"><button class="ok-btn ok-btn--secondary" type="button" aria-controls="verlauf-weitere" data-ok-verlauf-weitere hidden>Weitere Themen zeigen</button></p></div>';
	return $o;
}
add_shortcode( 'ok_themenverlauf', 'oknrw_sc_themenverlauf' );

/* ---- [ok_feldverlauf]: Säulen je Jahr für ein Themenfeld; gemeinsame Skala, Werte zusätzlich als Tabelle ---- */
function oknrw_sc_feldverlauf( $atts ) {
	$a = shortcode_atts( array( 'thema' => '' ), $atts, 'ok_feldverlauf' );
	$d = oknrw_daten();
	if ( empty( $d['jahre'] ) || empty( $d['themen'] ) ) {
		return oknrw_ohne_daten( 'ok_feldverlauf' );
	}
	$feld  = null;
	$hoch  = 0;
	foreach ( $d['themen'] as $t ) {
		if ( empty( $t['anker'] ) ) {
			continue;
		}
		$hoch = max( $hoch, max( $t['anteile'] ) );
		if ( $t['anker'] === $a['thema'] ) {
			$feld = $t;
		}
	}
	if ( null === $feld ) {
		return '<!-- ok_feldverlauf: Thema „' . esc_html( $a['thema'] ) . '“ nicht gefunden -->';
	}
	$skala  = max( 10, (int) ( ceil( $hoch / 10 ) * 10 ) );
	$jahre  = $d['jahre'];
	$gesamt = (int) $d['runden_gesamt'];
	$erstes = (int) $jahre[0]['jahr'];
	$letztes = (int) $jahre[ count( $jahre ) - 1 ]['jahr'];
	$max_i  = 0;
	foreach ( $feld['anteile'] as $i => $wert ) {
		if ( $wert > $feld['anteile'][ $max_i ] ) {
			$max_i = $i;
		}
	}
	$saeulen = '';
	$zeilen  = '';
	foreach ( $feld['anteile'] as $i => $wert ) {
		$jahr   = (int) $jahre[ $i ]['jahr'];
		$runden = (int) $jahre[ $i ]['runden'];
		$klasse = array();
		if ( 0 === (int) $wert ) {
			$klasse[] = 'is-null';
		}
		if ( $i === $max_i ) {
			$klasse[] = 'is-max';
		}
		$saeulen .= '<li' . ( $klasse ? ' class="' . implode( ' ', $klasse ) . '"' : '' )
			. ' style="--wert:' . oknrw_zahl( $wert / $skala * 100 ) . '%"'
			. ' data-wert="' . esc_attr( $jahr . ': ' . (int) $wert . ' % der ' . $runden . ' Sessions' ) . '">'
			. ( $i === $max_i ? '<b class="ok-feldverlauf__max">' . (int) $wert . ' %</b>' : '' ) . '</li>';
		$zeilen  .= '<tr><th scope="row">' . $jahr . '</th><td>' . (int) $wert . '</td><td>' . $runden . '</td></tr>';
	}
	$max_jahr   = (int) $jahre[ $max_i ]['jahr'];
	$max_runden = (int) $jahre[ $max_i ]['runden'];
	$name       = wp_strip_all_tags( str_replace( "\u{00AD}", '', $feld['name'] ) );
	$o  = '<figure class="ok-feldverlauf">';
	$o .= '<p class="ok-feldverlauf__zahl"><strong>' . (int) $feld['runden'] . '</strong>von ' . $gesamt . ' Sessions, ' . $erstes . ' bis ' . $letztes . '</p>';
	$o .= '<div class="ok-feldverlauf__diagramm" aria-hidden="true"><span class="ok-feldverlauf__skala">' . $skala . ' %</span>';
	$o .= '<ol class="ok-feldverlauf__saeulen" style="--n:' . count( $feld['anteile'] ) . '">' . $saeulen . '</ol>';
	$o .= '<div class="ok-feldverlauf__achse"><span>' . $erstes . '</span><span>' . $letztes . '</span></div></div>';
	$o .= '<figcaption class="ok-feldverlauf__text">Anteil der Sessions je Jahr. Höchster Anteil ' . $max_jahr . ': ' . (int) $feld['anteile'][ $max_i ] . ' Prozent der ' . $max_runden . ' Sessions.</figcaption>';
	$o .= '<div class="ok-sr"><table><caption>' . esc_html( $name ) . ': Anteil der Sessions je Jahr</caption>'
		. '<thead><tr><th scope="col">Jahr</th><th scope="col">Anteil in Prozent</th><th scope="col">Sessions insgesamt</th></tr></thead>'
		. '<tbody>' . $zeilen . '</tbody></table></div>';
	return $o . '</figure>';
}
add_shortcode( 'ok_feldverlauf', 'oknrw_sc_feldverlauf' );

/* ---- [ok_chronik]: Barcamp-Mottos auf einer Linie ----
   Attribute: von, bis (Jahre eingrenzen), links="1" (Motto verlinkt auf die Seite des Jahres, Feld „seite“).
   Den roten Punkt bekommt das jüngste Jahr nur, wenn die Reihe bis zum jüngsten Jahr der Daten reicht. */
function oknrw_sc_chronik( $atts = array() ) {
	$a = shortcode_atts( array( 'von' => '', 'bis' => '', 'links' => '', 'zahlen' => 'ja' ), $atts, 'ok_chronik' );
	$d = oknrw_daten();
	if ( empty( $d['jahre'] ) ) {
		return oknrw_ohne_daten( 'ok_chronik' );
	}
	$alle   = $d['jahre'];
	$juengstes = (int) $alle[ count( $alle ) - 1 ]['jahr'];
	$jahre  = array_values(
		array_filter(
			$alle,
			function ( $j ) use ( $a ) {
				$y = (int) $j['jahr'];
				return ( '' === $a['von'] || $y >= (int) $a['von'] ) && ( '' === $a['bis'] || $y <= (int) $a['bis'] );
			}
		)
	);
	if ( empty( $jahre ) ) {
		return '';
	}
	$letztes = count( $jahre ) - 1;
	$aktuell = (int) $jahre[ $letztes ]['jahr'] === $juengstes;
	$links   = '1' === (string) $a['links'];
	$zahlen  = 'nein' !== $a['zahlen'];
	$o       = '<ol class="ok-chronik" aria-label="Mottos der Barcamps ' . (int) $jahre[0]['jahr'] . ' bis ' . (int) $jahre[ $letztes ]['jahr'] . '">';
	foreach ( $jahre as $i => $j ) {
		$motto = esc_html( $j['motto'] );
		if ( $links && ! empty( $j['seite'] ) ) {
			$motto = '<a class="ok-link" href="' . esc_url( $j['seite'] ) . '">' . $motto . '</a>';
		}
		$o .= '<li' . ( $aktuell && $i === $letztes ? ' class="is-aktuell"' : '' ) . '><span class="ok-chronik__jahr">' . (int) $j['jahr'] . '</span><p class="ok-chronik__motto">' . $motto . '</p><span class="ok-small">' . esc_html( $j['ort'] ) . ( $zahlen ? ' · ' . (int) $j['runden'] . ' Sessions' : '' ) . '</span></li>';
	}
	return $o . '</ol>';
}
add_shortcode( 'ok_chronik', 'oknrw_sc_chronik' );

/* ---- [ok_veranstaltungen]: Jahresliste mit gleich benannten Verweisen (Entscheidung 88) ----
   Attribute: von, bis (Jahre eingrenzen). Daten: daten/veranstaltungen.json, jüngste Veranstaltung zuerst.
   Fehlende Ziele entfallen und werden nicht ersetzt. Die Beiträge stehen in einem Aufklapper ohne JavaScript. */
function oknrw_veranstaltungen() {
	static $liste = null;
	if ( null === $liste ) {
		$datei = get_stylesheet_directory() . '/daten/veranstaltungen.json';
		$daten = is_readable( $datei ) ? json_decode( file_get_contents( $datei ), true ) : null;
		$liste = isset( $daten['veranstaltungen'] ) && is_array( $daten['veranstaltungen'] ) ? $daten['veranstaltungen'] : array();
	}
	return $liste;
}

function oknrw_sc_veranstaltungen( $atts = array() ) {
	$a     = shortcode_atts( array( 'von' => '', 'bis' => '' ), $atts, 'ok_veranstaltungen' );
	$liste = oknrw_veranstaltungen();
	if ( ! $liste ) {
		return '<!-- ok_veranstaltungen: daten/veranstaltungen.json fehlt oder ist ungültig -->';
	}
	$arten  = array(
		'sessions'    => 'Sessions',
		'rueckblende' => 'Rückblende',
		'sammelband'  => 'Sammelband',
	);
	$zeilen = '';
	foreach ( $liste as $v ) {
		$jahr = (int) $v['jahr'];
		if ( ( '' !== $a['von'] && $jahr < (int) $a['von'] ) || ( '' !== $a['bis'] && $jahr > (int) $a['bis'] ) ) {
			continue;
		}
		// Unsichtbarer Zusatz, damit gleichlautende Links für Screenreader unterscheidbar sind.
		$zusatz = '<span class="ok-sr">, ' . esc_html( $v['art'] . ' ' . $jahr ) . '</span>';
		$motto  = esc_html( $v['motto'] );
		if ( ! empty( $v['seite'] ) ) {
			$motto = '<a class="ok-link" href="' . esc_url( $v['seite'] ) . '">' . $motto . '</a>';
		}
		$verweise = '';
		foreach ( $arten as $feld => $name ) {
			if ( ! empty( $v[ $feld ] ) ) {
				$verweise .= '<li><a class="ok-link" href="' . esc_url( $v[ $feld ] ) . '">' . $name . $zusatz . '</a></li>';
			}
		}
		if ( ! empty( $v['beitraege'] ) ) {
			$eintraege = '';
			foreach ( $v['beitraege'] as $b ) {
				$eintraege .= '<li><a class="ok-link" href="' . esc_url( $b['url'] ) . '">' . esc_html( $b['titel'] ) . '</a></li>';
			}
			$verweise .= '<li class="ok-jahresliste__beitraege"><details><summary>Beiträge (' . count( $v['beitraege'] ) . ')' . $zusatz . oknrw_icon( 'chevron-down' ) . '</summary><ul>' . $eintraege . '</ul></details></li>';
		}
		$zeilen .= '<li class="ok-jahresliste__zeile"><span class="ok-jahresliste__jahr">' . $jahr . '</span>'
			. '<div><h3 class="ok-jahresliste__motto">' . $motto . '</h3>'
			. '<p class="ok-small ok-jahresliste__meta">' . esc_html( $v['art'] . ' · ' . $v['datum'] . ' · ' . $v['ort'] ) . '</p></div>'
			. ( $verweise ? '<ul class="ok-jahresliste__verweise">' . $verweise . '</ul>' : '' ) . '</li>';
	}
	return $zeilen ? '<ol class="ok-jahresliste" aria-label="Veranstaltungen nach Jahr, neueste zuerst">' . $zeilen . '</ol>' : '';
}
add_shortcode( 'ok_veranstaltungen', 'oknrw_sc_veranstaltungen' );

/* ---- [ok_kalenderblatt]: Termin als Grafik (aria-hidden); das Datum gehört zusätzlich in den Text ---- */
function oknrw_sc_kalenderblatt( $atts ) {
	$a = shortcode_atts(
		array(
			'datum'  => '',
			'kicker' => 'Save the Date',
			'notiz'  => '',
		),
		$atts,
		'ok_kalenderblatt'
	);
	$tag = DateTimeImmutable::createFromFormat( '!Y-m-d', $a['datum'] );
	if ( ! $tag ) {
		return '<!-- ok_kalenderblatt: datum im Format JJJJ-MM-TT angeben -->';
	}
	$monate    = array( 1 => 'Januar', 'Februar', 'März', 'April', 'Mai', 'Juni', 'Juli', 'August', 'September', 'Oktober', 'November', 'Dezember' );
	$wochentag = array( 1 => 'Montag', 'Dienstag', 'Mittwoch', 'Donnerstag', 'Freitag', 'Samstag', 'Sonntag' );
	$erster    = $tag->modify( 'first day of this month' );
	$tage      = (int) $tag->format( 't' );
	$nummer    = (int) $tag->format( 'j' );
	$blatt     = '<b>Mo</b><b>Di</b><b>Mi</b><b>Do</b><b>Fr</b><b>Sa</b><b>So</b>' . str_repeat( '<span></span>', (int) $erster->format( 'N' ) - 1 );
	for ( $i = 1; $i <= $tage; $i++ ) {
		$blatt .= ( $i === $nummer ) ? '<i class="is-tag">' . $i . '</i>' : '<i></i>';
	}
	$o  = '<div class="ok-collage"><div class="ok-kalender" aria-hidden="true">';
	$o .= '<div class="ok-kalender__tag"><span class="ok-kalender__zahl">' . $nummer . '</span><span>' . $monate[ (int) $tag->format( 'n' ) ] . ' ' . $tag->format( 'Y' ) . '</span><span class="ok-small">' . $wochentag[ (int) $tag->format( 'N' ) ] . '</span></div>';
	$o .= '<div class="ok-kalender__monat">' . $blatt . '</div></div>';
	if ( '' !== $a['notiz'] ) {
		$o .= '<div class="ok-notiz"><span class="ok-small ok-notiz__kicker">' . esc_html( $a['kicker'] ) . '</span><b class="ok-notiz__titel">' . esc_html( $a['notiz'] ) . '</b></div>';
	}
	return $o . '</div>';
}
add_shortcode( 'ok_kalenderblatt', 'oknrw_sc_kalenderblatt' );
