<?php
/* An app in a list. With "feature" set, it's a wide card with screenshots (see inc/featured.php). */
$feature    = $args['feature'] ?? '';
$categories = get_the_terms( get_the_ID(), 'app_category' ) ?: array();
$platforms  = wp_list_pluck( get_the_terms( get_the_ID(), 'app_platform' ) ?: array(), 'slug' );
?>
<li<?php echo $feature ? ' class="feature" data-size="' . esc_attr( $feature ) . '"' : ''; ?>>
	<article>
		<header>
			<?php echo goodapps_app_icon(); ?>
			<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
			<p><?php echo implode( ' · ', array_filter( array( 'wide' === $feature ? '<strong>' . esc_html( goodapps_feature_label() ) . '</strong>' : '', implode( ', ', wp_list_pluck( $categories, 'name' ) ), esc_html( goodapps_app_price() ) ) ) ); ?></p>
		</header>
		<p><?php echo esc_html( ( $args['note'] ?? '' ) ?: get_field( 'tagline', get_the_ID() ) ); ?></p>
		<?php echo goodapps_platform_tags( $platforms ); ?>
		<footer><?php echo goodapps_privacy_badge( goodapps_app_privacy() ), goodapps_love_button( get_the_title() ), goodapps_open_source_mark( true ); ?></footer>
		<?php
		if ( $feature ) {
			goodapps_feature_pictures( 'large' === $feature ? 2 : 1 );
		}
		?>
	</article>
</li>
