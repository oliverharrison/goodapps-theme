<?php
$categories = get_the_terms( get_the_ID(), 'app_category' ) ?: array();
$platforms  = wp_list_pluck( get_the_terms( get_the_ID(), 'app_platform' ) ?: array(), 'slug' );
?>
<li>
	<article>
		<header>
			<?php echo goodapps_app_icon(); ?>
			<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
			<p><?php echo implode( ', ', wp_list_pluck( $categories, 'name' ) ); ?></p>
		</header>
		<p><?php echo esc_html( get_field( 'tagline' ) ); ?></p>
		<?php echo goodapps_platform_tags( $platforms ), goodapps_privacy_badge( goodapps_app_privacy() ); ?>
	</article>
</li>
