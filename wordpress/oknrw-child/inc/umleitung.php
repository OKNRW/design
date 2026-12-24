<?php
/**
 * Alte Adressen der Veranstaltungsseiten (ab 0.25.3).
 *
 * Veranstaltungsseiten ziehen nach dem Barcamp von /veranstaltungen/ zu /vergangene-veranstaltungen/.
 * WordPress leitet danach nur die Seite selbst um, nicht ihre Unterseiten (z. B. den Sessionplan).
 * Greift nur, wenn die aufgerufene Adresse sonst „Nicht gefunden“ ergäbe und das Ziel veröffentlicht ist.
 *
 * @package oknrw-child
 */

if (!defined('ABSPATH')) {
	exit;
}

/** Neuer Seitenpfad zu einer alten Adresse, sonst leer. */
function oknrw_umleitung_ziel($adresse) {
	$pfad = trim((string) wp_parse_url($adresse, PHP_URL_PATH), '/');
	if (!preg_match('#^veranstaltungen/(?:vergangene-veranstaltungen/)?(offene-kommunen-nrw-[a-z0-9/_-]+)$#', $pfad, $treffer)) {
		return '';
	}
	return 'vergangene-veranstaltungen/' . $treffer[1];
}

add_action('template_redirect', function () {
	if (!is_404() || empty($_SERVER['REQUEST_URI'])) {
		return;
	}
	$ziel  = oknrw_umleitung_ziel(wp_unslash($_SERVER['REQUEST_URI']));
	$seite = '' !== $ziel ? get_page_by_path($ziel) : null;
	if ($seite && 'publish' === $seite->post_status) {
		wp_safe_redirect(get_permalink($seite), 301);
		exit;
	}
}, 5);
