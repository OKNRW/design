<?php
/**
 * Feld „Gastautor*in“ für Blogbeiträge (Version 0.25, Entscheidung 97).
 *
 * Ist es ausgefüllt, nennen Kopf und Autorenzeile des Beitrags (inc/beitrag.php) diesen Namen statt des
 * WordPress-Kontos, ohne Porträt und ohne Link zum Autorenarchiv. Ein eigenes Konto ist nicht nötig.
 * Gespeichert als Meta-Feld _oknrw_gastautor, auch über die REST-Schnittstelle (Feld meta).
 *
 * @package oknrw-child
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	function () {
		register_post_meta(
			'post',
			'_oknrw_gastautor',
			array(
				'type'              => 'string',
				'single'            => true,
				'default'           => '',
				'show_in_rest'      => true,
				'sanitize_callback' => 'sanitize_text_field',
				'auth_callback'     => function ( $erlaubt, $schluessel, $post_id ) {
					return current_user_can( 'edit_post', $post_id );
				},
			)
		);
	}
);

add_action(
	'add_meta_boxes_post',
	function () {
		add_meta_box( 'oknrw-gastautor', 'Gastautor*in', 'oknrw_gastautor_feld', 'post', 'side', 'high' );
	}
);

/** Eingabefeld in der Seitenleiste des Editors. */
function oknrw_gastautor_feld( $post ) {
	wp_nonce_field( 'oknrw_gastautor_' . $post->ID, 'oknrw_gastautor_nonce' );
	echo '<p><label for="oknrw-gastautor-name">Name</label><br><input type="text" class="widefat" id="oknrw-gastautor-name" name="oknrw_gastautor" value="' . esc_attr( get_post_meta( $post->ID, '_oknrw_gastautor', true ) ) . '" aria-describedby="oknrw-gastautor-hilfe"></p>';
	echo '<p class="description" id="oknrw-gastautor-hilfe">Steht im Beitrag statt des WordPress-Kontos. Leer lassen, wenn das Konto genannt werden soll.</p>';
}

add_action(
	'save_post_post',
	function ( $post_id ) {
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}
		if ( ! isset( $_POST['oknrw_gastautor'], $_POST['oknrw_gastautor_nonce'] )
			|| ! wp_verify_nonce( sanitize_key( $_POST['oknrw_gastautor_nonce'] ), 'oknrw_gastautor_' . $post_id )
			|| ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		$name = sanitize_text_field( wp_unslash( $_POST['oknrw_gastautor'] ) );
		if ( '' === $name ) {
			delete_post_meta( $post_id, '_oknrw_gastautor' );
		} else {
			update_post_meta( $post_id, '_oknrw_gastautor', $name );
		}
	}
);
