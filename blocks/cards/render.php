<?php
/* The newest apps, reviews or blog posts. */
$type  = get_field( 'show' ) ?: 'app';
$more  = get_field( 'link_text' ) ? get_post_type_archive_link( $type ) : ''; // The blog has no address until it has a page
$items = get_posts(
	array(
		'post_type'   => $type,
		'numberposts' => (int) get_field( 'count' ) ?: 6,
	)
);
if ( ! $items ) {
	echo $is_preview ? '<p>' . esc_html__( 'Nothing to show yet.', 'goodapps-guide' ) . '</p>' : '';
	return;
}
?>
<section>
	<header>
		<h2><?php echo esc_html( get_field( 'heading' ) ); ?></h2>
		<?php if ( $more ) { ?>
			<a class="brushed" href="<?php echo esc_url( $more ); ?>"><?php echo esc_html( get_field( 'link_text' ) ); ?></a>
		<?php } ?>
	</header>
	<?php goodapps_cards( $items, 'app' === $type ? 'app-card' : 'review-card' ); ?>
</section>
