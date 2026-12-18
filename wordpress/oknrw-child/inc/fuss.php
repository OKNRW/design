<?php
/**
 * Fußbereich als Abschlusskarte (Version 0.13, Entscheidung 72).
 *
 * Gibt am Seitenende den Fußbereich des Designsystems aus (ok-footer ok-footer--karte) und blendet den
 * Fußbereich von Betheme (#Footer) aus. Links:
 * - Interne Seiten erscheinen nur, wenn die Seite veröffentlicht ist (z. B. „Wissensarchiv“ erst nach
 *   der Veröffentlichung von /wissensarchiv/).
 * - Spalten und Rechtliches lassen sich mit den Filtern oknrw_fuss_spalten und oknrw_fuss_recht ändern,
 *   der Lizenzhinweis mit oknrw_fuss_lizenz (leer = ohne Hinweis, bis der Vorstand ihn bestätigt).
 * - Auf Seiten in anderen Sprachen (WPML) bleibt der Fußbereich von Betheme stehen, weil die Links hier
 *   auf die deutschen Seiten führen.
 */

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Nur in der Standardsprache ausgeben (ohne WPML immer).
 */
function oknrw_child_fuss_aktiv() {
	if (is_admin()) {
		return false;
	}
	$aktuell = apply_filters('wpml_current_language', null);
	$standard = apply_filters('wpml_default_language', null);
	$aktiv = empty($aktuell) || empty($standard) || $aktuell === $standard;
	return (bool) apply_filters('oknrw_fuss_aktiv', $aktiv);
}

/**
 * Link zu einer Seite der Website, nur wenn sie veröffentlicht ist; externe Adressen unverändert.
 * Gibt die Adresse oder einen leeren Text zurück.
 */
function oknrw_child_fuss_ziel($ziel) {
	if (0 === strpos($ziel, 'http')) {
		return $ziel;
	}
	$pfad = trim($ziel, '/');
	if ('' === $pfad || 'feed' === $pfad) {
		return home_url('/' . ('' === $pfad ? '' : $pfad . '/'));
	}
	$seite = get_page_by_path($pfad);
	if (!$seite || 'publish' !== get_post_status($seite)) {
		return '';
	}
	return get_permalink($seite);
}

/**
 * Lucide-Symbol (ISC) inline, neben Text mit aria-hidden.
 */
function oknrw_child_fuss_symbol($name) {
	$pfade = array(
		'mail'     => '<rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>',
		'arrow-up' => '<path d="m5 12 7-7 7 7"/><path d="M12 19V5"/>',
	);
	if (!isset($pfade[$name])) {
		return '';
	}
	return '<svg aria-hidden="true" focusable="false" class="ok-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">' . $pfade[$name] . '</svg>';
}

/**
 * Liste von Links (Text => Ziel) als <li>-Elemente; nicht veröffentlichte Seiten entfallen.
 */
function oknrw_child_fuss_liste($links) {
	$html = '';
	foreach ($links as $text => $ziel) {
		$url = oknrw_child_fuss_ziel($ziel);
		if ('' === $url) {
			continue;
		}
		$html .= '<li><a href="' . esc_url($url) . '">' . esc_html($text) . '</a></li>';
	}
	return $html;
}

add_filter('body_class', function ($klassen) {
	if (oknrw_child_fuss_aktiv()) {
		$klassen[] = 'ok-fuss-karte';
	}
	return $klassen;
});

