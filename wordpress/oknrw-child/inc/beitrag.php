<?php
/**
 * Kopf über (0.24, Entscheidung 96) und Abschluss unter jedem Blogbeitrag (0.11, Entscheidung 68).
 *
 * Betheme gibt Einzelbeiträge mit seiner eigenen Vorlage aus. Die Lesespalte stellt die Brücke
 * (css/oknrw-betheme.css, Teil 4) ein. Diese Datei ergänzt am Ende des Inhalts:
 *   1. eine Autorenzeile (statt des Autorenkastens von Betheme),
 *   2. drei weitere Beiträge als Karten wie components/Beitragskarte.html,
 *   3. den Hinweis auf Newsletter und Matrix wie der Seitenabschluss anderer Seiten.
 * Vor dem Inhalt steht der Kopf mit Titel, Autor*in und Datum links und Beitragsbild rechts; die Brücke blendet
 * dafür Titel, Datum und Bild von Betheme aus.
 * Außerdem bekommen Übersichten (Element Blog) Beitragsbilder ohne Beschnitt (am Ende der Datei).
 * Markup wie examples/beitrag.html. Die Ausgabe enthält keine Zeilenumbrüche, damit kein
 * wpautop dazwischenkommt.
 *
 * @package oknrw-child
 */

defined( 'ABSPATH' ) || exit;

/**
 * Gilt die Ausgabe dem Hauptinhalt des aufgerufenen Beitrags?
 * Nicht in Feeds, Anreißern, der REST-Schnittstelle oder Nebenabfragen.
 */
function oknrw_beitrag_ist_hauptinhalt() {
	return is_singular( 'post' )
		&& in_the_loop()
		&& is_main_query()
		&& ! is_feed()
		&& ! doing_filter( 'get_the_excerpt' )
		&& get_the_ID() === get_queried_object_id();
}

/**
 * Kategorie für das Badge einer Karte. Die Standardkategorie („Blog“) trägt alle Beiträge
 * und unterscheidet nichts; sie entfällt.
 */
function oknrw_beitrag_kategorie( $post_id ) {
	$standard = (int) get_option( 'default_category' );
	foreach ( get_the_category( $post_id ) as $kategorie ) {
		if ( (int) $kategorie->term_id !== $standard ) {
			return $kategorie->name;
		}
	}
	return '';
}

/** Anreißer ohne den Filter the_content (sonst liefe dieser Abschluss erneut). */
function oknrw_beitrag_anreisser( $post ) {
	$text = has_excerpt( $post ) ? $post->post_excerpt : strip_shortcodes( $post->post_content );
	return wp_trim_words( wp_strip_all_tags( $text ), 22, ' …' );
}

/** Eine Beitragskarte (.ok-card). */
function oknrw_beitrag_karte( $post ) {
	$link  = get_permalink( $post );
	$bild  = get_the_post_thumbnail( $post, 'medium_large', array( 'alt' => '', 'loading' => 'lazy' ) );
	$kat   = oknrw_beitrag_kategorie( $post->ID );
	$o     = '<article class="ok-card">';
	if ( $bild ) {
		$o .= '<div class="ok-card__media">' . $bild . '</div>';
	}
	$o .= '<div class="ok-card__body"><div class="ok-card__meta">';
	if ( '' !== $kat ) {
		$o .= '<span class="ok-badge">' . esc_html( $kat ) . '</span>';
	}
	$o .= '<time datetime="' . esc_attr( get_the_date( 'Y-m-d', $post ) ) . '">' . esc_html( get_the_date( '', $post ) ) . '</time></div>';
	$o .= '<h3 class="ok-card__title"><a href="' . esc_url( $link ) . '">' . esc_html( get_the_title( $post ) ) . '</a></h3>';
	$o .= '<p class="ok-card__text">' . esc_html( oknrw_beitrag_anreisser( $post ) ) . '</p>';
	return $o . '</div></article>';
}

/** Name aus dem Feld „Gastautor*in“ (inc/gastautor.php); leer, wenn das WordPress-Konto gilt. */
function oknrw_beitrag_gastautor( $post ) {
	return trim( (string) get_post_meta( $post->ID, '_oknrw_gastautor', true ) );
}

