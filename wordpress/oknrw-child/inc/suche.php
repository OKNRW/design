<?php
/**
 * Suche (Version 0.23, Entscheidung 90).
 *
 * - Lupe im Kopf: ab 1008 px als Menüpunkt vor „Mitmachen“ (inc/kopf.php), darunter neben dem Menü-Button.
 *   Sie öffnet ein Suchfeld unter der Kopf-Karte; ohne JavaScript führt sie zur Suchseite.
 * - [ok_suche label="Website durchsuchen"]: Suchfeld für Seiten, z. B. das Wissensarchiv.
 * - Ergebnisseite: search.php mit zehn Treffern je Seite, Eingrenzung nach Beiträgen und Seiten (Parameter
 *   „art“), Textstelle mit markiertem Suchwort.
 * - Interne Seiten (/intern/ und alles darunter) und Inhalte mit Passwort erscheinen nicht in der Suche;
 *   die internen Seiten bekommen zusätzlich noindex. Slugs ändern: Filter oknrw_suche_intern.
 */

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Suchformular. Jeder Aufruf bekommt eine eigene id für das Label.
 */
function oknrw_child_suchformular($label = 'Website durchsuchen', $wert = '') {
	static $nr = 0;
	$nr++;
	$id = 'ok-suche-' . $nr;
	return '<form class="ok-suchfeld" role="search" method="get" action="' . esc_url(home_url('/')) . '">'
		. '<div class="ok-field"><label class="ok-label" for="' . $id . '">' . esc_html($label) . '</label>'
		. '<input class="ok-input" id="' . $id . '" type="search" name="s" value="' . esc_attr($wert) . '" placeholder="z. B. Open Data" required></div>'
		. '<button class="ok-btn ok-btn--primary" type="submit">' . oknrw_icon('search') . '<span>Suchen</span></button></form>';
}

add_shortcode('ok_suche', function ($atts) {
	$a = shortcode_atts(array('label' => 'Website durchsuchen'), $atts, 'ok_suche');
	return oknrw_child_suchformular($a['label']);
});

/**
 * IDs der internen Seiten: Seiten aus oknrw_suche_intern und alle Seiten darunter.
 */
function oknrw_child_interne_seiten() {
	global $wpdb;
	static $ids = null;
	if (null !== $ids) {
		return $ids;
	}
	$ids = array();
	foreach ((array) apply_filters('oknrw_suche_intern', array('intern')) as $pfad) {
		$seite = get_page_by_path($pfad);
		$ebene = $seite ? array((int) $seite->ID) : array();
		// Unterseiten direkt aus der Datenbank, damit Filter von Plugins auf get_pages() keine auslassen.
		while ($ebene) {
			$ids   = array_merge($ids, $ebene);
			$liste = implode(',', $ebene);
			// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- nur Ganzzahlen.
			$ebene = array_diff(array_map('intval', $wpdb->get_col("SELECT ID FROM {$wpdb->posts} WHERE post_type = 'page' AND post_parent IN ({$liste})")), $ids);
		}
	}
	return $ids;
}

function oknrw_child_ist_hauptsuche($query) {
	return !is_admin() && $query->is_main_query() && $query->is_search() && !$query->is_feed();
}

/**
 * Gewählte Eingrenzung: post, page oder leer (alle).
 */
function oknrw_child_suche_art() {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- nur lesend, feste Werte.
	$art = isset($_GET['art']) && is_string($_GET['art']) ? $_GET['art'] : '';
	$arten = array('beitraege' => 'post', 'seiten' => 'page');
	return isset($arten[$art]) ? $arten[$art] : '';
}

add_action('pre_get_posts', function ($query) {
	if (is_admin() || !$query->is_main_query() || !$query->is_search()) {
		return;
	}
	$query->set('posts_per_page', 10);
	$query->set('post_type', array('post', 'page'));
	$query->set('has_password', false);
	$query->set('post__not_in', array_merge((array) $query->get('post__not_in'), oknrw_child_interne_seiten()));
}, 99);

/**
 * Treffer je Art zählen und danach eingrenzen. Beides an den fertigen Bedingungen der Hauptabfrage, damit
 * die Zahlen auch dann stimmen, wenn Betheme oder Plugins die Suche erweitern (z. B. um BeBuilder-Texte).
 */
