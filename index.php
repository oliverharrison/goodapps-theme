<?php
/**
 * The reviews page and the blog, plus any other list of posts, such as search results.
 */
get_header();
?>
<main id="content" class="container">
	<header>
		<div>
			<?php if ( is_post_type_archive( 'review' ) ) { ?>
				<?php echo goodapps_icon( 'review', 56 ); ?>
				<h1><?php echo esc_html( goodapps_list_page( 'reviews' )[0] ); ?></h1>
				<p><?php echo esc_html( goodapps_list_page( 'reviews' )[1] ); ?></p>
			<?php } elseif ( is_home() ) { ?>
				<h1><?php echo esc_html( single_post_title( '', false ) ?: __( 'Blog', 'goodapps-guide' ) ); ?></h1>
			<?php } elseif ( is_search() ) { ?>
				<h1><?php esc_html_e( 'Search results', 'goodapps-guide' ); ?></h1>
				<p><?php /* translators: %s: the words searched for */ printf( esc_html__( 'For “%s”', 'goodapps-guide' ), get_search_query() ); ?></p>
			<?php } else { ?>
				<h1><?php echo wp_kses_post( preg_replace( '/^[^:]+: /', '', get_the_archive_title() ) ); ?></h1>
			<?php } ?>
		</div>
		<?php echo is_post_type_archive( 'review' ) ? goodapps_illustration( 'feather', 180 ) : goodapps_illustration( 'sun', 180 ); ?>
	</header>

	<section aria-label="<?php esc_attr_e( 'Results', 'goodapps-guide' ); ?>">
		<?php if ( have_posts() ) { ?>
			<h2>
				<?php
				$count = $wp_query->found_posts;
				/* translators: %d: how many there are */
				echo esc_html( sprintf( is_post_type_archive( 'review' ) ? _n( '%d review', '%d reviews', $count, 'goodapps-guide' ) : _n( '%d result', '%d results', $count, 'goodapps-guide' ), $count ) );
				?>
			</h2>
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
					'prev_text'          => __( 'Previous', 'goodapps-guide' ),
					'next_text'          => __( 'Next', 'goodapps-guide' ),
					'screen_reader_text' => __( 'Pages', 'goodapps-guide' ),
				)
			);
		} else {
			?>
			<p><?php esc_html_e( 'Nothing here yet.', 'goodapps-guide' ); ?> <a href="<?php echo esc_url( get_post_type_archive_link( 'app' ) ); ?>"><?php esc_html_e( 'Have a look at the guide', 'goodapps-guide' ); ?></a>.</p>
		<?php } ?>
	</section>
</main>
<?php
get_footer();
