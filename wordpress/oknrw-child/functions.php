<?php
/**
 * OKNRW Child-Theme für Betheme.
 *
 * Lädt das Designsystem (assets/, beim Build aus dist/, js/ und fonts/ kopiert)
 * und die Brücken-Datei css/oknrw-betheme.css nach den Stilen von Betheme.
 * Schriften kommen nur aus dem Designsystem: keine Betheme-Schriften, keine Google Fonts.
 */

if (!defined('ABSPATH')) {
	exit;
}

// Aktualisierung aus GitHub-Releases.
require_once __DIR__ . '/inc/update.php';

// Datenbausteine als Shortcodes für BeBuilder (Kennzahlen, Laufband, Themenfelder, Themenverlauf, Chronik, Kalenderblatt).
require_once __DIR__ . '/inc/bausteine.php';

// Abschluss unter Blogbeiträgen: Autorenzeile, weitere Beiträge, Newsletter (Version 0.11).
require_once __DIR__ . '/inc/beitrag.php';

// Feld „Gastautor*in“ für Blogbeiträge (Version 0.25).
require_once __DIR__ . '/inc/gastautor.php';

// Kopfbereich als schwebende Karte: Mitmachen im Menü, Schreibweise der Menüpunkte, schwebender Kopf (Version 0.12).
require_once __DIR__ . '/inc/kopf.php';

// Fußbereich als Abschlusskarte statt des Betheme-Fußbereichs, nur in der Standardsprache (Version 0.13).
require_once __DIR__ . '/inc/fuss.php';

// Einheitlicher Seitenkopf: Kicker mit dem Menübereich über dem Seitentitel von Betheme (Version 0.14).
require_once __DIR__ . '/inc/seitenkopf.php';

// HTML-Seiten nicht 30 Tage im Browser zwischenspeichern (Version 0.23.1, Entscheidung 91).
require_once __DIR__ . '/inc/zwischenspeicher.php';

// Anmeldefeld für WordPress als Shortcode ok_login (Version 0.22).
require_once __DIR__ . '/inc/anmeldung.php';

// Suche: Lupe im Kopf, Shortcode ok_suche, Abfrage für search.php, interne Seiten ausgenommen (Version 0.23).
require_once __DIR__ . '/inc/suche.php';

// Alte Adressen der Veranstaltungsseiten samt Unterseiten (ab 0.25.3).
require_once __DIR__ . '/inc/umleitung.php';

/**
 * Designsystem nach Betheme laden, damit die Brücken-Datei bei gleicher Spezifität gewinnt.
 * Betheme-Handles (be.min.css, static.css) werden nur als Abhängigkeit gesetzt, wenn sie
 * registriert sind; sonst würde WordPress die eigenen Dateien gar nicht ausgeben.
 */
add_action('wp_enqueue_scripts', function () {
	$uri = get_stylesheet_directory_uri();
	$ver = wp_get_theme()->get('Version');

	$deps = array();
	foreach (array('mfn-be', 'mfn-static') as $handle) {
		if (wp_style_is($handle, 'registered')) {
			$deps[] = $handle;
		}
	}

	wp_enqueue_style('oknrw', $uri . '/assets/css/oknrw.css', $deps, $ver);
	wp_enqueue_style('oknrw-betheme', $uri . '/css/oknrw-betheme.css', array('oknrw'), $ver);

	// Ergänzt nur Verhalten; Inhalte bleiben ohne JavaScript bedienbar.
	wp_enqueue_script('oknrw', $uri . '/assets/js/oknrw.js', array(), $ver, array(
		'in_footer' => true,
		'strategy'  => 'defer',
	));
}, 99);

/**
 * Schriften nur aus dem Designsystem (Entscheidungen 16 und 35).
 * Entfernt Stylesheets von Google Fonts und die lokalen Schriften von Betheme
 * (uploads/betheme/fonts/mfn-local-fonts.css), die sonst doppelt geladen würden.
 * Läuft unmittelbar vor der Ausgabe, damit auch spät eingereihte Stylesheets erfasst werden.
 */
add_action('wp_print_styles', function () {
	$styles = wp_styles();
	foreach ($styles->queue as $handle) {
		$src = isset($styles->registered[$handle]) ? (string) $styles->registered[$handle]->src : '';
		if (strpos($src, 'fonts.googleapis.com') !== false || strpos($src, '/betheme/fonts/mfn-local-fonts.css') !== false) {
			wp_dequeue_style($handle);
		}
	}
}, 100);

/**
 * Keine Verbindungshinweise (preconnect, dns-prefetch) zu Google Fonts.
 */
add_filter('wp_resource_hints', function ($urls) {
	return array_values(array_filter($urls, function ($url) {
		$href = is_array($url) ? (isset($url['href']) ? $url['href'] : '') : (string) $url;
		return strpos($href, 'fonts.googleapis.com') === false && strpos($href, 'fonts.gstatic.com') === false;
	}));
}, 100);

/**
 * Deutsche Bedienbeschriftungen für Screenreader.
 * Betheme gibt einige aria-label nur auf Englisch aus. Übersetzbare Texte (laut betheme.pot)
 * werden über gettext ersetzt, und nur dann, wenn keine Übersetzung vorliegt.
 */
function oknrw_child_beschriftungen() {
	return array(
		'Toggle submenu'    => 'Untermenü öffnen',
		'mobile menu'       => 'Menü',
		'responsive menu'   => 'Menü',
		'menu close icon'   => 'Menü schließen',
		'close menu'        => 'Menü schließen',
		'Main menu'         => 'Hauptmenü',
		'main menu'         => 'Hauptmenü',
		'extras menu'       => 'Zusatzmenü',
		'language menu'     => 'Sprachauswahl',
		'search icon'       => 'Suche öffnen',
		'search submit icon'=> 'Suchen',
		'Search'            => 'Suchen',
		'Close'             => 'Schließen',
		'RSS icon'          => 'RSS-Feed',
		'See all results'   => 'Alle Ergebnisse anzeigen',
	);
}

add_filter('gettext', function ($translation, $text, $domain) {
	static $map = null;
	if (null === $map) {
		$map = oknrw_child_beschriftungen();
	}
	if ($translation === $text && isset($map[$text])) {
		return $map[$text];
	}
	return $translation;
}, 20, 3);

/**
 * Beschriftungen, die Betheme fest auf Englisch ausgibt (nicht übersetzbar):
 * „Mastodon icon“, „Facebook icon“ usw. an den Social-Icons und „Back to top icon“.
 * Kleines Skript nach oknrw.js; ohne JavaScript bleibt die englische Beschriftung stehen.
 */
add_action('wp_enqueue_scripts', function () {
	$js = <<<'JS'
(function () {
	function beschriften() {
		document.querySelectorAll('.social a[aria-label$=" icon"]').forEach(function (a) {
			a.setAttribute('aria-label', a.getAttribute('aria-label').replace(/ icon$/, ''));
		});
		document.querySelectorAll('[aria-label="Back to top icon"]').forEach(function (a) {
			a.setAttribute('aria-label', 'Nach oben');
		});
	}
	if (document.readyState !== 'loading') {
		beschriften();
	} else {
		document.addEventListener('DOMContentLoaded', beschriften);
	}
})();
JS;
	wp_add_inline_script('oknrw', $js);
}, 100);
