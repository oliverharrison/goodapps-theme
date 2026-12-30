<?php
/**
 * Loves: the heart that visitors can click on each app.
 *
 * The count is kept with the app, in the "Loves" field. Nothing about the visitor is saved
 * here: js/site.js remembers which apps they love in their own browser, without a cookie.
 */

/* The heart button. On cards, the words show in a small bubble instead. */
function goodapps_love_button( $name = '' ) {
	$count = goodapps_loves( get_the_ID() );
	return sprintf(
		'<button type="button" data-love="%d" aria-pressed="false">%s%s <span>%s</span> <strong>%s</strong></button>',
		get_the_ID(),
		goodapps_icon( 'heart-empty', 24, $name ),
		goodapps_icon( 'heart', 24, $name ),
		esc_html__( 'I love this app!', 'goodapps-guide' ),
		$count ? number_format_i18n( $count ) : ''
	);
}

function goodapps_loves( $app ) {
	return max( 0, (int) get_post_meta( $app, 'loves', true ) );
}

/* Where js/site.js sends each click */
add_action( 'rest_api_init', 'goodapps_register_love_route' );
function goodapps_register_love_route() {
	register_rest_route(
		'goodapps/v1',
		'/apps/(?P<id>\d+)/love',
		array(
			'methods'             => 'POST',
			'callback'            => 'goodapps_receive_love',
			'permission_callback' => '__return_true', // Anyone can love an app
			'args'                => array(
				'loved' => array(
					'type'     => 'boolean',
					'required' => true,
				),
			),
		)
	);
}

function goodapps_receive_love( $request ) {
	global $wpdb;
	$app = (int) $request['id'];

	if ( 'app' !== get_post_type( $app ) || 'publish' !== get_post_status( $app ) ) {
		return new WP_Error( 'not_found', __( 'That app isn’t in the guide.', 'goodapps-guide' ), array( 'status' => 404 ) );
	}

	// Browsers say where a request came from, so other websites can't click for their visitors.
	if ( ! in_array( $request->get_header( 'sec_fetch_site' ), array( null, 'same-origin' ), true ) ) {
		return new WP_Error( 'elsewhere', __( 'Please use the heart on the app’s page.', 'goodapps-guide' ), array( 'status' => 403 ) );
	}

	// We don't track who clicks, so limit how fast one app's count can change instead.
	$minute = "goodapps_loves_{$app}_" . floor( time() / MINUTE_IN_SECONDS );
	$clicks = (int) get_transient( $minute );
	if ( $clicks >= 30 ) {
		return new WP_Error( 'busy', __( 'Too many clicks at once. Please try again in a minute.', 'goodapps-guide' ), array( 'status' => 429 ) );
	}
	set_transient( $minute, $clicks + 1, 2 * MINUTE_IN_SECONDS );

	// Add to the count inside the database, so two clicks at the same moment both count.
	add_post_meta( $app, 'loves', 0, true );
	$wpdb->query(
		$wpdb->prepare(
			"UPDATE $wpdb->postmeta SET meta_value = GREATEST( 0, CAST( meta_value AS SIGNED ) + %d ) WHERE post_id = %d AND meta_key = 'loves'",
			$request['loved'] ? 1 : -1,
			$app
		)
	);
	wp_cache_delete( $app, 'post_meta' );

	return array( 'loves' => goodapps_loves( $app ) );
}

/* In the admin the count can be seen but not changed, so saving an app never undoes new clicks. */
add_filter( 'acf/prepare_field/key=field_app_loves', fn( $field ) => $field ? array( 'readonly' => 1 ) + $field : $field );
add_filter( 'acf/update_value/key=field_app_loves', fn( $value, $post_id ) => goodapps_loves( $post_id ), 10, 2 );
