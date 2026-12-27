<?php
/**
 * Small helpers that templates use to read an app's details.
 */

/* The privacy labels, in order, with what each one means. */
function goodapps_privacy_labels() {
	return array(
		'not-collected' => array( 'Data not collected', 'The developer says the app collects no data.' ),
		'minimal'       => array( 'Minimal collection', 'It collects a little, such as crash reports, and nothing tied to who you are.' ),
		'transparent'   => array( 'Transparent data use', 'It collects data tied to you, and is clear about what and why.' ),
		'varies'        => array( 'Varies by platform', 'The answer is different on some platforms. The app’s page shows each one.' ),
	);
}

/* An app's label: one of the keys above, or empty if it hasn't been checked. */
function goodapps_app_privacy( $post_id = null ) {
	$labels = wp_list_pluck( get_the_terms( $post_id ?: get_the_ID(), 'app_privacy' ) ?: array(), 'slug' );
	return count( $labels ) > 1 ? 'varies' : ( $labels[0] ?? '' );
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
		'ios'    => 'iOS',
		'ipados' => 'iPadOS',
		'macos'  => 'macOS',
		'linux'  => 'Linux',
	);
}

function goodapps_app_icon( $size = 'thumbnail' ) {
	$icon = get_field( 'icon' );
	$id   = is_array( $icon ) ? $icon['ID'] : $icon;
	return $id ? wp_get_attachment_image( $id, $size, false, array( 'alt' => '' ) ) : '';
}