/** Autorenzeile mit Bild, Name und Beschreibung aus dem Benutzerprofil; bei Gastbeiträgen nur der Name. */
function oknrw_beitrag_autor( $post ) {
	$gast = oknrw_beitrag_gastautor( $post );
	if ( '' !== $gast ) {
		return '<div class="ok-autor"><div><p class="ok-autor__name">' . esc_html( $gast ) . '</p><p class="ok-autor__text">Gastbeitrag</p></div></div>';
	}
	$id   = (int) $post->post_author;
	$name = get_the_author_meta( 'display_name', $id );
	if ( '' === $name ) {
		return '';
	}
	$text = get_the_author_meta( 'description', $id );
	$o    = '<div class="ok-autor">' . get_avatar( $id, 64, '', '', array( 'class' => 'ok-autor__bild' ) );
	$o   .= '<div><p class="ok-autor__name"><a href="' . esc_url( get_author_posts_url( $id ) ) . '">' . esc_html( $name ) . '</a></p>';
	if ( '' !== $text ) {
		$o .= '<p class="ok-autor__text">' . esc_html( $text ) . '</p>';
	}
	return $o . '</div></div>';
}

/** Der ganze Abschluss: Autorenzeile, weitere Beiträge, Newsletter und Matrix. */
function oknrw_beitrag_abschluss( $post ) {
	$pfeil   = oknrw_icon( 'arrow-right' );
	$weitere = get_posts(
		array(
			'numberposts'         => 3,
			'post__not_in'        => array( $post->ID ),
			'ignore_sticky_posts' => true,
			'suppress_filters'    => false, // WPML: nur Beiträge in der Sprache der Seite.
		)
	);
	$o = '<div class="ok-beitrag-abschluss">' . oknrw_beitrag_autor( $post );
	if ( $weitere ) {
		$o .= '<section class="ok-section ok-section--knapp" aria-labelledby="ok-weitere-t"><div class="ok-section__inner">';
		$o .= '<p class="ok-kicker">Weiterlesen</p><h2 id="ok-weitere-t" class="ok-h2">Weitere Beiträge</h2>';
		$o .= '<div class="ok-grid" style="margin-top:var(--ok-space-8)">';
		foreach ( $weitere as $w ) {
			$o .= oknrw_beitrag_karte( $w );
		}
		$o .= '</div><p style="margin:var(--ok-space-8) 0 0"><a class="ok-link ok-link--arrow" href="' . esc_url( home_url( '/blog/' ) ) . '">Alle Beiträge' . $pfeil . '</a></p>';
		$o .= '</div></section>';
	}
	$o .= '<section class="ok-section ok-section--flaeche ok-section--abschluss" aria-labelledby="ok-newsletter-t"><div class="ok-punktfeld" aria-hidden="true"></div><div class="ok-section__inner">';
	$o .= '<p class="ok-kicker">Auf dem Laufenden bleiben</p><h2 id="ok-newsletter-t" class="ok-h2">Neue Beiträge per E-Mail</h2>';
	$o .= '<p class="ok-lead" style="margin:var(--ok-space-4) 0 0;max-width:560px">Neue Beiträge und Termine kündigen wir im Newsletter an. Austausch gibt es im Matrix-Raum des Barcamps.</p>';
	$o .= '<div class="ok-row" style="margin-top:var(--ok-space-8)"><a class="ok-btn ok-btn--primary" href="' . esc_url( home_url( '/newsletter/' ) ) . '">Newsletter abonnieren' . $pfeil . '</a>';
	$o .= '<a class="ok-btn ok-btn--secondary" href="https://matrix.to/#/#oknrw-barcamp:matrix.org">Matrix beitreten</a></div>';
	$o .= '</div></section></div>';
	return $o;
}