add_filter('posts_clauses_request', function ($teile, $query) {
	if (!oknrw_child_ist_hauptsuche($query)) {
		return $teile;
	}
	global $wpdb;
	// Interne Seiten und Passwortinhalte an der fertigen Abfrage ausschließen: Mit post__not_in allein
	// erschienen Unterseiten von /intern/ auf oknrw.de in den Ergebnissen (0.23.3).
	$teile['where'] .= " AND {$wpdb->posts}.post_password = ''";
	$intern = implode(',', array_map('absint', oknrw_child_interne_seiten()));
	if ($intern) {
		$teile['where'] .= " AND {$wpdb->posts}.ID NOT IN ({$intern})";
	}

	// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared, WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- Bedingungen stammen aus WP_Query.
	$zeilen = $wpdb->get_results("SELECT {$wpdb->posts}.post_type AS art, COUNT(DISTINCT {$wpdb->posts}.ID) AS n FROM {$wpdb->posts} {$teile['join']} WHERE 1=1 {$teile['where']} GROUP BY {$wpdb->posts}.post_type");
	$zahlen = array('post' => 0, 'page' => 0);
	foreach ((array) $zeilen as $zeile) {
		$zahlen[$zeile->art] = (int) $zeile->n;
	}
	$GLOBALS['oknrw_suche_zahlen'] = $zahlen;

	$art = oknrw_child_suche_art();
	if ($art) {
		$teile['where'] .= $wpdb->prepare(" AND {$wpdb->posts}.post_type = %s", $art);
	}
	return $teile;
}, 999, 2);

/**
 * Suchwörter als Muster für Fundstelle und Markierung; leer, wenn nichts zu markieren ist.
 */
function oknrw_child_suche_muster() {
	$woerter = array_filter(array_map('trim', (array) get_query_var('search_terms')), function ($wort) {
		return mb_strlen($wort) > 1;
	});
	if (!$woerter) {
		return '';
	}
	return '/(' . implode('|', array_map(function ($wort) {
		return preg_quote($wort, '/');
	}, $woerter)) . ')/iu';
}

/**
 * Reinen Text ausgeben und die Suchwörter mit <mark> hervorheben.
 */
function oknrw_child_suche_markieren($text) {
	$muster = oknrw_child_suche_muster();
	$teile  = $muster ? preg_split($muster, $text, -1, PREG_SPLIT_DELIM_CAPTURE) : false;
	if (!$teile) {
		return esc_html($text);
	}
	$html = '';
	foreach ($teile as $i => $teil) {
		$html .= $i % 2 ? '<mark>' . esc_html($teil) . '</mark>' : esc_html($teil);
	}
	return $html;
}

/**
 * Sichtbare Texte einer BeBuilder-Seite. Gelesen wird der Aufbau (mfn-page-items), weil das Textfeld von
 * Betheme (mfn-page-items-seo) auch Klassen, Farben und Animationsnamen enthält. Ausgeblendete Bereiche
 * bleiben außen vor.
 */
function oknrw_child_bebuilder_text($id) {
	$aufbau = get_post_meta($id, 'mfn-page-items', true);
	if (is_string($aufbau) && '' !== $aufbau) {
		$dekodiert = base64_decode($aufbau, true);
		$roh       = false !== $dekodiert && is_serialized($dekodiert) ? $dekodiert : $aufbau;
		$aufbau    = is_serialized($roh) ? @unserialize($roh, array('allowed_classes' => false)) : null; // phpcs:ignore
	}
	if (!is_array($aufbau)) {
		return '';
	}
	$texte   = array();
	$sammeln = function ($knoten, $im_element) use (&$sammeln, &$texte) {
		$felder = array();
		foreach (array('attr', 'fields') as $name) {
			if (isset($knoten[$name]) && is_array($knoten[$name])) {
				$felder += $knoten[$name];
			}
		}
		if (!empty($felder['hide'])) {
			return;
		}
		// Texte stehen nur in den Feldern der Elemente. Titel von Bereichen und Spalten sind interne
		// Bezeichnungen, der Titel neben „type“ ist der Name des Elementtyps („Heading“, „Column“).
		$ist_element = !empty($knoten['type']) && $felder;
		foreach ($knoten as $schluessel => $wert) {
			if (is_array($wert)) {
				$sammeln($wert, $im_element || ($ist_element && in_array($schluessel, array('attr', 'fields'), true)));
			} elseif ($im_element && is_string($wert) && in_array($schluessel, array('title', 'subtitle', 'content', 'text'), true)) {
				$texte[] = $wert;
			}
		}
	};
	$sammeln($aufbau, false);
	return implode(' ', $texte);
}

/**
 * Textstelle um den ersten Treffer, sonst der Anfang des Textes.
 */
function oknrw_child_suche_ausschnitt($post) {
	$laenge = 220;
	$roh    = $post->post_content . ' ' . oknrw_child_bebuilder_text($post->ID);
	$roh    = preg_replace('#<(script|style)\b.*?</\1>#is', ' ', $roh);
	$text   = html_entity_decode(wp_strip_all_tags(str_replace('<', ' <', strip_shortcodes((string) $roh))), ENT_QUOTES, 'UTF-8');
	// Übrige eckige Klammern mit Attributen: Shortcodes, die auf dieser Ansicht nicht angemeldet sind.
	$text = preg_replace(array('#\[/?[a-z][a-z0-9_-]*(\s[^\]]*=[^\]]*)?\]#i', '#https?://\S+#', '/[\s\x{00A0}]+/u'), array(' ', ' ', ' '), $text);
	$text = trim((string) $text);
	if ('' === $text) {
		return '';
	}

	$start  = 0;
	$muster = oknrw_child_suche_muster();
	if ($muster && preg_match($muster, $text, $treffer, PREG_OFFSET_CAPTURE)) {
		$start = max(0, mb_strlen(substr($text, 0, $treffer[0][1])) - 80);
	}
	$stueck = mb_substr($text, $start, $laenge);
	if ($start > 0) {
		$stueck = '… ' . preg_replace('/^\S*\s/u', '', $stueck);
	}
	if ($start + $laenge < mb_strlen($text)) {
		$stueck = preg_replace('/\s\S*$/u', '', $stueck) . ' …';
	}
	return $stueck;
}

