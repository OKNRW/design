<?php
/**
 * Einheitlicher Seitenkopf (Version 0.14, Entscheidung 74).
 *
 * Seiten mit eigenem Kopf (BeBuilder-Bereich ok-section--hero) beginnen mit Kicker, h1 und Einleitung.
 * Alle übrigen Seiten zeigen den Seitentitel von Betheme (#Subheader); die Brücke (2.12) gestaltet ihn
 * genauso. Den Kicker darüber setzt diese Datei als CSS-Variable --ok-kopf-bereich: der Menübereich der
 * Seite (Barcamp, Themen, Projekte, Blog, Institut), bestimmt über die oberste Elternseite. Heißt die
 * Seite selbst wie ihr Bereich, steht dort „Offene Kommunen.NRW“.
 * Zuordnung ändern: Filter oknrw_kopf_bereiche (Slug der obersten Seite => Bereich) und oknrw_kopf_bereich.
 */

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Menübereich der aktuellen Ansicht.
 */
function oknrw_child_kopf_bereich() {
	$standard = 'Offene Kommunen.NRW';
	$bereich  = $standard;

	if (is_search()) {
		$bereich = 'Suche';
	} elseif (is_home() || is_archive() || is_singular('post')) {
		$bereich = 'Blog';
	} elseif (is_page()) {
		$id        = get_queried_object_id();
		$vorfahren = get_post_ancestors($id);
		$oberste   = $vorfahren ? end($vorfahren) : $id;
		$slug      = (string) get_post_field('post_name', $oberste);

		$bereiche = apply_filters('oknrw_kopf_bereiche', array(
			'oknrw-barcamp'              => 'Barcamp',
			'veranstaltungen'            => 'Barcamp',
			'vergangene-veranstaltungen' => 'Barcamp',
			'material-barcamp'           => 'Barcamp',
			'session-einreichen-danke'   => 'Barcamp',
			'sessionboard'               => 'Barcamp',
			'themen'                     => 'Themen',
			'wissensarchiv'              => 'Themen',
			'projekte'                   => 'Projekte',
			'o-mat-nrw'                  => 'Projekte',
			'science-tracks-sammelbaende' => 'Projekte',
			'open-government-manifest-nrw' => 'Projekte',
			'blog'                       => 'Blog',
			'institut'                   => 'Institut',
			'kontakt'                    => 'Institut',
			'transparenzinformationen'   => 'Institut',
			'newsletter'                 => 'Institut',
			'cookie-richtlinie-eu'       => 'Institut',
			'feedback'                   => 'Institut',
		));
		if (isset($bereiche[$slug])) {
			$bereich = $bereiche[$slug];
		}
		// Kein Kicker, der die Überschrift wiederholt (z. B. Seite „Blog“ im Bereich Blog).
		if (0 === strcasecmp(trim(wp_strip_all_tags(get_the_title($id))), $bereich)) {
			$bereich = $standard;
		}
	}

	return (string) apply_filters('oknrw_kopf_bereich', $bereich);
}

add_action('wp_head', function () {
	if (is_admin()) {
		return;
	}
	// Nur Buchstaben, Ziffern, Leerzeichen, Punkt und Bindestrich: der Text steht in einer CSS-Zeichenkette.
	$text = preg_replace('/[^\p{L}\p{N} .\-]/u', '', wp_strip_all_tags(oknrw_child_kopf_bereich()));
	echo '<style id="ok-kopf-bereich">:root{--ok-kopf-bereich:"' . $text . '"}</style>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput -- oben auf sichere Zeichen beschränkt.
}, 20);
