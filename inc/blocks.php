<?php
/**
 * The block editor: our own blocks, and plain HTML from WordPress's blocks.
 *
 * WordPress adds classes, inline styles and scripts to its blocks. The filters here take
 * them off, so a heading is just <h2> and the theme's CSS styles it. Classes typed under
 * Advanced > Additional CSS class are kept.
 *
 *   Columns   <div class="grid">, or the "Main and sidebar" style with an <aside>
 *   Buttons   <p><a role="button">
 *   Accordion <details>, with no script
 */

/* Our blocks. Their fields are edited in the admin under ACF. */
add_action( 'init', 'goodapps_register_blocks' );
function goodapps_register_blocks() {
	foreach ( glob( get_theme_file_path( 'blocks/*/block.json' ) ) as $file ) {
		register_block_type( $file );
	}
	register_block_style(
		'core/button',
		array(
			'name'  => 'brushed',
			'label' => __( 'Brushed link', 'goodapps-guide' ),
		)
	);
	register_block_style(
		'core/columns',
		array(
			'name'  => 'sidebar',
			'label' => __( 'Main and sidebar', 'goodapps-guide' ),
		)
	);
	register_block_pattern_category( 'goodapps', array( 'label' => __( 'GoodApps Guide', 'goodapps-guide' ) ) );
}

add_filter( 'acf/blocks/wrap_frontend_innerblocks', '__return_false' );

/* The blocks offered in the editor: ones the theme styles. */
add_filter( 'allowed_block_types_all', 'goodapps_allowed_blocks' );
function goodapps_allowed_blocks() {
	$core = array( 'paragraph', 'heading', 'list', 'list-item', 'quote', 'image', 'table', 'code', 'separator', 'buttons', 'button', 'columns', 'column', 'group', 'details', 'accordion', 'accordion-item', 'accordion-heading', 'accordion-panel', 'block', 'pattern', 'shortcode' );
	return array_merge(
		array_map( fn( $name ) => "core/$name", $core ),
		array_keys( array_filter( WP_Block_Type_Registry::get_instance()->get_all_registered(), fn( $name ) => str_starts_with( $name, 'goodapps/' ), ARRAY_FILTER_USE_KEY ) )
	);
}

/* Hide design controls that would have no effect, and don't load WordPress's block CSS and scripts on the site. */
add_filter( 'register_block_type_args', 'goodapps_plain_blocks', 10, 2 );
function goodapps_plain_blocks( $args, $name ) {
	if ( ! str_starts_with( $name, 'core/' ) ) {
		return $args;
	}

	$args['supports'] = array_diff_key( $args['supports'] ?? array(), array_flip( array( 'align', 'alignWide', 'background', 'color', 'dimensions', 'position', 'shadow', 'spacing', 'typography', '__experimentalBorder' ) ) );
	if ( is_array( $args['supports']['layout'] ?? null ) ) {
		$args['supports']['layout'] = array_merge( $args['supports']['layout'], array( 'allowEditing' => false, 'allowSwitching' => false ) );
	}

	if ( ! is_admin() ) {
		$args['style_handles']          = array();
		$args['view_script_handles']    = array();
		$args['view_script_module_ids'] = array();
	}
	return $args;
}
remove_filter( 'render_block', 'wp_render_layout_support_flag', 10 );

/* What's inside a block's outer <div>. */
function goodapps_unwrap( $html ) {
	return preg_replace( '#^\s*<div[^>]*>|</div>\s*$#', '', $html );
}

add_filter( 'render_block_core/column', 'goodapps_plain_column', 10, 2 );
function goodapps_plain_column( $html, $block ) {
	$class = $block['attrs']['className'] ?? '';
	return '<div data-column' . ( $class ? ' class="' . esc_attr( $class ) . '"' : '' ) . '>' . goodapps_unwrap( $html ) . '</div>';
}

add_filter( 'render_block_core/columns', 'goodapps_plain_columns', 10, 2 );
function goodapps_plain_columns( $html, $block ) {
	$html    = rtrim( goodapps_unwrap( $html ) );
	$sidebar = goodapps_has_sidebar( $block );
	$last    = strrpos( $html, '<div data-column' );
	if ( $sidebar && $last ) {
		$html = substr( $html, 0, $last ) . '<aside' . substr( $html, $last + strlen( '<div data-column' ), -strlen( '</div>' ) ) . '</aside>';
	}
	$class = trim( ( $sidebar ? 'with-aside ' : 'grid ' ) . ( $block['attrs']['className'] ?? '' ) );
	return '<div class="' . esc_attr( $class ) . '">' . str_replace( '<div data-column', '<div', $html ) . '</div>';
}

function goodapps_has_sidebar( $block ) {
	return 'core/columns' === $block['blockName'] && str_contains( $block['attrs']['className'] ?? '', 'is-style-sidebar' );
}

