<?php
/* One app, shown large. Nothing appears on the site until an app is chosen. */
$app = goodapps_featured_app( get_field( 'app' ) );
if ( ! $app ) {
	echo $is_preview ? '<p>' . esc_html__( 'Choose an app to feature.', 'goodapps-guide' ) . '</p>' : '';
	return;
}
?>
<section>
	<h2><?php echo esc_html( get_field( 'heading' ) ?: goodapps_feature_label() ); ?></h2>
	<ul class="cards">
		<?php goodapps_feature_card( $app, get_field( 'note' ), true ); ?>
	</ul>
</section>
