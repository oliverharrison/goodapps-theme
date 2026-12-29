<?php
/**
 * Suggestions from the "Suggest an app" form.
 *
 * Each one is saved in the admin under Suggestions, and an email says it's there.
 * No cookies, IP addresses or outside services are involved. Spam is caught by a
 * hidden field that only bots fill in, and by forms sent back too quickly.
 */

add_action( 'init', 'goodapps_register_suggestions' );
function goodapps_register_suggestions() {
	register_post_type(
		'suggestion',
		array(
			'labels'       => array(
				'name'          => 'Suggestions',
				'singular_name' => 'Suggestion',
				'edit_item'     => 'Suggestion',
				'not_found'     => 'No suggestions yet',
			),
			'public'       => false,
			'show_ui'      => true,
			'menu_icon'    => 'dashicons-email',
			'supports'     => array( 'title', 'editor' ),
			'capabilities' => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap' => true,
		)
	);
}

/* When the form was opened, signed so it can't be made up. */
function goodapps_form_stamp( $time = null ) {
	$time = $time ?? time();
	return $time . '-' . wp_hash( "suggest-$time" );
}

/* Too fast, too old or not from our form. */
function goodapps_is_spam( $post ) {
	$stamp = is_string( $post['started'] ?? null ) ? $post['started'] : '';
	$time  = (int) strtok( $stamp, '-' );
	return ! empty( $post['website'] ) || ! hash_equals( goodapps_form_stamp( $time ), $stamp ) || time() - $time < 3 || time() - $time > WEEK_IN_SECONDS;
}

/* What was typed and what needs fixing, so the form can show both. */
function goodapps_suggestion_result( $new = null ) {
	static $result = array(
		'values' => array(),
		'errors' => array(),
	);
	return $result = $new ?? $result;
}

add_action( 'template_redirect', 'goodapps_receive_suggestion' );
function goodapps_receive_suggestion() {
	if ( ! isset( $_POST['goodapps_suggest'] ) || ! is_page( 'suggest-an-app' ) ) {
		return;
	}

	$post   = wp_unslash( $_POST );
	$text   = fn( $name, $length ) => mb_substr( sanitize_textarea_field( is_string( $post[ $name ] ?? null ) ? $post[ $name ] : '' ), 0, $length );
	$values = array(
		'app_name'  => sanitize_text_field( $text( 'app_name', 100 ) ),
		'app_link'  => $text( 'app_link', 500 ),
		'platforms' => array_values( array_intersect( array_keys( goodapps_platforms() ), (array) ( $post['platforms'] ?? array() ) ) ),
		'reason'    => $text( 'reason', 2000 ),
		'credit'    => sanitize_text_field( $text( 'credit', 100 ) ),
	);

	$errors = array();
	if ( '' === $values['app_name'] ) {
		$errors['app_name'] = __( 'Add the app’s name.', 'goodapps-guide' );
	}
	if ( ! preg_match( '#^https?://[^\s/]+\.[^\s]+$#i', $values['app_link'] ) ) {
		$errors['app_link'] = __( 'Add a full link, starting with https://', 'goodapps-guide' );
	}
	if ( ! $errors && goodapps_is_spam( $post ) ) {
		$errors['form'] = __( 'That didn’t go through. Please wait a few seconds and send it again.', 'goodapps-guide' );
	}

	if ( ! $errors ) {
		$platforms = implode( ', ', array_intersect_key( goodapps_platforms(), array_flip( $values['platforms'] ) ) );
		$message   = "Link: {$values['app_link']}\nRuns on: " . ( $platforms ?: 'not given' ) . "\nFrom: " . ( $values['credit'] ?: 'not given' ) . "\n\n{$values['reason']}";
		$id        = wp_insert_post(
			wp_slash(
				array(
					'post_type'    => 'suggestion',
					'post_status'  => 'private',
					'post_title'   => $values['app_name'],
					'post_content' => esc_html( $message ),
				)
			)
		);

		if ( $id ) {
			wp_mail( get_option( 'admin_email' ), "App suggestion: {$values['app_name']}", $message . "\n\n" . admin_url( "post.php?post=$id&action=edit" ) );
			wp_safe_redirect( add_query_arg( 'sent', 1, get_permalink() ) );
			exit;
		}
		$errors['form'] = __( 'Something went wrong on our side. Please try again.', 'goodapps-guide' );
	}

	goodapps_suggestion_result( compact( 'values', 'errors' ) );
}
