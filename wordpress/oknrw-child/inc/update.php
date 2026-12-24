<?php
/**
 * Aktualisierung des Child-Themes aus GitHub-Releases (Entscheidung 38).
 *
 * WordPress fragt regelmäßig nach Theme-Aktualisierungen. Dieser Filter ergänzt die Antwort
 * um das neueste Release von github.com/OKNRW/design, wenn dessen Version höher ist als die
 * installierte. Die Aktualisierung erscheint dann unter Dashboard → Aktualisierungen und lässt
 * sich dort oder unter Design → Themes installieren; automatische Aktualisierungen sind möglich.
 *
 * Das Repository ist öffentlich; es wird kein Zugangsschlüssel benötigt.
 * Angenommen werden nur ZIP-Dateien aus den Releases dieses Repositorys.
 */

if (!defined('ABSPATH')) {
	exit;
}

const OKNRW_UPDATE_REPO      = 'OKNRW/design';
const OKNRW_UPDATE_TRANSIENT = 'oknrw_child_release';

/**
 * Neuestes Release von GitHub, zwischengespeichert (1 Stunde, nach einer gescheiterten Abfrage 5 Minuten).
 * Die GitHub-Schnittstelle erlaubt ohne Schlüssel 60 Abfragen je Stunde und Serveradresse. Auf geteiltem
 * Hosting können andere Websites diese Grenze ausschöpfen; dann hilft oknrw_child_release_ohne_api() (ab 0.21.1).
 *
 * @return array|null ['version' => '0.3.1', 'package' => 'https://…zip', 'url' => 'https://…'] oder null.
 */
function oknrw_child_latest_release() {
	$cached = get_site_transient(OKNRW_UPDATE_TRANSIENT);
	if (is_array($cached)) {
		return $cached ? $cached : null;
	}

	$release  = null;
	$response = wp_remote_get('https://api.github.com/repos/' . OKNRW_UPDATE_REPO . '/releases/latest', array(
		'timeout' => 10,
		'headers' => array(
			'Accept'     => 'application/vnd.github+json',
			'User-Agent' => 'oknrw-child-theme',
		),
	));

	if (!is_wp_error($response) && (int) wp_remote_retrieve_response_code($response) === 200) {
		$data    = json_decode(wp_remote_retrieve_body($response), true);
		$tag     = is_array($data) && isset($data['tag_name']) ? (string) $data['tag_name'] : '';
		$version = ltrim($tag, 'v');
		$prefix  = 'https://github.com/' . OKNRW_UPDATE_REPO . '/releases/download/';

		if (preg_match('/^\d+\.\d+\.\d+$/', $version) && !empty($data['assets']) && is_array($data['assets'])) {
			foreach ($data['assets'] as $asset) {
				$name = isset($asset['name']) ? (string) $asset['name'] : '';
				$url  = isset($asset['browser_download_url']) ? (string) $asset['browser_download_url'] : '';
				if ($name === 'oknrw-child-' . $version . '.zip' && strpos($url, $prefix) === 0) {
					$release = array(
						'version' => $version,
						'package' => $url,
						'url'     => isset($data['html_url']) ? (string) $data['html_url'] : 'https://github.com/' . OKNRW_UPDATE_REPO . '/releases',
					);
					break;
				}
			}
		}
	}

	if (!$release) {
		$release = oknrw_child_release_ohne_api();
	}

	set_site_transient(OKNRW_UPDATE_TRANSIENT, $release ? $release : array(), $release ? HOUR_IN_SECONDS : 5 * MINUTE_IN_SECONDS);
	return $release;
}

/**
 * Ersatzweg ohne Schnittstelle: github.com/…/releases/latest leitet auf das neueste Release weiter.
 * Aus der Zieladresse ergibt sich die Version; der Name der ZIP-Datei folgt immer demselben Muster
 * (.github/workflows/release.yml).
 *
 * @return array|null Wie oknrw_child_latest_release().
 */
function oknrw_child_release_ohne_api() {
	$basis    = 'https://github.com/' . OKNRW_UPDATE_REPO . '/releases/';
	$response = wp_remote_head($basis . 'latest', array('timeout' => 10, 'redirection' => 0));
	if (is_wp_error($response)) {
		return null;
	}
	$ziel = (string) wp_remote_retrieve_header($response, 'location');
	if (!preg_match('#^' . preg_quote($basis, '#') . 'tag/v(\d+\.\d+\.\d+)$#i', $ziel, $m)) {
		return null;
	}
	return array(
		'version' => $m[1],
		'package' => $basis . 'download/v' . $m[1] . '/oknrw-child-' . $m[1] . '.zip',
		'url'     => $basis . 'tag/v' . $m[1],
	);
}

/**
 * Aktualisierungsdaten für dieses Theme in die Prüfung von WordPress eintragen.
 */
add_filter('pre_set_site_transient_update_themes', function ($transient) {
	if (!is_object($transient)) {
		return $transient;
	}

	$slug      = basename(dirname(__DIR__));
	$installed = (string) wp_get_theme($slug)->get('Version');
	$release   = oknrw_child_latest_release();

	if (!$release || $installed === '') {
		return $transient;
	}

	$item = array(
		'theme'        => $slug,
		'new_version'  => $release['version'],
		'url'          => $release['url'],
		'package'      => $release['package'],
		'requires'     => '6.3',
		'requires_php' => '7.4',
	);

	if (version_compare($release['version'], $installed, '>')) {
		$transient->response[$slug] = $item;
		unset($transient->no_update[$slug]);
	} else {
		$transient->no_update[$slug] = $item;
		unset($transient->response[$slug]);
	}

	return $transient;
});

/**
 * Dashboard → Aktualisierungen fragt GitHub bei jedem Öffnen neu ab (ab 0.21.1; vorher nur bei „Erneut prüfen“).
 * WordPress selbst prüft auf dieser Seite höchstens einmal je Minute.
 * Priorität 1, damit der Zwischenspeicher vor der Prüfung von WordPress (wp_update_themes,
 * ebenfalls an load-update-core.php, Priorität 10) geleert ist (ab Version 0.18.2).
 */
add_action('load-update-core.php', function () {
	delete_site_transient(OKNRW_UPDATE_TRANSIENT);
}, 1);

/**
 * Nach einer Aktualisierung den Zwischenspeicher leeren.
 */
add_action('upgrader_process_complete', function () {
	delete_site_transient(OKNRW_UPDATE_TRANSIENT);
});
