<?php
/**
 * HTML-Seiten nicht im Browser zwischenspeichern (Version 0.23.1, Entscheidung 91).
 *
 * Der Server von oknrw.de versieht jede Antwort ohne eigene Angabe mit „Cache-Control: max-age=2592000“
 * (30 Tage). Für Bilder, CSS und Skripte ist das richtig. Bei HTML-Seiten sehen Besucherinnen und Besucher
 * dadurch nach einer Änderung wochenlang die alte Fassung. Diese Datei setzt für Seiten, Beiträge und Feeds
 * eine eigene Angabe: Der Browser fragt bei jedem Besuch nach. Der Seiten-Cache auf dem Server (LiteSpeed)
 * bleibt davon unberührt; er richtet sich nach „X-LiteSpeed-Cache-Control“.
 *
 * „Expires“ wird mitgesetzt, weil der Server seine 30 Tage nur dann weglässt, wenn die Antwort schon ein
 * Ablaufdatum trägt. Angemeldete Personen bekommen von WordPress bereits eigene Angaben; die bleiben.
 * Abschalten: add_filter('oknrw_html_nicht_zwischenspeichern', '__return_false');
 */

if (!defined('ABSPATH')) {
	exit;
}

add_filter('wp_headers', function ($kopfzeilen) {
	if (!apply_filters('oknrw_html_nicht_zwischenspeichern', true)) {
		return $kopfzeilen;
	}
	foreach (array_keys($kopfzeilen) as $name) {
		if (strtolower($name) === 'cache-control') {
			return $kopfzeilen;
		}
	}
	$kopfzeilen['Cache-Control'] = 'no-cache, must-revalidate, max-age=0';
	$kopfzeilen['Expires']       = 'Wed, 11 Jan 1984 05:00:00 GMT';
	return $kopfzeilen;
});
