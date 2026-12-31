<?php
/**
 * What search engines and shared links show: a description of each page, and a picture.
 *
 * The descriptions come from what's already written: an app's tagline and description, a
 * page's or review's excerpt, a category's description. The picture is images/share.jpg.
 */

function goodapps_page_description() {
	$text = '';

	if ( is_front_page() ) {
		$text = get_post_field( 'post_excerpt', get_queried_object_id() );
	} elseif ( is_singular( 'app' ) ) {
		$text = get_field( 'tagline' ) . ' ' . get_field( 'description' );
	} elseif ( is_singular() ) {
		// Without an excerpt, the first paragraph
		$text = get_post_field( 'post_excerpt', get_queried_object_id() );
		if ( ! $text && preg_match( '#<p[^>]*>(.+?)</p>#s', get_post_field( 'post_content', get_queried_object_id() ), $first ) ) {
			$text = $first[1];
		}
	} elseif ( is_tax() ) {
		$name = wp_specialchars_decode( single_term_title( '', false ) );
		$text = get_queried_object()->description ?: sprintf(
			is_tax( 'app_platform' )
				/* translators: %s: a platform, such as "Linux" */
				? __( 'Apps for %s that respect your privacy, each one reviewed by a person.', 'goodapps-guide' )
				/* translators: %s: a category, such as "Music" */
				: __( '%s: apps that respect your privacy, each one reviewed by a person.', 'goodapps-guide' ),
			$name
		);
	} elseif ( is_post_type_archive( array( 'app', 'review' ) ) ) {
		$text = goodapps_list_page( get_query_var( 'post_type' ) . 's' )[1];
	}

	$text = trim( preg_replace( '/\s+/', ' ', html_entity_decode( wp_strip_all_tags( $text ?: get_bloginfo( 'description' ) ), ENT_QUOTES ) ) );
	return mb_strlen( $text ) > 160 ? preg_replace( '/[\s,;:.–-]+\S*$/u', '', mb_substr( $text, 0, 158 ) ) . '…' : $text;
}

add_action( 'wp_head', 'goodapps_sharing_tags', 2 );
function goodapps_sharing_tags() {
	if ( is_404() || is_search() ) {
		return;
	}

	$description = goodapps_page_description();
	$title       = is_front_page() ? get_bloginfo( 'name' ) : wp_get_document_title();
	$path        = 'images/share.jpg';
	$tags        = array(
		'og:site_name'    => get_bloginfo( 'name' ),
		'og:type'         => is_singular( array( 'review', 'post' ) ) ? 'article' : 'website',
		'og:title'        => wp_specialchars_decode( $title, ENT_QUOTES ),
		'og:description'  => $description,
		'og:url'          => home_url( strtok( add_query_arg( array() ), '?' ) ),
		'og:image'        => add_query_arg( 'v', filemtime( get_theme_file_path( $path ) ), get_theme_file_uri( $path ) ),
		'og:image:width'  => 1200,
		'og:image:height' => 630,
		'og:image:alt'    => __( 'GoodApps Guide: a green bird singing on a branch', 'goodapps-guide' ),
	);

	if ( $description ) {
		printf( "<meta name=\"description\" content=\"%s\">\n", esc_attr( $description ) );
	}
	foreach ( array_filter( $tags ) as $name => $value ) {
		printf( "<meta property=\"%s\" content=\"%s\">\n", esc_attr( $name ), esc_attr( $value ) );
	}
	echo "<meta name=\"twitter:card\" content=\"summary_large_image\">\n";
}
