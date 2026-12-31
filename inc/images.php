<?php
/**
 * Logo, icons and favicon.
 *
 * All the icons live in images/icons.svg, each with a light and a dark drawing.
 * The CSS shows the right one, so templates only need the icon's name.
 */

/**
 * Get an icon. It's hidden from screen readers unless it's given a label.
 *
 * @param string $name  The icon's id in images/icons.svg, such as "heart".
 * @param int    $size  Width and height in pixels, before text scaling.
 * @param string $label Only needed when there's no text next to the icon.
 */
function goodapps_icon( $name, $size = 24, $label = '' ) {
	return goodapps_svg( 'icons', $name, $size, $size, $label );
}

/**
 * Get the logo: "wide" or "stacked".
 */
function goodapps_logo( $version = 'wide' ) {
	$sizes = array(
		'wide'    => array( 286, 49 ),
		'stacked' => array( 107, 96 ),
	);

	return goodapps_svg( 'logo', $version, ...$sizes[ $version ], label: get_bloginfo( 'name' ) );
}

/**
 * Get an illustration at a given width. The names are the ids in images/illustrations.svg.
 */
function goodapps_illustration( $name, $width ) {
	$shapes = array(
		'bird'      => 390 / 440,
		'sprig'     => 215 / 340,
		'sun'       => 1,
		'sparkle'   => 1,
		'birdhouse' => 300 / 260,
		'nest'      => 230 / 340,
		'feather'   => 280 / 250,
		'acorn'     => 280 / 260,
		'mushroom'  => 260 / 290,
		'snail'     => 240 / 340,
		'magnifier' => 1,
	);

	$drawing = goodapps_svg( 'illustrations', $name, $width, round( $width * $shapes[ $name ] ) );

	// The sun turns into a moon in dark mode, so it needs both
	if ( 'sun' === $name && preg_match( '#<use[^>]*/>#', $drawing, $sun ) ) {
		$drawing = str_replace( $sun[0], $sun[0] . str_replace( '#sun', '#moon', $sun[0] ), $drawing );
	}
	return $drawing;
}

/**
 * One of the smaller drawings, so pages of the same kind don't all look alike.
 * Each page always gets the same one.
 */
function goodapps_page_illustration() {
	$widths = array(
		'sprig'     => 250,
		'acorn'     => 170,
		'mushroom'  => 200,
		'snail'     => 230,
		'birdhouse' => 165,
		'nest'      => 250,
		'feather'   => 165,
	);
	$name   = array_keys( $widths )[ crc32( (string) get_post_field( 'post_name' ) ) % count( $widths ) ];
	return goodapps_illustration( $name, $widths[ $name ] );
}

function goodapps_svg( $file, $id, $width, $height, $label = '' ) {
	$path = "images/$file.svg";
	$url  = add_query_arg( 'v', filemtime( get_theme_file_path( $path ) ), get_theme_file_uri( $path ) ) . "#$id";
	$role = $label ? sprintf( 'role="img" aria-label="%s"', esc_attr( $label ) ) : 'aria-hidden="true"';

	// Sizes are in rem, where 1rem is 20px, so images grow with the text.
	return sprintf(
		'<svg %s viewBox="0 0 %d %d" style="width:%srem"><use href="%s"/></svg>',
		$role,
		$width,
		$height,
		$width / 20,
		esc_url( $url )
	);
}

/**
 * The songbird sings when it's clicked, and sleeps in dark mode. It's drawn right in the page, not linked
 * like the others, so js/site.js can bend its neck and CSS can move its notes.
 */
function goodapps_songbird( $width ) {
	$drawings = file_get_contents( get_theme_file_path( 'images/illustrations.svg' ) );
	if ( ! preg_match( '#<symbol id="songbird"[^>]*>(.*?)</symbol>#s', $drawings, $songbird ) ) {
		return '';
	}
	return sprintf(
		'<button type="button" id="songbird" aria-label="%s"><svg aria-hidden="true" viewBox="0 0 500 452" style="width:%srem">%s</svg></button>',
		esc_attr__( 'Say hello to the bird', 'goodapps-guide' ),
		$width / 20,
		$songbird[1]
	);
}

/* Favicon. A site icon set in the Customizer takes over. */
add_action( 'wp_head', 'goodapps_favicon' );
add_action( 'admin_head', 'goodapps_favicon' );
add_action( 'login_head', 'goodapps_favicon' );
function goodapps_favicon() {
	if ( has_site_icon() ) {
		return;
	}
	printf(
		'<link rel="icon" href="%s" type="image/svg+xml"><link rel="apple-touch-icon" href="%s">' . "\n",
		esc_url( get_theme_file_uri( 'images/favicon.svg' ) ),
		esc_url( get_theme_file_uri( 'images/apple-touch-icon.png' ) )
	);
}

/**
 * Screenshots open larger with the Lightbox with PhotoSwipe plugin.
 * Only load it on app pages that have some. scss/components/_lightbox.scss styles it.
 */
add_filter( 'lbwps_enabled', function() {
	return is_singular( 'app' ) && get_field( 'screenshots' );
} );
