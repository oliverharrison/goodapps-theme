<?php
/**
 * Menus, edited under Appearance > Menus.
 */

add_action( 'after_setup_theme', 'goodapps_register_menus' );
function goodapps_register_menus() {
	register_nav_menus(
		array(
			'header' => 'Header',
			'footer' => 'Footer',
		)
	);
}

/**
 * Print a menu as a plain list. Until one is chosen in the admin, show the site's main pages.
 */
function goodapps_menu( $location, $id = '' ) {
	$items = wp_nav_menu(
		array(
			'theme_location' => $location,
			'items_wrap'     => '%3$s',
			'depth'          => 1,
			'echo'           => false,
			'fallback_cb'    => 'goodapps_default_menu',
		)
	);
	printf( '<ul%s>%s</ul>', $id ? ' id="' . esc_attr( $id ) . '"' : '', $items );
}

function goodapps_default_menu( $args ) {
	$links = array(
		'/apps/'           => goodapps_list_page( 'apps' )[0],
		'/reviews/'        => goodapps_list_page( 'reviews' )[0],
		'/suggest-an-app/' => __( 'Suggest an app', 'goodapps-guide' ),
	);
	if ( 'footer' === $args['theme_location'] ) {
		$links += array(
			'/method/'         => __( 'Method', 'goodapps-guide' ),
			'/about/'          => __( 'About', 'goodapps-guide' ),
			'/contact/'        => __( 'Contact', 'goodapps-guide' ),
			'/privacy-policy/' => __( 'Privacy', 'goodapps-guide' ),
			'/terms/'          => __( 'Terms', 'goodapps-guide' ),
		);
	}

	$here  = trailingslashit( strtok( $_SERVER['REQUEST_URI'] ?? '/', '?' ) );
	$items = '';
	foreach ( $links as $path => $label ) {
		// Skip pages that haven't been published yet
		$page = get_page_by_path( trim( $path, '/' ) );
		if ( '/apps/' !== $path && ( ! $page || 'publish' !== $page->post_status ) ) {
			continue;
		}
		$items .= sprintf(
			'<li><a href="%s"%s>%s</a></li>',
			esc_url( home_url( $path ) ),
			$here === $path ? ' aria-current="page"' : '',
			esc_html( $label )
		);
	}
	return $items;
}
