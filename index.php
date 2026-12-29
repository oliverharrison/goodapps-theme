<?php
/**
 * The reviews page, plus any other list of posts, such as search results.
 */
get_header();
?>
<main id="content" class="container">
	<header>
		<div>
			<?php if ( is_home() ) { ?>
				<?php echo goodapps_icon( 'review', 56 ); ?>
				<h1><?php echo goodapps_text( 'reviews_title' ); ?></h1>
				<p><?php echo goodapps_text( 'reviews_intro' ); ?></p>
			<?php } elseif ( is_search() ) { ?>
				<h1>Search results</h1>
				<p>For “<?php echo get_search_query(); ?>”</p>
			<?php } else { ?>
				<h1><?php echo wp_kses_post( preg_replace( '/^[^:]+: /', '', get_the_archive_title() ) ); ?></h1>
			<?php } ?>
		</div>
		<?php echo goodapps_illustration( 'sun', 180 ); ?>
	</header>

	<section aria-label="Results">
		<?php if ( have_posts() ) { ?>
			<ul class="cards">
				<?php
				while ( have_posts() ) {
					the_post();
					get_template_part( 'app' === get_post_type() ? 'parts/app-card' : 'parts/review-card' );
				}
				?>
			</ul>
			<?php
			the_posts_pagination(
				array(
					'type'               => 'list',
					'prev_text'          => 'Previous',
					'next_text'          => 'Next',
					'screen_reader_text' => 'Pages',
				)
			);
		} else {
			?>
			<p>Nothing here yet. <a href="<?php echo esc_url( get_post_type_archive_link( 'app' ) ); ?>">Have a look at the guide</a>.</p>
		<?php } ?>
	</section>
</main>
<?php
get_footer();
