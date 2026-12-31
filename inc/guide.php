<?php
/**
 * The guide: searching, filtering and sorting apps.
 *
 * Everything is a plain form that reloads /apps/ with the choices in the address,
 * so it works without JavaScript and any view can be bookmarked or shared.
 */

/* The visitor's choices. Only values that exist are kept. A category, platform or privacy page counts as choosing it. */
function goodapps_filters() {
	static $filters;
	if ( isset( $filters ) ) {
		return $filters;
	}

	$filters = array( 'q' => sanitize_text_field( wp_unslash( is_string( $_GET['q'] ?? null ) ? $_GET['q'] : '' ) ) );

	foreach ( array( 'platform', 'privacy', 'category' ) as $name ) {
		$slugs            = array_map( 'sanitize_title', array_filter( array_merge( (array) ( $_GET[ $name ] ?? array() ), (array) get_query_var( "app_$name" ) ), 'is_string' ) );
		$filters[ $name ] = array_values( array_filter( array_unique( $slugs ), fn( $slug ) => term_exists( $slug, "app_$name" ) ) );
	}

	$filters['source'] = in_array( 'open', (array) ( $_GET['source'] ?? array() ), true ) ? array( 'open' ) : array();

	$filters['sort'] = 'name' === ( $_GET['sort'] ?? '' ) ? 'name' : 'new';
	return $filters;
}

/**
 * The title and intro of a page that lists things: "apps" or "reviews". They come from the
 * title and excerpt of the page with that address, under Pages.
 */
function goodapps_list_page( $slug ) {
	static $pages = array();
	if ( isset( $pages[ $slug ] ) ) {
		return $pages[ $slug ];
	}

	$text = array(
		'apps'    => array( __( 'The guide', 'goodapps-guide' ), __( 'Every app here has been reviewed by a person.', 'goodapps-guide' ) ),
		'reviews' => array( __( 'Reviews', 'goodapps-guide' ), __( 'Longer looks at the apps in the guide.', 'goodapps-guide' ) ),
	)[ $slug ];
	$page = get_page_by_path( $slug );
	if ( $page && 'publish' === $page->post_status ) {
		$text = array( $page->post_title, $page->post_excerpt ?: $text[1] );
	}
	return $pages[ $slug ] = $text;
}

/* Use those titles in the browser tab too. */
add_filter( 'post_type_archive_title', fn( $title, $type ) => in_array( $type, array( 'app', 'review' ), true ) ? goodapps_list_page( $type . 's' )[0] : $title, 10, 2 );

add_action( 'pre_get_posts', 'goodapps_filter_apps' );
function goodapps_filter_apps( $query ) {
	if ( is_admin() || ! $query->is_main_query() || ! ( $query->is_post_type_archive( 'app' ) || $query->is_tax( array( 'app_category', 'app_platform', 'app_privacy' ) ) ) ) {
		return;
	}

	$filters = goodapps_filters();
	$query->set( 'posts_per_page', 24 );

	if ( 'name' === $filters['sort'] ) {
		$query->set( 'orderby', 'title' );
		$query->set( 'order', 'ASC' );
	}

	$tax_query = array();
	foreach ( array( 'platform', 'privacy', 'category' ) as $name ) {
		if ( $filters[ $name ] ) {
			$tax_query[] = array(
				'taxonomy' => "app_$name",
				'field'    => 'slug',
				'terms'    => $filters[ $name ],
			);
		}
	}
	if ( $tax_query ) {
		$query->set( 'tax_query', $tax_query );
	}

	$meta_query = array();
	if ( $filters['source'] ) {
		$meta_query[] = array(
			'key'   => 'open_source',
			'value' => '1',
		);
	}

	// With both chosen, one of the app's listings has to match the platform and the label.
	if ( $filters['platform'] && $filters['privacy'] ) {
		$pairs = array();
		foreach ( $filters['platform'] as $platform ) {
			foreach ( $filters['privacy'] as $privacy ) {
				$pairs[] = "$platform:$privacy";
			}
		}
		$meta_query[] = array(
			'key'     => '_listing',
			'value'   => $pairs,
			'compare' => 'IN',
		);
	}
	if ( $meta_query ) {
		$query->set( 'meta_query', $meta_query );
	}

	if ( '' !== $filters['q'] ) {
		$query->set( 'post__in', goodapps_search_apps( $filters['q'] ) ?: array( 0 ) );
	}
}

