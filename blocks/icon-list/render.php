<?php
/* Steps with icons. */
$items = get_field( 'items' ) ?: array();
if ( ! $items && $is_preview ) {
	echo '<p>', esc_html__( 'Add the first item in the block’s settings.', 'goodapps-guide' ), '</p>';
}
?>
<ol class="with-icons">
	<?php foreach ( $items as $item ) { ?>
		<li><?php echo goodapps_icon( $item['icon'], 44 ); ?><div><h3><?php echo esc_html( $item['heading'] ); ?></h3><p><?php echo esc_html( $item['text'] ); ?></p></div></li>
	<?php } ?>
</ol>
