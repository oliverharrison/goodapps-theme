<?php
/**
 * Small helpers that templates use to read an app's details.
 */

/**
 * The privacy labels, in order, with what each one means. The meanings can be changed
 * under Apps > Privacy labels, in each label's description.
 */
function goodapps_privacy_labels() {
	static $labels;
	if ( isset( $labels ) ) {
		return $labels;
	}

	$labels = array(
		'not-collected' => array( __( 'Data not collected', 'goodapps-guide' ), __( 'The developer says the app collects no data.', 'goodapps-guide' ) ),
		'minimal'       => array( __( 'Minimal collection', 'goodapps-guide' ), __( 'It collects a little, such as crash reports, and nothing tied to who you are.', 'goodapps-guide' ) ),
		'transparent'   => array( __( 'Transparent data use', 'goodapps-guide' ), __( 'It collects data tied to you, and is clear about what and why.', 'goodapps-guide' ) ),
		'varies'        => array( __( 'Varies by platform', 'goodapps-guide' ), __( 'The answer is different on some platforms. The app’s page shows each one.', 'goodapps-guide' ) ),
	);
	foreach ( get_terms( array( 'taxonomy' => 'app_privacy', 'hide_empty' => false ) ) as $term ) {
		if ( $term->description && isset( $labels[ $term->slug ] ) ) {
			$labels[ $term->slug ][1] = $term->description;
		}
	}
	return $labels;
}

/**
 * An app's overall label: one of the keys above. Empty until every platform has been
 * checked, so a label never speaks for a version nobody has looked at.
 */
function goodapps_app_privacy( $post_id = null ) {
	$versions = array_filter( (array) get_field( 'versions', $post_id ?: get_the_ID() ) );
	$labels   = array_unique( array_map( fn( $version ) => (string) $version['privacy'], $versions ) );
	if ( ! $labels || in_array( '', $labels, true ) ) {
		return '';
	}
	return count( $labels ) > 1 ? 'varies' : reset( $labels );
}

function goodapps_privacy_badge( $label ) {
	if ( ! $label ) {
		return '';
	}
	return sprintf(
		'<mark data-privacy="%s">%s %s</mark>',
		esc_attr( $label ),
		goodapps_icon( $label, 22 ),
		esc_html( goodapps_privacy_labels()[ $label ][0] )
	);
}

/**
 * The mark on open source apps, beside the heart. Cards have an icon with a bubble that opens;
 * an app's own page has room for the words.
 */
function goodapps_open_source_mark( $in_card = false ) {
	if ( ! get_field( 'open_source', get_the_ID() ) ) {
		return '';
	}
	$url   = esc_url( get_field( 'source_url', get_the_ID() ) );
	$label = esc_html__( 'Open source', 'goodapps-guide' );

	if ( $in_card ) {
		return sprintf(
			'<div data-open-source><button type="button" aria-expanded="false" aria-label="%1$s">%2$s</button><p>%1$s%3$s</p></div>',
			$label,
			goodapps_icon( 'open-source-empty' ) . goodapps_icon( 'open-source' ),
			$url ? sprintf( ' <a href="%s">%s</a>', $url, esc_html__( 'View the code', 'goodapps-guide' ) ) : ''
		);
	}

	return sprintf(
		$url ? '<a href="%1$s" data-open-source>%2$s %3$s</a>' : '<span data-open-source>%2$s %3$s</span>',
		$url,
		goodapps_icon( 'open-source-empty' ) . goodapps_icon( 'open-source' ),
		$label
	);
}

/* A list of platforms with their icons, always in the same order. */
function goodapps_platform_tags( $slugs ) {
	$items = '';
	foreach ( goodapps_platforms() as $slug => $name ) {
		if ( in_array( $slug, $slugs, true ) ) {
			$items .= '<li>' . goodapps_icon( $slug, 20 ) . esc_html( $name ) . '</li>';
		}
	}
	return $items ? "<ul class=\"tags\">$items</ul>" : '';
}

function goodapps_platforms() {
	return array(
		'ios'     => 'iOS',
		'ipados'  => 'iPadOS',
		'macos'   => 'macOS',
		'linux'   => 'Linux',
		'windows' => 'Windows',
		'android' => 'Android',
	);
}

function goodapps_app_icon( $size = 'thumbnail', $post_id = null ) {
	$icon = get_field( 'icon', $post_id ?: get_the_ID() ); // The ID matters inside a block, which has fields of its own
	$id   = is_array( $icon ) ? $icon['ID'] : $icon;
	return $id ? wp_get_attachment_image( $id, $size, false, array( 'alt' => '' ) ) : '';
}

function goodapps_purchase_models() {
	return array(
		'free'         => array( __( 'Free', 'goodapps-guide' ), '' ),
		'freemium'     => array( __( 'Freemium', 'goodapps-guide' ), __( 'Free to start, with paid extras', 'goodapps-guide' ) ),
		'one-time'     => array( __( 'One-time purchase', 'goodapps-guide' ), __( 'Pay once and keep it', 'goodapps-guide' ) ),
		'subscription' => array( __( 'Subscription', 'goodapps-guide' ), __( 'Pay monthly or yearly', 'goodapps-guide' ) ),
		'free-unlock'  => array( __( 'Free, with a one-time unlock', 'goodapps-guide' ), __( 'Pay once for the full version', 'goodapps-guide' ) ),
	);
}