add_filter( 'render_block_core/buttons', fn( $html ) => '<p>' . trim( goodapps_unwrap( $html ) ) . '</p>' );
add_filter( 'render_block_core/button', 'goodapps_plain_button', 10, 2 );
function goodapps_plain_button( $html, $block ) {
	$link = new WP_HTML_Tag_Processor( goodapps_unwrap( $html ) );
	if ( ! $link->next_tag() ) {
		return $html;
	}
	$class = $block['attrs']['className'] ?? '';
	$link->remove_attribute( 'class' );
	if ( str_contains( $class, 'is-style-brushed' ) ) {
		$link->add_class( 'brushed' );
	} else {
		$link->set_attribute( 'role', 'button' );
		if ( str_contains( $class, 'is-style-outline' ) ) {
			$link->add_class( 'outline' );
		}
	}
	return $link->get_updated_html() . ' ';
}

/* Accordions: the browser opens and closes these itself. */
add_filter( 'render_block_core/accordion-heading', fn( $html ) => '<summary>' . wp_kses_post( preg_match( '#toggle-title"[^>]*>(.*?)</span>\s*(?:<span|</button)#s', $html, $title ) ? $title[1] : wp_strip_all_tags( $html ) ) . '</summary>' );
add_filter( 'render_block_core/accordion-panel', 'goodapps_unwrap' );
add_filter( 'render_block_core/accordion-item', fn( $html, $block ) => '<details data-item' . ( empty( $block['attrs']['openByDefault'] ) ? '>' : ' open>' ) . goodapps_unwrap( $html ) . '</details>', 10, 2 );
add_filter( 'render_block_core/accordion', 'goodapps_plain_accordion', 10, 2 );
function goodapps_plain_accordion( $html, $block ) {
	// Items that share a name close each other
	$name = empty( $block['attrs']['autoclose'] ) ? '' : ' name="' . wp_unique_id( 'accordion-' ) . '"';
	return str_replace( '<details data-item', "<details$name", goodapps_unwrap( $html ) );
}

/* Last, take WordPress's own classes off everything else. It needs them until now to size images. */
add_filter( 'the_content', 'goodapps_remove_block_classes', 99 );
function goodapps_remove_block_classes( $html ) {
	$tags = new WP_HTML_Tag_Processor( $html );
	while ( $tags->next_tag() ) {
		foreach ( iterator_to_array( $tags->class_list() ) as $class ) {
			if ( preg_match( '/^(wp-|has-|is-|size-|align)/', $class ) ) {
				$tags->remove_class( $class );
			}
		}
	}
	return preg_replace( '/<([a-z][a-z0-9]*) +>/', '<$1>', $tags->get_updated_html() ); // <p > to <p>
}

/**
 * Print a page's blocks. Writing is kept to a comfortable width; paper panels, cards,
 * groups and columns with a sidebar get the whole page. A page that's still empty shows
 * the pattern instead.
 *
 * @param string $pattern A file in the patterns folder, such as "homepage".
 */
function goodapps_page_content( $pattern = '' ) {
	$content = get_the_content();
	if ( '' === trim( $content ) && $pattern ) {
		ob_start();
		include get_theme_file_path( "patterns/$pattern.php" );
		$content = ob_get_clean();
	}

	$html    = '';
	$writing = '';
	foreach ( parse_blocks( $content ) as $block ) {
		if ( in_array( $block['blockName'], array( 'goodapps/paper', 'goodapps/cards', 'goodapps/feature', 'core/group' ), true ) || goodapps_has_sidebar( $block ) ) {
			$html   .= goodapps_prose( $writing ) . serialize_block( $block );
			$writing = '';
		} else {
			$writing .= serialize_block( $block );
		}
	}
	echo apply_filters( 'the_content', $html . goodapps_prose( $writing ) );
}

/* A piece of text, written the way blocks store it. Used by the patterns. */
function goodapps_block_text( $text ) {
	return wp_json_encode( $text, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE );
}

function goodapps_prose( $writing ) {
	return trim( $writing ) ? "<div class=\"prose\">$writing</div>" : '';
}

/* Does this page start with its own paper panel, instead of the usual title? */
function goodapps_has_opening() {
	if ( is_front_page() && '' === trim( get_the_content() ) ) {
		return true; // The homepage pattern has one
	}
	$blocks = array_filter( parse_blocks( get_the_content() ), fn( $block ) => $block['blockName'] );
	return 'goodapps/paper' === ( reset( $blocks )['blockName'] ?? '' );
}

/* Show the site's own styles inside the editor's preview, so blocks look like the finished page. */
add_filter( 'block_editor_settings_all', 'goodapps_editor_preview' );
function goodapps_editor_preview( $settings ) {
	$url = add_query_arg( 'ver', filemtime( get_theme_file_path( 'css/main.css' ) ), get_theme_file_uri( 'css/main.css' ) );

	$settings['__unstableResolvedAssets']['styles'] = ( $settings['__unstableResolvedAssets']['styles'] ?? '' ) . '<link rel="stylesheet" id="goodapps-main-css" href="' . esc_url( $url ) . '">';
	return $settings;
}

/* Rows and stacks need WordPress's layout CSS, so leave them out. */
add_action( 'enqueue_block_editor_assets', 'goodapps_editor_script' );
function goodapps_editor_script() {
	wp_enqueue_script( 'goodapps-editor', get_theme_file_uri( 'js/editor.js' ), array( 'wp-blocks', 'wp-dom-ready', 'wp-edit-post' ), filemtime( get_theme_file_path( 'js/editor.js' ) ), true );
}
