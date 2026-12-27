<?php get_header(); ?>
<main id="content" class="container">
	<header>
		<div>
			<h1>Nothing on this branch</h1>
			<p>This page has moved or never existed.</p>
			<a href="<?php echo esc_url( get_post_type_archive_link( 'app' ) ); ?>" role="button">Browse the guide</a>
		</div>
		<?php echo goodapps_illustration( 'bird', 270 ); ?>
	</header>
</main>
<?php
get_footer();
