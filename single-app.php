<?php
get_header();
the_post();

$category    = ( get_the_terms( get_the_ID(), 'app_category' ) ?: array( null ) )[0];
$platforms   = wp_list_pluck( get_the_terms( get_the_ID(), 'app_platform' ) ?: array(), 'slug' );
$versions    = array_filter( (array) get_field( 'versions' ) );
$models      = goodapps_purchase_models();
$screenshots = get_field( 'screenshots' );
$notes       = array_unique( array_filter( array_column( $versions, 'notes' ) ) );
$prices      = array_intersect_key( $models, array_flip( array_filter( array_column( $versions, 'purchase_model' ) ) ) );
$links       = goodapps_app_links();
$review      = get_field( 'review' );
$rating      = get_field( 'rating' );
$credit      = get_field( 'submission_credit' );
$similar     = goodapps_similar_apps();
$suggest     = add_query_arg( 'about', get_the_ID(), home_url( '/suggest-an-app/' ) );

// Policies: always link to the originals. Only show the summaries once they have a date.
$checked  = get_field( 'policies_checked', false, false );
$checked  = $checked ? DateTime::createFromFormat( 'Ymd', $checked ) : false;
$policies = array();
foreach (
	array(
		'privacy_policy' => array( 'Privacy policy', 'Read the privacy policy' ),
		'terms'          => array( 'Terms of service', 'Read the terms' ),
	) as $name => list( $title, $link_text )
) {
	$url = get_field( "{$name}_url" );
	if ( $url ) {
		$policies[] = array( $title, $link_text, $url, $checked ? goodapps_points( get_field( "{$name}_points" ) ) : '' );
	}
}
$summarised = array_filter( array_column( $policies, 3 ) );
?>
<main id="content" class="container">
	<nav aria-label="Breadcrumb">
		<ul>
			<li><a href="<?php echo esc_url( get_post_type_archive_link( 'app' ) ); ?>"><?php echo goodapps_text( 'guide_title' ); ?></a></li>
			<?php if ( $category ) { ?>
				<li><a href="<?php echo esc_url( get_term_link( $category ) ); ?>"><?php echo $category->name; ?></a></li>
			<?php } ?>
		</ul>
	</nav>

	<header>
		<?php echo goodapps_app_icon( 'medium' ); ?>
		<div>
			<h1><?php the_title(); ?></h1>
			<p><?php echo esc_html( get_field( 'tagline' ) ); ?></p>
			<?php echo goodapps_privacy_badge( goodapps_app_privacy() ); ?>
			<?php if ( $links ) { ?>
				<p><a href="#get" role="button"><?php echo goodapps_text( 'app_get' ); ?></a></p>
			<?php } ?>
		</div>
		<?php echo goodapps_illustration( 'sprig', 250 ); ?>
	</header>

	<div class="with-aside">
		<div>
			<?php if ( $screenshots ) { ?>
				<section>
					<h2><?php echo goodapps_text( 'app_screenshots' ); ?></h2>
					<ul class="screenshots" tabindex="0" aria-label="Screenshots">
						<?php foreach ( $screenshots as $image ) { ?>
							<li><a href="<?php echo esc_url( $image['url'] ); ?>"><?php echo wp_get_attachment_image( $image['ID'], 'medium_large' ); ?></a></li>
						<?php } ?>
					</ul>
				</section>
			<?php } ?>

			<?php if ( $versions ) { ?>
				<section>
					<h2><?php echo goodapps_text( 'app_privacy' ); ?></h2>
					<div class="grid">
						<?php foreach ( $versions as $version ) { ?>
							<article>
								<?php
								echo goodapps_platform_tags( (array) $version['platforms'] ), goodapps_privacy_badge( $version['privacy'] );

								$source   = $version['privacy'] ? ( 'app-store' === $version['privacy_source'] ? 'From the App Store label.' : 'Our own check.' ) : 'We haven’t checked this one yet.';
								$verified = $version['verified'] ? ' Last verified ' . $version['verified'] : '';
								?>
								<p><?php echo esc_html( $source . $verified ); ?></p>
								<?php if ( isset( $models[ $version['purchase_model'] ] ) ) { ?>
									<p>
										<strong><?php echo esc_html( $models[ $version['purchase_model'] ][0] ); ?></strong><br>
										<?php echo esc_html( implode( ', ', array_filter( array_column( (array) $version['tiers'], 'name' ) ) ) ); ?>
									</p>
								<?php } ?>
							</article>
						<?php } ?>
					</div>
				</section>
			<?php } ?>

			<?php if ( $policies ) { ?>
				<section>
					<h2><?php echo goodapps_text( $summarised ? 'app_summaries' : 'app_policies' ); ?></h2>
					<article>
						<div class="grid">
							<?php foreach ( $policies as list( $title, $link_text, $url, $points ) ) { ?>
								<div>
									<h3><?php echo $title; ?></h3>
									<?php echo $points; ?>
									<a class="brushed" href="<?php echo esc_url( $url ); ?>"><?php echo $link_text; ?></a>
								</div>
							<?php } ?>
						</div>
						<?php if ( $summarised ) { ?>
							<footer>
								<p>
									<strong>Summarised with AI and checked by a person on <?php echo esc_html( $checked->format( 'j F Y' ) ); ?></strong><br>
									<?php echo goodapps_text( 'app_disclaimer' ); ?>
								</p>
							</footer>
						<?php } ?>
					</article>
				</section>
			<?php } ?>

			<?php if ( $review && 'publish' === get_post_status( $review ) ) { ?>
				<section>
					<h2><?php echo goodapps_text( 'app_review' ); ?></h2>
					<?php goodapps_cards( array( get_post( $review ) ), 'review-card' ); ?>
				</section>
			<?php } ?>

			<section>
				<?php
				if ( $notes || $credit ) {
					echo '<h2>', goodapps_text( 'app_notes' ), '</h2>';
				}
				foreach ( $notes as $note ) {
					echo wpautop( esc_html( $note ) );
				}
				if ( $credit ) {
					echo '<p>', goodapps_icon( 'heart', 24 ), ' Suggested by ', esc_html( $credit ), '</p>';
				}
				?>
				<a class="brushed" href="<?php echo esc_url( $suggest ); ?>"><?php echo goodapps_text( 'app_outdated' ); ?></a>
			</section>
		</div>

		<aside>
			<article>
				<h2><?php echo goodapps_text( 'app_glance' ); ?></h2>
				<dl>
					<dt>Platforms</dt>
					<dd><?php echo goodapps_platform_tags( $platforms ); ?></dd>
					<?php if ( $category ) { ?>
						<dt>Category</dt>
						<dd><?php echo get_the_term_list( get_the_ID(), 'app_category', '', ', ' ); ?></dd>
					<?php } ?>
					<?php if ( $prices ) { ?>
						<dt>Price</dt>
						<?php foreach ( $prices as list( $price, $meaning ) ) { ?>
							<dd><strong><?php echo esc_html( $price ); ?></strong><?php echo $meaning ? '<br>' . esc_html( $meaning ) : ''; ?></dd>
						<?php } ?>
					<?php } ?>
					<?php if ( $rating ) { ?>
						<dt>Our rating</dt>
						<dd><?php echo goodapps_hearts( $rating ); ?></dd>
					<?php } ?>
					<?php if ( get_field( 'developer' ) ) { ?>
						<dt>Made by</dt>
						<dd><?php echo esc_html( get_field( 'developer' ) ); ?></dd>
					<?php } ?>
					<?php if ( get_field( 'open_source' ) ) { ?>
						<dt>Source code</dt>
						<dd><span><?php echo goodapps_icon( 'open-source', 24 ); ?> <strong>Open source</strong></span></dd>
					<?php } ?>
				</dl>
			</article>

			<?php if ( $links ) { ?>
				<article id="get">
					<h2><?php echo goodapps_text( 'app_get' ); ?></h2>
					<ul>
						<?php foreach ( $links as $link ) { ?>
							<li>
								<a href="<?php echo esc_url( $link['url'] ); ?>">
									<?php echo goodapps_icon( $link['icon'], 28 ); ?>
									<span><strong><?php echo esc_html( $link['label'] ); ?></strong><?php echo esc_html( $link['note'] ); ?></span>
								</a>
							</li>
						<?php } ?>
					</ul>
				</article>
			<?php } ?>
		</aside>
	</div>

	<?php if ( $similar ) { ?>
		<section>
			<h2><?php echo goodapps_text( 'app_similar' ); ?></h2>
			<?php goodapps_cards( $similar, 'app-card' ); ?>
		</section>
	<?php } ?>
</main>
<?php
get_footer();
