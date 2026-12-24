<?php
/**
 * Kopfbereich als schwebende Karte (Version 0.12, Entscheidung 69).
 *
 * - Menüpunkte der ersten Ebene im Hauptmenü in normaler Schreibweise statt in Großbuchstaben
 *   („OPEN GOVERNMENT“ → „Open Government“). Besser ist es, die Menüpunkte in WordPress umzubenennen;
 *   dann greift dieser Filter nicht mehr.
 * - Menüpunkt „Mitmachen“ als Button am Ende des Hauptmenüs. Ziel über den Filter oknrw_mitmachen_url.
 * - Menüpunkt „Suche“ davor, ab 1008 px als Lupe (Version 0.23); das Suchfeld gibt inc/suche.php aus.
 * - Schwebender Kopf: data-ok-kopf an #Top_bar; das Verhalten kommt aus assets/js/oknrw.js.
 *
 * Die Filter wirken unabhängig vom Walker von Betheme, weil sie an wp_nav_menu ansetzen.
 */

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Prüft, ob wp_nav_menu gerade das Hauptmenü von Betheme ausgibt.
 */
function oknrw_child_ist_hauptmenue($args) {
	if (!is_object($args)) {
		return false;
	}
	if (isset($args->theme_location) && 'main-menu' === $args->theme_location) {
		return true;
	}
	return isset($args->menu_class) && false !== strpos((string) $args->menu_class, 'menu-main');
}

/**
 * Großbuchstaben in Menüpunkten der ersten Ebene in normale Schreibweise umwandeln.
 * Nur Titel, die ganz aus Großbuchstaben bestehen; gemischte Schreibweisen bleiben unverändert.
 */
add_filter('wp_nav_menu_objects', function ($items, $args) {
	if (!oknrw_child_ist_hauptmenue($args)) {
		return $items;
	}
	foreach ($items as $item) {
		if (!empty($item->menu_item_parent)) {
			continue;
		}
		$titel = (string) $item->title;
		if (!preg_match('/\p{Lu}/u', $titel) || mb_strtoupper($titel, 'UTF-8') !== $titel) {
			continue;
		}
		$item->title = mb_convert_case(mb_strtolower($titel, 'UTF-8'), MB_CASE_TITLE, 'UTF-8');
	}
	return $items;
}, 10, 2);

/**
 * Menüpunkt „Mitmachen“ am Ende des Hauptmenüs (in der Karte als Button, im Seitenmenü über die Breite).
 * Ziel: die Seite /mitmachen/, sobald sie veröffentlicht ist (ab 0.17.2), bis dahin /kontakt/. Ändern mit
 * add_filter('oknrw_mitmachen_url', function () { return home_url('/kontakt/'); });
 */
add_filter('wp_nav_menu_items', function ($html, $args) {
	if (!oknrw_child_ist_hauptmenue($args)) {
		return $html;
	}
	$seite = get_page_by_path('mitmachen');
	$ziel  = ($seite && 'publish' === $seite->post_status) ? get_permalink($seite) : home_url('/kontakt/');
	$url   = apply_filters('oknrw_mitmachen_url', $ziel);
	$suche = '<li class="menu-item ok-menu-suche"><a href="' . esc_url(home_url('/?s=')) . '" rel="nofollow" data-ok-suche><span>'
		. oknrw_icon('search') . oknrw_icon('x') . '<span class="ok-menu-suche__text">Suche</span></span></a></li>';
	return $html . $suche . '<li class="menu-item ok-menu-cta"><a href="' . esc_url($url) . '"><span>' . esc_html('Mitmachen') . '</span></a></li>';
}, 10, 2);

/**
 * Schwebender Kopf: #Top_bar bekommt data-ok-kopf="fest" (der Kopf behält seine Höhe), danach
 * richtet oknrw.js das Verhalten ein. Kleines Skript nach oknrw.js; ohne JavaScript bleibt die Karte oben.
 */
add_action('wp_enqueue_scripts', function () {
	$js = <<<'JS'
(function () {
	function kopf() {
		var leiste = document.getElementById('Top_bar');
		if (!leiste) {
			return;
		}
		leiste.setAttribute('data-ok-kopf', 'fest');
		// LiteSpeed führt dieses Skript vor oknrw.js aus; dann findet oknrw.js das Attribut beim eigenen Start.
		if (window.OKNRW && window.OKNRW.init) {
			window.OKNRW.init(leiste.parentNode);
		}
	}
	if (document.readyState !== 'loading') {
		kopf();
	} else {
		document.addEventListener('DOMContentLoaded', kopf);
	}
})();
JS;
	wp_add_inline_script('oknrw', $js);
}, 100);
