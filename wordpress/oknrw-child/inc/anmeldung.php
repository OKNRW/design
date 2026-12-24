<?php
/**
 * Anmeldefeld für WordPress auf einer eigenen Seite (Version 0.22, Entscheidung 89).
 *
 * [ok_login] gibt das Formular in der Gestaltung des Designsystems aus (.ok-login). Attribut:
 * - ziel: Adresse nach der Anmeldung, z. B. ziel="/intern/"; ohne Angabe das Dashboard. Ein gültiger
 *   Parameter redirect_to in der Adresse hat Vorrang.
 *
 * Das Formular sendet an wp-login.php. Die Prüfung der Zugangsdaten bleibt damit bei WordPress, und
 * Sicherheits-Plugins greifen wie bisher. wp-login.php und /wp-admin/ bleiben als Zugang erhalten.
 * Bei falschen Zugangsdaten führt WordPress zurück auf die Seite; die Meldung nennt nicht, welche der
 * beiden Angaben falsch war. Alle anderen Fehler (z. B. eine Sperre) zeigt weiterhin wp-login.php.
 */

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Seite nicht zwischenspeichern: Die Ausgabe hängt davon ab, ob jemand angemeldet ist.
 */
function oknrw_child_login_ohne_cache() {
	if (!defined('DONOTCACHEPAGE')) {
		define('DONOTCACHEPAGE', true);
	}
	do_action('litespeed_control_set_nocache', 'OKNRW Anmeldeseite');
}

function oknrw_sc_login($atts) {
	$a = shortcode_atts(array('ziel' => ''), $atts, 'ok_login');
	oknrw_child_login_ohne_cache();

	$standard = '' === $a['ziel'] ? admin_url() : $a['ziel'];
	if (0 === strpos($standard, '/')) {
		$standard = home_url($standard);
	}
	$standard = wp_validate_redirect($standard, admin_url());
	$seite    = get_permalink();
	$seite    = $seite ? $seite : home_url('/');

	if (is_user_logged_in()) {
		return '<div class="ok-login"><p class="ok-login__status">' . oknrw_icon('circle-check')
			. '<span>Du bist angemeldet als <strong>' . esc_html(wp_get_current_user()->display_name) . '</strong>.</span></p>'
			. '<div class="ok-login__aktionen"><a class="ok-btn ok-btn--primary" href="' . esc_url($standard) . '">'
			. ('' === $a['ziel'] ? 'Zum Dashboard' : 'Weiter') . '</a>'
			. '<a class="ok-btn ok-btn--secondary" href="' . esc_url(wp_logout_url($seite)) . '">Abmelden</a></div></div>';
	}

	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- nur lesend, Ziel wird geprüft.
	$ziel   = isset($_GET['redirect_to']) && is_string($_GET['redirect_to']) ? wp_validate_redirect(wp_unslash($_GET['redirect_to']), $standard) : $standard;
	$fehler = isset($_GET['anmeldung']) && 'fehler' === $_GET['anmeldung'];
	// phpcs:enable

	// Dieselben Filter wie wp_login_form(), damit Plugins eigene Felder ergänzen können.
	$args = array('echo' => false, 'redirect' => $ziel, 'form_id' => 'ok-login', 'id_username' => 'ok-login-name', 'id_password' => 'ok-login-passwort');

	$o = '<form class="ok-login" id="ok-login" action="' . esc_url(site_url('wp-login.php', 'login_post')) . '" method="post">';
	$o .= apply_filters('login_form_top', '', $args);
	$zu_feld = '';
	if ($fehler) {
		$zu_feld = ' aria-invalid="true" aria-describedby="ok-login-fehler"';
		$o .= '<div class="ok-alert ok-alert--error" id="ok-login-fehler" role="alert">' . oknrw_icon('triangle-alert')
			. '<div><span class="ok-alert__title">Anmeldung nicht möglich</span><p>Benutzername oder Passwort stimmen nicht. Bitte prüfe beide Angaben.</p></div></div>';
	}
	$o .= '<div class="ok-field"><label class="ok-label" for="ok-login-name">Benutzername oder E-Mail-Adresse</label>'
		. '<input class="ok-input" id="ok-login-name" name="log" type="text" autocomplete="username" autocapitalize="off" spellcheck="false" required' . $zu_feld . '></div>';
	$o .= '<div class="ok-field"><label class="ok-label" for="ok-login-passwort">Passwort</label>'
		. '<input class="ok-input" id="ok-login-passwort" name="pwd" type="password" autocomplete="current-password" spellcheck="false" required' . $zu_feld . '></div>';
	$o .= apply_filters('login_form_middle', '', $args);
	$o .= '<label class="ok-choice"><input type="checkbox" name="rememberme" value="forever"><span>Angemeldet bleiben</span></label>';
	$o .= '<input type="hidden" name="redirect_to" value="' . esc_url($ziel) . '">';
	$o .= '<input type="hidden" name="ok_login_seite" value="' . esc_url($seite) . '">';
	$o .= '<div class="ok-login__aktionen"><button class="ok-btn ok-btn--primary" type="submit">Anmelden</button>'
		. '<a class="ok-link" href="' . esc_url(wp_lostpassword_url()) . '">Passwort vergessen</a></div>';
	return $o . apply_filters('login_form_bottom', '', $args) . '</form>';
}
add_shortcode('ok_login', 'oknrw_sc_login');

/**
 * Nach falschen Zugangsdaten zurück zur Seite mit dem Formular. Späte Priorität, damit Plugins den
 * Fehlversuch vorher zählen. Greift nur für Anmeldungen über [ok_login].
 */
add_action('wp_login_failed', function ($name, $fehler = null) {
	// phpcs:disable WordPress.Security.NonceVerification.Missing -- wie wp-login.php ohne Nonce; Ziele werden geprüft.
	if (empty($_POST['ok_login_seite']) || !is_string($_POST['ok_login_seite']) || !is_wp_error($fehler)) {
		return;
	}
	if (!in_array($fehler->get_error_code(), array('invalid_username', 'invalid_email', 'incorrect_password'), true)) {
		return;
	}
	$seite = wp_validate_redirect(esc_url_raw(wp_unslash($_POST['ok_login_seite'])), '');
	if ('' === $seite) {
		return;
	}
	$seite = add_query_arg('anmeldung', 'fehler', $seite);
	if (!empty($_POST['redirect_to']) && is_string($_POST['redirect_to'])) {
		$seite = add_query_arg('redirect_to', rawurlencode(esc_url_raw(wp_unslash($_POST['redirect_to']))), $seite);
	}
	// phpcs:enable
	wp_safe_redirect($seite);
	exit;
}, 999, 2);
