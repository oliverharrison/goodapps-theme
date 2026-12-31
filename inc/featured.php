<?php
/**
 * Featured apps, each picked by hand:
 *
 *   Homepage         the Featured app block
 *   The guide        Apps > Featured: a slim one above the guide, and one between the cards
 *   Each category    Apps > Categories, on the category itself
 *
 * A place with no app chosen shows nothing.
 */

/* The chosen app, if it's published. */
function goodapps_featured_app( $id ) {
	$app = $id ? get_post( $id ) : null;
	return $app && 'app' === $app->post_type && 'publish' === $app->post_status ? $app : null;
}

function goodapps_feature_label() {
	return get_field( 'feature_label', 'option' ) ?: __( 'A favourite of ours', 'goodapps-guide' );
}

/**
 * Print a featured app as a wide card, for use inside a list of cards.
 *
 * @param WP_Post $app
 * @param string  $note  Why it was picked. Without one, it's the app's tagline, or the start of its description on the large card.
 * @param bool    $large The homepage's bigger version, which has its own heading.
 */
function goodapps_feature_card( $app, $note = '', $large = false ) {
	global $post;
	$before = $post;
	$post   = $app;
	if ( $large && ! $note ) {
		$note = wp_trim_words( get_field( 'description', $app->ID ), 45 );
	}
	setup_postdata( $post );
	get_template_part( 'parts/app-card', null, array( 'feature' => $large ? 'large' : 'wide', 'note' => $note ) );
	$post = $before;
	if ( $post ) {
		setup_postdata( $post );
	}
}

/* Its first screenshots, on coloured paper. Tall ones can sit side by side; a wide one is shown alone. */
function goodapps_feature_pictures( $most ) {
	$pictures = array_filter( (array) get_field( 'screenshots', get_the_ID() ) );
	$wide     = array_filter( $pictures, fn( $image ) => $image['width'] > $image['height'] );
	$pictures = $wide ? array_slice( $wide, 0, 1 ) : array_slice( $pictures, 0, $most );
	if ( ! $pictures ) {
		return;
	}
	echo '<figure', $wide ? ' class="wide"' : '', '>';
	foreach ( $pictures as $image ) {
		echo wp_get_attachment_image( $image['ID'], 'medium_large', false, array( 'alt' => '' ) );
	}
	echo '</figure>';
}

/**
 * The app to show between the cards: the category's own when one category is chosen, or
 * the guide's when nothing is. Not on searches, other filters or later pages.
 *
 * @return array|null The app, its note, and how many cards go before it.
 */
function goodapps_guide_feature() {
	global $wp_query;
	$count    = $wp_query->found_posts;
	$filters  = goodapps_filters();
	$category = $filters['category'];
	if ( is_paged() || $filters['q'] || $filters['platform'] || $filters['privacy'] || $filters['source'] || count( $category ) > 1 || $count < 6 ) {
		return null;
	}

	$from = $category ? get_term_by( 'slug', $category[0], 'app_category' ) : 'option';
	$app  = goodapps_featured_app( get_field( 'feature_app', $from ) );
	if ( ! $app ) {
		return null;
	}

	// About halfway through, but never far down, and not right beside the app's ordinary card.
	// An even number keeps the rows of two full.
	$place = min( 6, 2 * intdiv( $count, 4 ) );
	$own   = array_search( $app->ID, array_column( $wp_query->posts, 'ID' ), true );
	if ( false !== $own && $own >= $place - 2 && $own < $place + 2 ) {
		$place = $own >= $place && $place > 2 ? $place - 2 : min( $place + 2, 2 * intdiv( $wp_query->post_count, 2 ) );
	}
	return array( $app, get_field( 'feature_note', $from ), $place );
}

/* The slim one above the guide, only while nothing is filtered. */
function goodapps_guide_strip() {
	$filters = goodapps_filters();
	unset( $filters['sort'] );
	$app = is_paged() || array_filter( $filters ) ? null : goodapps_featured_app( get_field( 'strip_app', 'option' ) );
	if ( ! $app ) {
		return;
	}
	printf(
		'<aside><a class="strip" href="%s">%s<span><small>%s</small> <strong>%s</strong> <span>%s</span></span>%s</a></aside>',
		esc_url( get_permalink( $app ) ),
		goodapps_app_icon( 'thumbnail', $app->ID ),
		esc_html( goodapps_feature_label() ),
		esc_html( get_the_title( $app ) ),
		esc_html( get_field( 'strip_note', 'option' ) ?: get_field( 'tagline', $app->ID ) ),
		goodapps_icon( 'heart', 28 )
	);
}
