<?php get_header(); ?>
<main id="content" class="container">
	<header>
		<div>
			<h1><?php esc_html_e( 'Nothing on this branch', 'goodapps-guide' ); ?></h1>
			<p><?php esc_html_e( 'This page has moved or never existed.', 'goodapps-guide' ); ?></p>
			<a href="<?php echo esc_url( get_post_type_archive_link( 'app' ) ); ?>" role="button"><?php esc_html_e( 'Browse the guide', 'goodapps-guide' ); ?></a>
		</div>
		<?php echo goodapps_illustration( 'birdhouse', 210 ); ?>
	</header>
</main>
<?php
get_footer();
