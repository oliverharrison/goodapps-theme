<?php
/**
 * Apps: the parts of the guide's content type that need code.
 *
 * The post type, its taxonomies and its fields are edited in the admin under ACF.
 * ACF saves them to acf-json, so change them on the local site and commit the files.
 * Each app is one entry with a "versions" repeater, one row per listing
 * (e.g. iOS + iPadOS, macOS, Linux).
 */

/* Without this, WordPress takes /apps/platform/linux/ for a file attached to an app. */
add_filter( 'app_rewrite_rules', fn( $rules ) => array_filter( $rules, fn( $query ) => ! str_contains( $query, 'attachment=' ) ) );

/**
 * Copy each version's platforms and privacy label to the app's taxonomies,
 * so the guide can be filtered by them.
 */
add_action( 'acf/save_post', 'goodapps_sync_app_terms', 20 );
function goodapps_sync_app_terms( $post_id ) {
	if ( ! is_numeric( $post_id ) || 'app' !== get_post_type( $post_id ) ) {
		return;
	}

	$versions  = get_field( 'versions', $post_id ) ?: array();
	$platforms = array_merge( array(), ...array_map( fn( $version ) => (array) $version['platforms'], $versions ) );
	$privacy   = array_column( $versions, 'privacy' );

	goodapps_set_terms_from_choices( $post_id, $platforms, 'app_platform', 'field_app_version_platforms' );
	goodapps_set_terms_from_choices( $post_id, $privacy, 'app_privacy', 'field_app_version_privacy' );

	// Also keep each platform and label together, such as "linux:minimal". Filtering by both
	// then finds apps where that platform has that label, not just any app with one of each.
	delete_post_meta( $post_id, '_listing' );
	foreach ( $versions as $version ) {
		foreach ( (array) $version['platforms'] as $platform ) {
			if ( $version['privacy'] ) {
				add_post_meta( $post_id, '_listing', "$platform:{$version['privacy']}" );
			}
		}
	}
}

/**
 * Assign terms by slug, creating any that don't exist yet with the label from the ACF field.
 */
function goodapps_set_terms_from_choices( $post_id, $slugs, $taxonomy, $field_key ) {
	$slugs   = array_unique( array_filter( $slugs ) );
	$choices = acf_get_field( $field_key )['choices'] ?? array();

	foreach ( $slugs as $slug ) {
		if ( ! term_exists( $slug, $taxonomy ) ) {
			wp_insert_term( $choices[ $slug ] ?? $slug, $taxonomy, array( 'slug' => $slug ) );
		}
	}

	wp_set_object_terms( $post_id, array_values( $slugs ), $taxonomy );
}