/**
 * Interne Seiten für Suchmaschinen sperren (WordPress und Rank Math) und aus der Sitemap nehmen.
 */
function oknrw_child_ist_intern() {
	return is_page() && in_array((int) get_queried_object_id(), oknrw_child_interne_seiten(), true);
}
add_filter('wp_robots', function ($robots) {
	return oknrw_child_ist_intern() ? wp_robots_no_robots($robots) : $robots;
}, 99);
add_filter('rank_math/frontend/robots', function ($robots) {
	return oknrw_child_ist_intern() ? array('index' => 'noindex', 'follow' => 'nofollow') : $robots;
}, 99);
add_filter('rank_math/sitemap/entry', function ($eintrag, $typ = '', $objekt = null) {
	return ('post' === $typ && isset($objekt->ID) && in_array((int) $objekt->ID, oknrw_child_interne_seiten(), true)) ? false : $eintrag;
}, 10, 3);

/**
 * Lupe für schmale Fenster und Suchfeld des Kopfes. Beides steht am Seitenende und wird vom Skript in die
 * Kopf-Karte gesetzt; dort fährt es mit, wenn der Kopf schwebt. data-no-defer und data-no-optimize: LiteSpeed
 * lädt Skripte sonst erst nach der ersten Nutzeraktion, die Lupe erschiene verspätet.
 */
add_action('wp_footer', function () {
	echo '<a class="ok-kopf-lupe" href="' . esc_url(home_url('/?s=')) . '" rel="nofollow" aria-label="Suche öffnen" data-ok-suche hidden>'
		. oknrw_icon('search') . oknrw_icon('x') . '</a>'
		. '<div class="ok-suchleiste" id="ok-suchleiste" hidden>' . oknrw_child_suchformular() . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput -- in den Funktionen maskiert.

	$js = <<<'JS'
(function () {
	var kopf = document.getElementById('Top_bar');
	var leiste = document.getElementById('ok-suchleiste');
	var lupe = document.querySelector('.ok-kopf-lupe');
	if (!kopf || !leiste || !lupe) { return; }
	var karte = kopf.querySelector('.top_bar_left') || kopf;
	karte.appendChild(lupe);
	karte.appendChild(leiste);
	lupe.hidden = false;
	var knoepfe = [lupe], menue = kopf.querySelector('.ok-menu-suche > a');
	if (menue) { knoepfe.push(menue); }
	var ausloeser = null;
	function imKopf(knopf) { return kopf.contains(knopf); }
	function beschriften() {
		knoepfe.forEach(function (knopf) {
			if (!imKopf(knopf)) {
				['role', 'aria-expanded', 'aria-controls', 'aria-label'].forEach(function (name) { knopf.removeAttribute(name); });
				return;
			}
			knopf.setAttribute('role', 'button');
			knopf.setAttribute('aria-controls', leiste.id);
			knopf.setAttribute('aria-expanded', leiste.hidden ? 'false' : 'true');
			knopf.setAttribute('aria-label', leiste.hidden ? 'Suche öffnen' : 'Suche schließen');
		});
	}
	function schalten(auf, fokus) {
		leiste.hidden = !auf;
		beschriften();
		if (auf) { leiste.querySelector('input').focus(); }
		else if (fokus && ausloeser) { ausloeser.focus(); }
	}
	knoepfe.forEach(function (knopf) {
		knopf.addEventListener('click', function (e) {
			if (!imKopf(knopf) || e.ctrlKey || e.metaKey || e.shiftKey) { return; }
			e.preventDefault();
			e.stopPropagation();
			ausloeser = knopf;
			schalten(leiste.hidden, true);
		});
		knopf.addEventListener('keydown', function (e) {
			if (e.key === ' ' && imKopf(knopf)) { e.preventDefault(); knopf.click(); }
		});
	});
	document.addEventListener('keydown', function (e) {
		if (e.key === 'Escape' && !leiste.hidden) { schalten(false, true); }
	});
	document.addEventListener('click', function (e) {
		if (!leiste.hidden && !kopf.contains(e.target)) { schalten(false, false); }
	});
	// Betheme verschiebt das Menü unter 1008 px in das Seitenmenü; dort ist „Suche“ ein gewöhnlicher Link.
	window.addEventListener('resize', beschriften);
	window.addEventListener('load', beschriften);
	beschriften();
})();
JS;
	wp_print_inline_script_tag($js, array('data-no-optimize' => '1', 'data-no-defer' => '1'));
}, 5);
