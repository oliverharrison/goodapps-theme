<?php
$apps    = get_posts(
	array(
		'post_type'   => 'app',
		'numberposts' => 6,
	)
);
$reviews = get_posts( array( 'numberposts' => 3 ) );
$labels  = array_diff_key( goodapps_privacy_labels(), array( 'varies' => '' ) );

get_header();
?>
<main id="content" class="container">
	<header class="taped">
		<div>
			<h1>Find apps that <em>respect</em> your privacy.</h1>
			<p><?php bloginfo( 'description' ); ?></p>
			<a href="<?php echo esc_url( get_post_type_archive_link( 'app' ) ); ?>" role="button">Browse all apps</a>
		</div>
		<?php echo goodapps_illustration( 'songbird', 450 ), goodapps_illustration( 'sun', 120 ); ?>
	</header>

	<?php if ( $apps ) { ?>
		<section>
			<header>
				<h2>Recently added</h2>
				<a class="brushed" href="<?php echo esc_url( get_post_type_archive_link( 'app' ) ); ?>">See the whole guide</a>
			</header>
			<?php goodapps_cards( $apps, 'app-card' ); ?>
		</section>
	<?php } ?>

	<section>
		<h2>What the labels mean</h2>
		<div class="grid">
			<?php foreach ( $labels as $slug => list( $name, $meaning ) ) { ?>
				<div>
					<?php echo goodapps_icon( $slug, 56 ); ?>
					<h3><?php echo esc_html( $name ); ?></h3>
					<p><?php echo esc_html( $meaning ); ?></p>
				</div>
			<?php } ?>
		</div>
	</section>

	<?php if ( $reviews ) { ?>
		<section>
			<header>
				<h2>Latest reviews</h2>
				<a class="brushed" href="<?php echo esc_url( get_post_type_archive_link( 'post' ) ); ?>">All reviews</a>
			</header>
			<?php goodapps_cards( $reviews, 'review-card' ); ?>
		</section>
	<?php } ?>

	<?php get_template_part( 'parts/suggest' ); ?>
</main>
<?php
get_footer();
