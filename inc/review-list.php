<?php
/**
 * The Apps screen in the admin: which apps are still to review, and what each one is missing.
 *
 * An app is reviewed once every version has a privacy label and a date in "verified".
 * This is worked out from the fields each time, so there's nothing extra to keep up to date.
 */

/**
 * What's missing from an app: versions with no label, versions with a label but no date,
 * and other details that are good to have.
 */
function goodapps_review_gaps( $post_id ) {
	$names = acf_get_field( 'field_app_version_platforms' )['choices'] ?? array();
	$gaps  = array( 'label' => array(), 'date' => array(), 'details' => array(), 'verified' => '' );
	$count = (int) get_post_meta( $post_id, 'versions', true );
	$dates = array();

	for ( $i = 0; $i < $count; $i++ ) {
		$platforms = array_map( fn( $slug ) => $names[ $slug ] ?? $slug, (array) get_post_meta( $post_id, "versions_{$i}_platforms", true ) );
		$date      = get_post_meta( $post_id, "versions_{$i}_verified", true );
		$dates[]   = $date;

		if ( ! get_post_meta( $post_id, "versions_{$i}_privacy", true ) ) {
			$gaps['label'] = array_merge( $gaps['label'], $platforms );
		} elseif ( ! $date ) {
			$gaps['date'] = array_merge( $gaps['date'], $platforms );
		}
	}

	$details = array(
		'versions'           => __( 'versions', 'goodapps-guide' ),
		'description'        => __( 'description', 'goodapps-guide' ),
		'privacy_policy_url' => __( 'privacy policy link', 'goodapps-guide' ),
		'screenshots'        => __( 'screenshots', 'goodapps-guide' ),
	);
	$gaps['details'] = array_values( array_filter( $details, fn( $field ) => ! get_post_meta( $post_id, $field, true ), ARRAY_FILTER_USE_KEY ) );

	// The oldest date is the one that needs another look first. A label can have a missing date, so check that too.
	$gaps['reviewed'] = $count && ! $gaps['label'] && ! $gaps['date'] && ! in_array( '', $dates, true );
	$gaps['verified'] = $gaps['reviewed'] ? min( $dates ) : '';

	return $gaps;
}

/**
 * Every app's ID, sorted into "todo" and "done". Leaves out anything in the bin.
 */
function goodapps_review_lists() {
	static $lists = null;

	if ( null === $lists ) {
		$lists = array( 'todo' => array(), 'done' => array() );
		$apps  = get_posts( array( 'post_type' => 'app', 'post_status' => array( 'publish', 'future', 'draft', 'pending', 'private' ), 'numberposts' => -1, 'update_post_term_cache' => false ) );

		foreach ( $apps as $app ) {
			$lists[ goodapps_review_gaps( $app->ID )['reviewed'] ? 'done' : 'todo' ][] = $app->ID;
		}
	}

	return $lists;
}

/* Which of the two lists is open, if either */
function goodapps_review_view() {
	$view = sanitize_key( $_GET['review_status'] ?? '' );

	return in_array( $view, array( 'todo', 'done' ), true ) ? $view : '';
}

/* Links above the table, beside All and Published */
add_filter( 'views_edit-app', 'goodapps_review_links' );
function goodapps_review_links( $views ) {
	$labels = array( 'todo' => __( 'Still to review', 'goodapps-guide' ), 'done' => __( 'Reviewed', 'goodapps-guide' ) );

	foreach ( $labels as $view => $label ) {
		$views[ "review-$view" ] = sprintf(
			'<a href="%s"%s>%s <span class="count">(%s)</span></a>',
			esc_url( admin_url( "edit.php?post_type=app&review_status=$view" ) ),
			goodapps_review_view() === $view ? ' class="current" aria-current="page"' : '',
			esc_html( $label ),
			number_format_i18n( count( goodapps_review_lists()[ $view ] ) )
		);
	}

	return $views;
}

/* Show only that list's apps. A list with nothing in it shows nothing, not everything. */
add_action( 'pre_get_posts', 'goodapps_review_query' );
function goodapps_review_query( $query ) {
	if ( is_admin() && $query->is_main_query() && 'app' === $query->get( 'post_type' ) && goodapps_review_view() ) {
		$query->set( 'post__in', goodapps_review_lists()[ goodapps_review_view() ] ?: array( 0 ) );
	}
}

/* Stay in the same list when searching or filtering it */
add_action( 'restrict_manage_posts', 'goodapps_review_keep_view' );
function goodapps_review_keep_view( $post_type ) {
	if ( 'app' === $post_type && goodapps_review_view() ) {
		printf( '<input type="hidden" name="review_status" value="%s">', esc_attr( goodapps_review_view() ) );
	}
}

/* The column, straight after the name */
add_filter( 'manage_app_posts_columns', 'goodapps_review_column' );
function goodapps_review_column( $columns ) {
	$at = array_search( 'title', array_keys( $columns ), true ) + 1;

	return array_slice( $columns, 0, $at, true ) + array( 'review' => __( 'Review', 'goodapps-guide' ) ) + array_slice( $columns, $at, null, true );
}

add_action( 'manage_app_posts_custom_column', 'goodapps_review_cell', 10, 2 );
function goodapps_review_cell( $column, $post_id ) {
	if ( 'review' !== $column ) {
		return;
	}

	$gaps  = goodapps_review_gaps( $post_id );
	$lines = array();

	if ( $gaps['reviewed'] ) {
		/* translators: %s: a date */
		$lines[] = sprintf( __( 'Reviewed %s', 'goodapps-guide' ), wp_date( get_option( 'date_format' ), strtotime( $gaps['verified'] . ' 12:00' ) ) );
	}
	if ( $gaps['label'] ) {
		/* translators: %s: platforms, such as "Linux, Windows" */
		$lines[] = sprintf( __( 'No privacy label: %s', 'goodapps-guide' ), implode( ', ', array_unique( $gaps['label'] ) ) );
	}
	if ( $gaps['date'] ) {
		/* translators: %s: platforms, such as "Linux, Windows" */
		$lines[] = sprintf( __( 'Label to check: %s', 'goodapps-guide' ), implode( ', ', array_unique( $gaps['date'] ) ) );
	}
	if ( $gaps['details'] ) {
		/* translators: %s: details, such as "screenshots" */
		$lines[] = sprintf( __( 'Also missing: %s', 'goodapps-guide' ), implode( ', ', $gaps['details'] ) );
	}

	echo implode( '<br>', array_map( 'esc_html', $lines ) );
}