add_action('wp_footer', function () {
	if (!oknrw_child_fuss_aktiv()) {
		return;
	}

	$spalten = apply_filters('oknrw_fuss_spalten', array(
		'Projekte' => array(
			'O-MAT.NRW'                     => '/o-mat-nrw/',
			'OKNRW-Barcamp'                 => '/oknrw-barcamp/',
			'Science-Tracks Sammelbände'    => '/science-tracks-sammelbaende/',
			'Open Government Manifest NRW'  => '/open-government-manifest-nrw/',
			'Wissensarchiv'                 => '/wissensarchiv/',
		),
		'Institut' => array(
			'Über das Institut'        => '/institut/',
			'Partner'                  => '/institut/partner/',
			'Initiativen'              => '/institut/initiativen/',
			"Transparenz\u{00AD}informationen" => '/transparenzinformationen/', // weiches Trennzeichen für schmale Spalten
			'Kontakt'                  => '/kontakt/',
		),
		'Kanäle' => array(
			'Newsletter'                => '/newsletter/',
			'Matrix-Raum #oknrw-barcamp' => 'https://matrix.to/#/#oknrw-barcamp:matrix.org',
			'Mastodon'                  => 'https://nrw.social/@offenekommunen',
			'LinkedIn'                  => 'https://www.linkedin.com/company/offene-kommunen-nrw',
			'Facebook'                  => 'https://www.facebook.com/oknrw/',
			'RSS-Feed'                  => '/feed/',
		),
	));
	$recht = apply_filters('oknrw_fuss_recht', array(
		'Impressum'         => '/institut/impressum/',
		'Datenschutz'       => '/institut/datenschutz/',
		'Cookie-Richtlinie' => '/cookie-richtlinie-eu/',
	));
	$lizenz = (string) apply_filters('oknrw_fuss_lizenz', '');
	$mitmachen = apply_filters('oknrw_mitmachen_url', home_url('/kontakt/'));
	$newsletter = oknrw_child_fuss_ziel('/newsletter/');
	$transparenz = oknrw_child_fuss_ziel('/transparenzinformationen/');
	$siegel = apply_filters('oknrw_fuss_siegel', home_url('/wp-content/uploads/2021/07/Transparente_ZivilgesellschaftPNG.png'));
	$logo = get_stylesheet_directory_uri() . '/assets/logos/oknrw-logo-rechteck-eng.png';

	$o  = '<footer class="ok-footer ok-footer--karte"><div class="ok-footer__karte">';
	$o .= '<div class="ok-footer__marke">';
	$o .= '<a class="ok-footer__logo" href="' . esc_url(home_url('/')) . '"><img src="' . esc_url($logo) . '" alt="Offene Kommunen.NRW, zur Startseite" width="1042" height="163" loading="lazy" data-no-lazy="1"></a>';
	$o .= '<div class="ok-footer__aktionen"><a class="ok-btn ok-btn--primary" href="' . esc_url($mitmachen) . '">Mitmachen</a>';
	if ('' !== $newsletter) {
		$o .= '<a class="ok-btn ok-btn--secondary" href="' . esc_url($newsletter) . '">' . oknrw_child_fuss_symbol('mail') . 'Newsletter</a>';
	}
	$o .= '</div>';
	if ($siegel && '' !== $transparenz) {
		$o .= '<a class="ok-footer__siegel" href="' . esc_url($transparenz) . '"><img src="' . esc_url($siegel) . '" alt="Initiative Transparente Zivilgesellschaft, zu unseren Transparenzinformationen" width="735" height="200" loading="lazy" data-no-lazy="1"></a>';
	}
	$o .= '</div>';
	$o .= '<nav class="ok-footer__cols" aria-label="Fußbereich">';
	foreach ($spalten as $titel => $links) {
		$liste = oknrw_child_fuss_liste($links);
		if ('' === $liste) {
			continue;
		}
		$o .= '<div><h2>' . esc_html($titel) . '</h2><ul>' . $liste . '</ul></div>';
	}
	$o .= '</nav></div>';
	$o .= '<div class="ok-footer__base"><span>© Offene Kommunen.NRW Institut e.V.</span>';
	if ('' !== $lizenz) {
		$o .= '<span>' . esc_html($lizenz) . '</span>';
	}
	$o .= '<ul class="ok-footer__recht">' . oknrw_child_fuss_liste($recht) . '</ul>';
	$o .= '<a class="ok-footer__hoch" href="#Wrapper">Nach oben' . oknrw_child_fuss_symbol('arrow-up') . '</a>';
	$o .= '</div></footer>';

	echo $o; // phpcs:ignore WordPress.Security.EscapeOutput -- Teile oben einzeln maskiert.
}, 1);