/* Find apps whose name, tagline, developer, category or platform contains the words. */
function goodapps_search_apps( $words ) {
	global $wpdb;
	$like = '%' . $wpdb->esc_like( $words ) . '%';

	return $wpdb->get_col(
		$wpdb->prepare(
			"SELECT DISTINCT p.ID FROM $wpdb->posts p
			LEFT JOIN $wpdb->postmeta m ON m.post_id = p.ID AND m.meta_key IN ( 'tagline', 'developer' )
			LEFT JOIN $wpdb->term_relationships r ON r.object_id = p.ID
			LEFT JOIN $wpdb->term_taxonomy x ON x.term_taxonomy_id = r.term_taxonomy_id
			LEFT JOIN $wpdb->terms t ON t.term_id = x.term_id
			WHERE p.post_type = 'app' AND p.post_status = 'publish'
			AND ( p.post_title LIKE %s OR m.meta_value LIKE %s OR t.name LIKE %s )",
			$like,
			$like,
			$like
		)
	);
}

/* The address of the guide with one choice removed. */
function goodapps_url_without( $name, $value = null ) {
	$filters = goodapps_filters();

	$filters[ $name ] = null === $value ? '' : array_values( array_diff( $filters[ $name ], array( $value ) ) );
	if ( 'new' === $filters['sort'] ) {
		unset( $filters['sort'] );
	}
	return add_query_arg( urlencode_deep( array_filter( $filters ) ), get_post_type_archive_link( 'app' ) );
}

/* One checkbox in the filters. */
function goodapps_filter_box( $name, $slug, $label ) {
	return sprintf(
		'<label><input type="checkbox" name="%s[]" value="%s"%s> %s</label>',
		esc_attr( $name ),
		esc_attr( $slug ),
		checked( in_array( (string) $slug, goodapps_filters()[ $name ], true ), true, false ),
		esc_html( $label )
	);
}

/* A set of checkboxes for one filter. */
function goodapps_filter_group( $name, $legend, $options ) {
	echo '<fieldset><legend>', esc_html( $legend ), '</legend>';
	foreach ( $options as $slug => $label ) {
		echo goodapps_filter_box( $name, $slug, $label );
	}
	echo '</fieldset>';
}

/**
 * The categories that have apps, inside their groups, with the fullest first. A group is a
 * category with others under it (Apps > Categories > Parent Category).
 */
function goodapps_category_groups() {
	$terms = get_terms(
		array(
			'taxonomy' => 'app_category',
			'orderby'  => 'count',
			'order'    => 'DESC',
		)
	);

	$groups = array();
	foreach ( $terms as $term ) {
		if ( ! $term->parent ) {
			$groups[ $term->term_id ] = array(
				'slug'       => $term->slug,
				'name'       => wp_specialchars_decode( $term->name ),
				'apps'       => $term->count,
				'categories' => array(),
			);
		}
	}
	foreach ( $terms as $term ) {
		if ( isset( $groups[ $term->parent ] ) ) {
			$groups[ $term->parent ]['categories'][ $term->slug ] = wp_specialchars_decode( $term->name );
			$groups[ $term->parent ]['apps']                     += $term->count;
		}
	}
	usort( $groups, fn( $a, $b ) => $b['apps'] <=> $a['apps'] );
	return $groups;
}

/* The category filter. Each group can be chosen whole, or opened to choose from inside it. */
function goodapps_category_filter( $groups ) {
	echo '<fieldset><legend>', esc_html__( 'Category', 'goodapps-guide' ), '</legend>';
	foreach ( $groups as $group ) {
		$whole = goodapps_filter_box( 'category', $group['slug'], $group['name'] );
		if ( ! $group['categories'] ) {
			echo $whole;
			continue;
		}
		$boxes = '';
		foreach ( $group['categories'] as $slug => $name ) {
			$boxes .= goodapps_filter_box( 'category', $slug, $name );
		}
		printf(
			'<div class="group">%s<details%s><summary aria-label="%s"></summary>%s</details></div>',
			$whole,
			array_intersect( array_keys( $group['categories'] ), goodapps_filters()['category'] ) ? ' open' : '',
			/* translators: %s: a group of categories */
			esc_attr( sprintf( __( 'Categories in %s', 'goodapps-guide' ), $group['name'] ) ),
			$boxes
		);
	}
	echo '</fieldset>';
}
