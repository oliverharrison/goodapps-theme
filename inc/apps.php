<?php
/**
 * Apps: the guide's content type and taxonomies.
 *
 * The ACF fields live in acf-json/group_app_details.json. Each app is one entry
 * with a "versions" repeater, one row per listing (e.g. iOS + iPadOS, macOS, Linux).
 */

add_action( 'init', 'goodapps_register_apps' );
function goodapps_register_apps() {
	// Taxonomies come first so /apps/platform/linux/ is matched before /apps/{app}/.
	$taxonomies = array(
		'app_category' => array( 'Categories', 'Category', 'category' ),
		'app_platform' => array( 'Platforms', 'Platform', 'platform' ),
		'app_privacy'  => array( 'Privacy labels', 'Privacy label', 'privacy' ),
	);

	foreach ( $taxonomies as $taxonomy => list( $plural, $singular, $slug ) ) {
		$is_category = 'app_category' === $taxonomy;

		$args = array(
			'labels'             => array(
				'name'          => $plural,
				'singular_name' => $singular,
				'add_new_item'  => "Add $singular",
				'edit_item'     => "Edit $singular",
				'search_items'  => "Search $plural",
				'all_items'     => "All $plural",
			),
			'hierarchical'       => $is_category,
			'show_admin_column'  => true,
			'show_in_rest'       => true,
			'show_in_quick_edit' => $is_category,
			'rewrite'            => array(
				'slug'       => "apps/$slug",
				'with_front' => false,
			),
		);

		// Platforms and privacy labels are set from the versions, not by hand.
		if ( ! $is_category ) {
			$args['meta_box_cb']  = false;
			$args['show_in_menu'] = false;
		}

		register_taxonomy( $taxonomy, 'app', $args );
	}

	register_post_type(
		'app',
		array(
			'labels'       => array(
				'name'          => 'Apps',
				'singular_name' => 'App',
				'add_new_item'  => 'Add App',
				'edit_item'     => 'Edit App',
				'new_item'      => 'New App',
				'view_item'     => 'View App',
				'search_items'  => 'Search Apps',
				'not_found'     => 'No apps found',
				'all_items'     => 'All Apps',
			),
			'public'       => true,
			'has_archive'  => 'apps',
			'show_in_rest' => true,
			'menu_icon'    => 'dashicons-screenoptions',
			'supports'     => array( 'title', 'revisions' ),
			'rewrite'      => array(
				'slug'       => 'apps',
				'with_front' => false,
			),
		)
	);
}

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