/* An app's price in a few words, for its card. Empty until every version has one. */
function goodapps_app_price() {
	$models = array_unique( array_column( array_filter( (array) get_field( 'versions', get_the_ID() ) ), 'purchase_model' ) );
	if ( ! $models || in_array( '', $models, true ) ) {
		return '';
	}
	return count( $models ) > 1 ? __( 'Price varies', 'goodapps-guide' ) : goodapps_purchase_models()[ reset( $models ) ][0] ?? '';
}

/* Hearts for a rating out of five. */
function goodapps_hearts( $rating ) {
	$rating = (float) $rating;
	$hearts = '';
	for ( $i = 1; $i <= 5; $i++ ) {
		$hearts .= $i <= round( $rating ) ? goodapps_icon( 'heart', 22 ) : str_replace( '<svg ', '<svg opacity="0.25" ', goodapps_icon( 'heart', 22 ) );
	}
	/* translators: %s: a rating, such as 4.5 */
	$label = esc_html( sprintf( __( '%s out of 5', 'goodapps-guide' ), $rating ) );
	return "<span>$hearts <strong>$label</strong></span>";
}

/* The name and icon for a link, based on where it goes. */
function goodapps_link_details( $url ) {
	$host  = preg_replace( '/^www\./', '', (string) wp_parse_url( $url, PHP_URL_HOST ) );
	$known = array(
		'apps.apple.com'      => array( 'App Store', 'ios' ),
		'flathub.org'         => array( 'Flathub', 'linux' ),
		'snapcraft.io'        => array( 'Snapcraft', 'linux' ),
		'play.google.com'     => array( 'Google Play', 'android' ),
		'f-droid.org'         => array( 'F-Droid', 'android' ),
		'apps.microsoft.com'  => array( 'Microsoft Store', 'windows' ),
		'github.com'          => array( 'GitHub', 'open-source' ),
		'gitlab.com'          => array( 'GitLab', 'open-source' ),
		'codeberg.org'        => array( 'Codeberg', 'open-source' ),
	);
	return $known[ $host ] ?? array( $host, 'external' );
}

/**
 * Every place to get the app or read more, without repeats: the listings first,
 * then the source code, the website and any extra links.
 */
function goodapps_app_links() {
	$links = array();
	$add   = function ( $url, $note, $label = '', $icon = '' ) use ( &$links ) {
		$key = untrailingslashit( strtok( (string) $url, '?' ) );
		if ( ! $key ) {
			return;
		}
		list( $name, $default_icon ) = goodapps_link_details( $url );
		if ( isset( $links[ $key ] ) ) {
			$links[ $key ]['label'] = $label ?: $links[ $key ]['label'];
			if ( ! $label ) {
				$links[ $key ]['note'] = implode( ', ', array_unique( array_filter( array( $links[ $key ]['note'], $note ) ) ) );
			}
			return;
		}
		$links[ $key ] = array(
			'url'   => $url,
			'label' => $label ?: $name,
			'note'  => $note,
			'icon'  => $icon ?: $default_icon,
		);
	};

	$names = goodapps_platforms();
	foreach ( (array) get_field( 'versions' ) as $version ) {
		$platforms = array_intersect_key( $names, array_flip( (array) ( $version['platforms'] ?? array() ) ) );
		$icon      = array_key_first( $platforms ) ?? '';
		$add( $version['link'] ?? '', implode( ', ', $platforms ), '', $icon );
	}
	$add( get_field( 'source_url' ), __( 'Source code', 'goodapps-guide' ) );
	$website = get_field( 'website' );
	$add( $website, preg_replace( '/^www\./', '', (string) wp_parse_url( (string) $website, PHP_URL_HOST ) ), __( 'Website', 'goodapps-guide' ), 'external' );
	foreach ( (array) get_field( 'links' ) as $link ) {
		if ( $link ) {
			$add( $link['url'], goodapps_link_details( $link['url'] )[0], $link['label'] );
		}
	}
	return $links;
}

/* Up to three published apps from the same categories. */
function goodapps_similar_apps() {
	$categories = wp_list_pluck( get_the_terms( get_the_ID(), 'app_category' ) ?: array(), 'term_id' );
	if ( ! $categories ) {
		return array();
	}
	return get_posts(
		array(
			'post_type'    => 'app',
			'numberposts'  => 3,
			'post__not_in' => array( get_the_ID() ),
			'tax_query'    => array(
				array(
					'taxonomy' => 'app_category',
					'terms'    => $categories,
				),
			),
		)
	);
}

/* Turn a textarea with one point per line into a list. */
function goodapps_points( $text ) {
	$points = array_filter( array_map( 'trim', explode( "\n", (string) $text ) ) );
	return $points ? '<ul><li>' . implode( '</li><li>', array_map( 'esc_html', $points ) ) . '</li></ul>' : '';
}

/* Print a list of posts as cards, using parts/app-card.php or parts/review-card.php. */
function goodapps_cards( $posts, $part ) {
	global $post;
	echo '<ul class="cards">';
	foreach ( $posts as $post ) {
		setup_postdata( $post );
		get_template_part( "parts/$part" );
	}
	echo '</ul>';
	wp_reset_postdata();
}
