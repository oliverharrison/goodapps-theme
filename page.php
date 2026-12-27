<?php get_header(); ?>
<main id="content" class="container">
<?php
	while ( have_posts() ) {
		the_post();
		get_template_part( 'content', 'page' );
	}
?>
</main>
<?php get_footer();
