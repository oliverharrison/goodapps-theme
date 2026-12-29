<?php
/**
 * Pages, including the homepage. Everything below the title is edited in the block editor.
 */
get_header();
the_post();
?>
<main id="content" class="container">
	<?php if ( ! goodapps_has_opening() ) { ?>
		<header>
			<div>
				<h1><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) { ?>
					<p><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php } ?>
			</div>
			<?php echo is_page( 'about' ) ? goodapps_illustration( 'bird', 250 ) : goodapps_illustration( 'sprig', 250 ); ?>
		</header>
	<?php } ?>

	<?php goodapps_page_content( is_front_page() ? 'homepage' : '' ); ?>
</main>
<?php
get_footer();
