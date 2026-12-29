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
	<header>
		<div>
			<h1><?php echo preg_replace( '/\*(.+?)\*/', '<em>$1</em>', goodapps_text( 'home_title' ) ); ?></h1>
			<p><?php bloginfo( 'description' ); ?></p>
			<a href="<?php echo esc_url( get_post_type_archive_link( 'app' ) ); ?>" role="button"><?php echo goodapps_text( 'home_button' ); ?></a>
		</div>
		<?php echo goodapps_illustration( 'songbird', 450 ), goodapps_illustration( 'sun', 120 ); ?>
	</header>

	<?php if ( $apps ) { ?>
		<section>
			<header>
				<h2><?php echo goodapps_text( 'home_recent' ); ?></h2>
				<a class="brushed" href="<?php echo esc_url( get_post_type_archive_link( 'app' ) ); ?>"><?php echo goodapps_text( 'home_guide' ); ?></a>
			</header>
			<?php goodapps_cards( $apps, 'app-card' ); ?>
		</section>
	<?php } ?>

	<section>
		<h2><?php echo goodapps_text( 'home_labels' ); ?></h2>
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
				<h2><?php echo goodapps_text( 'home_reviews' ); ?></h2>
				<a class="brushed" href="<?php echo esc_url( get_post_type_archive_link( 'post' ) ); ?>"><?php echo goodapps_text( 'home_all' ); ?></a>
			</header>
			<?php goodapps_cards( $reviews, 'review-card' ); ?>
		</section>
	<?php } ?>

	<?php get_template_part( 'parts/suggest' ); ?>
</main>
<?php
get_footer();