/** Kopf des Beitrags (.ok-beitragskopf): Titel, Name und Datum, daneben das Beitragsbild. */
function oknrw_beitrag_kopf( $post ) {
	$autor = (int) $post->post_author;
	$gast  = oknrw_beitrag_gastautor( $post );
	$name  = '' !== $gast ? $gast : get_the_author_meta( 'display_name', $autor );
	// data-no-lazy: Das Bild steht im sichtbaren Bereich, LiteSpeed soll es sofort laden.
	$bild  = get_the_post_thumbnail(
		$post,
		'large',
		array(
			'loading'       => 'eager',
			'fetchpriority' => 'high',
			'data-no-lazy'  => '1',
			'sizes'         => '(min-width: 1240px) 574px, (min-width: 960px) 434px, (min-width: 768px) 684px, calc(100vw - 48px)',
		)
	);
	$o  = '<header class="ok-beitragskopf' . ( $bild ? '' : ' ok-beitragskopf--ohne-bild' ) . '"><div class="ok-punktfeld" aria-hidden="true"></div>';
	$o .= '<div class="ok-beitragskopf__inner"><div><p class="ok-kicker">Blog</p>';
	$o .= '<h1 class="ok-beitragskopf__titel">' . wp_kses_post( get_the_title( $post ) ) . '</h1><div class="ok-beitragskopf__meta">';
	if ( '' === $gast && '' !== $name ) { // Gastbeiträge ohne Porträt: Das Bild gehört zum Konto.
		$o .= get_avatar( $autor, 40, '', '', array( 'extra_attr' => 'data-no-lazy="1"' ) );
	}
	$o .= '<div>';
	if ( '' !== $name ) {
		$o .= '<span class="ok-beitragskopf__name">' . esc_html( $name ) . '</span>';
	}
	$o .= '<time datetime="' . esc_attr( get_the_date( 'Y-m-d', $post ) ) . '">' . esc_html( get_the_date( '', $post ) ) . '</time></div></div></div>';
	if ( $bild ) {
		$o .= '<figure class="ok-beitragskopf__bild">' . $bild . '</figure>';
	}
	return $o . '</div></header>';
}

/*
 * Kopf zu Beginn der Hauptschleife ausgeben, also im Inhaltsbereich vor dem Beitrag. Schleifen im <head>
 * (z. B. von Plugins) zählen nicht; der Kopf erscheint höchstens einmal.
 */
add_action(
	'loop_start',
	function ( $abfrage ) {
		static $ausgegeben = false;
		if ( $ausgegeben || ! $abfrage->is_main_query() || ! is_singular( 'post' ) || is_feed() || is_embed() || ! did_action( 'wp_head' ) || doing_action( 'wp_head' ) ) {
			return;
		}
		$post = get_queried_object();
		if ( ! $post instanceof WP_Post ) {
			return;
		}
		$ausgegeben = true;
		echo oknrw_beitrag_kopf( $post ); // phpcs:ignore WordPress.Security.EscapeOutput -- Teile oben maskiert.
	}
);

/* Am Ende des Inhalts anhängen; nach wpautop (Priorität 10), damit das Markup unberührt bleibt. */
add_filter(
	'the_content',
	function ( $inhalt ) {
		static $laeuft = false;
		if ( $laeuft || ! oknrw_beitrag_ist_hauptinhalt() ) {
			return $inhalt;
		}
		$laeuft = true;
		$inhalt .= oknrw_beitrag_abschluss( get_post() );
		$laeuft = false;
		return $inhalt;
	},
	20
);

/* Körperklasse, damit die Brücke den Autorenkasten von Betheme ausblendet (Teil 4.4). */
add_filter(
	'body_class',
	function ( $klassen ) {
		if ( is_singular( 'post' ) ) {
			$klassen[] = 'ok-mit-abschluss';
		}
		return $klassen;
	}
);

/*
 * Beitragsbilder in Übersichten ungeschnitten. Das Element Blog von Betheme fragt eine
 * Bildgröße von 960 × 750 px mit Beschnitt an; Beitragsbilder sind 16:9 und verlieren dabei
 * links und rechts Text. Statt dieser Größe kommt „large“ (ohne Beschnitt); das Seitenverhältnis
 * 16:9 setzt die Brücke (Teil 3.13). Erkannt wird die Größe an ihren Maßen, nicht am Namen.
 */
add_filter(
	'post_thumbnail_size',
	function ( $groesse ) {
		if ( ! is_string( $groesse ) ) {
			return $groesse;
		}
		$groessen = wp_get_registered_image_subsizes();
		if ( isset( $groessen[ $groesse ] ) && 960 === (int) $groessen[ $groesse ]['width'] && 750 === (int) $groessen[ $groesse ]['height'] && $groessen[ $groesse ]['crop'] ) {
			return 'large';
		}
		return $groesse;
	}
);
