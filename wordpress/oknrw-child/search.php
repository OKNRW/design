<?php
/**
 * Suchergebnisse (Version 0.23, Entscheidung 90). Ersetzt search.php von Betheme.
 *
 * Der erste Bereich trägt mcb-section und ok-section--hero wie die BeBuilder-Seiten: Dadurch entfällt der
 * Seitentitel von Betheme (#Subheader), und der Verlauf reicht hinter die Kopf-Karte (Brücke 2.10 und 2.13).
 */

if (!defined('ABSPATH')) {
	exit;
}

$begriff = trim((string) get_search_query(false));
$zahlen  = isset($GLOBALS['oknrw_suche_zahlen']) ? $GLOBALS['oknrw_suche_zahlen'] : array('post' => 0, 'page' => 0);
$alle    = $zahlen['post'] + $zahlen['page'];
$art     = oknrw_child_suche_art();

if ('' === $begriff) {
	$titel = 'Suche';
} elseif (0 === $alle) {
	$titel = 'Keine Ergebnisse für „' . $begriff . '“';
} else {
	$titel = number_format_i18n($alle) . (1 === $alle ? ' Ergebnis' : ' Ergebnisse') . ' für „' . $begriff . '“';
}

get_header();
?>
<div id="Content">
	<div class="content_wrapper clearfix">
		<main class="sections_group">
			<div class="mfn-builder-content">
				<section class="section mcb-section ok-section ok-section--hero ok-bb-punktfeld ok-suchkopf">
					<div class="ok-section__inner">
						<p class="ok-kicker"><?php echo '' === $begriff ? 'Offene Kommunen.NRW' : 'Suche'; ?></p>
						<h1 class="ok-h1"><?php echo esc_html($titel); ?></h1>
						<?php echo oknrw_child_suchformular('Website durchsuchen', $begriff); // phpcs:ignore WordPress.Security.EscapeOutput -- maskiert. ?>
					</div>
				</section>
				<?php if ('' !== $begriff) : ?>
				<section class="section mcb-section ok-section ok-section--knapp ok-suchtreffer">
					<div class="ok-section__inner">
					<?php if ($alle > 0) : ?>
						<ul class="ok-filter" aria-label="Ergebnisse eingrenzen">
						<?php
						foreach (array(
							array('', '', 'Alle', $alle),
							array('post', 'beitraege', 'Beiträge', $zahlen['post']),
							array('page', 'seiten', 'Seiten', $zahlen['page']),
						) as list($typ, $wert, $name, $n)) {
							$adresse = add_query_arg(array_filter(array('s' => rawurlencode($begriff), 'art' => $wert)), home_url('/'));
							echo '<li><a href="' . esc_url($adresse) . '" rel="nofollow"' . ($typ === $art ? ' aria-current="true"' : '') . '>'
								. esc_html($name . ' (' . number_format_i18n($n) . ')') . '</a></li>';
						}
						?>
						</ul>
					<?php endif; ?>
					<?php if (have_posts()) : ?>
						<ol class="ok-treffer">
						<?php
						while (have_posts()) {
							the_post();
							$ist_beitrag = 'post' === get_post_type();
							$ausschnitt  = oknrw_child_suche_ausschnitt(get_post());
							$ueberschrift = html_entity_decode(wp_strip_all_tags(get_the_title()), ENT_QUOTES, 'UTF-8');
							echo '<li><p class="ok-treffer__meta"><span class="ok-badge">' . ($ist_beitrag ? 'Beitrag' : 'Seite') . '</span>';
							if ($ist_beitrag) {
								echo '<time datetime="' . esc_attr(get_the_date('Y-m-d')) . '">' . esc_html(get_the_date('j. F Y')) . '</time>';
							}
							// phpcs:ignore WordPress.Security.EscapeOutput -- oknrw_child_suche_markieren maskiert den Text.
							echo '</p><h2 class="ok-treffer__titel"><a href="' . esc_url(get_permalink()) . '">' . oknrw_child_suche_markieren($ueberschrift) . '</a></h2>'
								// phpcs:ignore WordPress.Security.EscapeOutput -- siehe oben.
								. ('' !== $ausschnitt ? '<p class="ok-treffer__text">' . oknrw_child_suche_markieren($ausschnitt) . '</p>' : '') . '</li>';
						}
						?>
						</ol>
						<?php
						$seiten = paginate_links(array('type' => 'array', 'mid_size' => 1, 'prev_text' => 'Zurück', 'next_text' => 'Weiter'));
						if ($seiten) {
							echo '<nav aria-label="Ergebnisseiten"><ul class="ok-seiten"><li>' . implode('</li><li>', $seiten) . '</li></ul></nav>'; // phpcs:ignore WordPress.Security.EscapeOutput -- Ausgabe von paginate_links.
						}
						?>
					<?php else : ?>
						<div class="ok-suche-leer">
							<?php if ($alle > 0) : ?>
							<p>In dieser Auswahl gibt es keine Ergebnisse. Unter „Alle“ stehen die übrigen Fundstellen.</p>
							<?php else : ?>
							<p>Zu diesem Begriff gibt es auf der Website nichts. Diese Schritte helfen oft weiter:</p>
							<ul>
								<li>Schreibweise prüfen</li>
								<li>Einen kürzeren oder allgemeineren Begriff eingeben</li>
							</ul>
							<p>Oder direkt zu:
							<?php
							$ziele = array();
							foreach (array('themen' => 'Themen', 'wissensarchiv' => 'Wissensarchiv', 'blog' => 'Blog', 'kontakt' => 'Kontakt') as $pfad => $name) {
								$ziele[] = '<a class="ok-link" href="' . esc_url(home_url('/' . $pfad . '/')) . '">' . esc_html($name) . '</a>';
							}
							echo implode(', ', $ziele); // phpcs:ignore WordPress.Security.EscapeOutput -- oben maskiert.
							?>
							</p>
							<?php endif; ?>
						</div>
					<?php endif; ?>
					</div>
				</section>
				<?php endif; ?>
			</div>
		</main>
	</div>
</div>
<?php
get_footer();
