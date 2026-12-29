<?php
/* A paper panel. With a Heading 1 inside, it's the page's opening. */
$icon         = get_field( 'icon' );
$illustration = get_field( 'illustration' );
$template     = array(
	array( 'core/heading', array() ),
	array( 'core/paragraph', array() ),
	array( 'core/buttons', array() ),
);
$opening      = ! $is_preview && str_contains( $content, '<h1' );

echo $opening ? '<header>' : '<section class="paper">';
?>
	<div>
		<?php echo $icon ? goodapps_icon( $icon, 56 ) : ''; ?>
		<InnerBlocks template="<?php echo esc_attr( wp_json_encode( $template ) ); ?>" />
	</div>
	<?php
	if ( 'songbird' === $illustration ) {
		echo goodapps_illustration( 'songbird', 450 ), goodapps_illustration( 'sun', 120 );
	} elseif ( $illustration ) {
		echo goodapps_illustration( $illustration, 270 );
	}
echo $opening ? '</header>' : '</section>';
