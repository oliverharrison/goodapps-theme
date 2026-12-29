<?php get_header(); ?>
<main id="content" class="container">
	<header>
		<div>
			<h1><?php echo goodapps_text( 'missing_title' ); ?></h1>
			<p><?php echo goodapps_text( 'missing_text' ); ?></p>
			<a href="<?php echo esc_url( get_post_type_archive_link( 'app' ) ); ?>" role="button"><?php echo goodapps_text( 'missing_button' ); ?></a>
		</div>
		<?php echo goodapps_illustration( 'bird', 270 ); ?>
	</header>
</main>
<?php
get_footer();
