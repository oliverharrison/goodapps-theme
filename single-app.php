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
$description = get_field( 'description' );
$similar     = goodapps_similar_apps();
$suggest     = add_query_arg( 'about', get_the_ID(), home_url( '/suggest-a-change/' ) );

// Policies: always link to the originals. Only show the summaries once they have a date.
$checked  = get_field( 'policies_checked', false, false );
$checked  = $checked ? DateTime::createFromFormat( 'Ymd', $checked ) : false;
$policies = array();
foreach (
	array(
		'privacy_policy' => array( esc_html__( 'Privacy policy', 'goodapps-guide' ), esc_html__( 'Read the privacy policy', 'goodapps-guide' ) ),
		'terms'          => array( esc_html__( 'Terms of service', 'goodapps-guide' ), esc_html__( 'Read the terms', 'goodapps-guide' ) ),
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
	<nav aria-label="<?php esc_attr_e( 'Breadcrumb', 'goodapps-guide' ); ?>">
		<ul>
			<li><a href="<?php echo esc_url( get_post_type_archive_link( 'app' ) ); ?>"><?php echo esc_html( goodapps_list_page( 'apps' )[0] ); ?></a></li>
			<?php if ( $category ) { ?>
				<li><a href="<?php echo esc_url( get_term_link( $category ) ); ?>"><?php echo $category->name; ?></a></li>
			<?php } ?>
			<li aria-current="page"><?php the_title(); ?></li>
		</ul>
	</nav>

	<header>
		<?php echo goodapps_app_icon( 'medium' ); ?>
		<div>
			<h1><?php the_title(); ?></h1>
			<p><?php echo esc_html( get_field( 'tagline' ) ); ?></p>
			<?php echo goodapps_privacy_badge( goodapps_app_privacy() ); ?>
			<p>
				<?php if ( $links ) { ?>
					<a href="#get" role="button"><?php esc_html_e( 'Get the app', 'goodapps-guide' ); ?></a>
				<?php } ?>
				<?php echo goodapps_love_button(), goodapps_open_source_mark(); ?>
			</p>
		</div>
		<?php echo goodapps_illustration( 'sprig', 250 ); ?>
	</header>

	<div class="with-aside">
		<div>
			<?php if ( $screenshots ) { ?>
				<section>
					<h2><?php esc_html_e( 'A look inside', 'goodapps-guide' ); ?></h2>
					<ul class="screenshots" tabindex="0" aria-label="<?php esc_attr_e( 'Screenshots', 'goodapps-guide' ); ?>">
						<?php foreach ( $screenshots as $image ) { ?>
							<li<?php echo $image['width'] > $image['height'] ? ' class="wide"' : ''; ?>><a href="<?php echo esc_url( $image['url'] ); ?>"><?php echo wp_get_attachment_image( $image['ID'], 'medium_large' ); ?></a></li>
						<?php } ?>
					</ul>
				</section>
			<?php } ?>

			<?php if ( $description ) { ?>
				<section>
					<h2><?php esc_html_e( 'About the app', 'goodapps-guide' ); ?></h2>
					<?php echo wpautop( esc_html( $description ) ); ?>
				</section>
			<?php } ?>

			<?php if ( $versions ) { ?>
				<section>
					<h2><?php esc_html_e( 'Privacy by platform', 'goodapps-guide' ); ?></h2>
					<div class="grid">
						<?php foreach ( $versions as $version ) { ?>
							<article>
								<?php
								echo goodapps_platform_tags( (array) $version['platforms'] ), goodapps_privacy_badge( $version['privacy'] );

								$sources  = array(
									'app-store'   => __( 'From the App Store label.', 'goodapps-guide' ),
									'google-play' => __( 'From the Data safety section on Google Play.', 'goodapps-guide' ),
								);
								$source   = $version['privacy'] ? $sources[ $version['privacy_source'] ] ?? __( 'Our own check.', 'goodapps-guide' ) : __( 'We haven’t checked this one yet.', 'goodapps-guide' );
								/* translators: %s: a date */
								$verified = $version['verified'] ? ' ' . sprintf( __( 'Last verified %s', 'goodapps-guide' ), $version['verified'] ) : '';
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
					<h2><?php echo $summarised ? esc_html__( 'The small print, in plain words', 'goodapps-guide' ) : esc_html__( 'The small print', 'goodapps-guide' ); ?></h2>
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
									<strong><?php /* translators: %s: a date */ echo esc_html( sprintf( __( 'Summarised with AI and checked by a person on %s', 'goodapps-guide' ), $checked->format( 'j F Y' ) ) ); ?></strong><br>
									<?php /* translators: %s: the site's name */ echo esc_html( sprintf( __( 'Policies can change after this date, and a summary can miss things. %s isn’t responsible for changes or mistakes, so read the original before you rely on it.', 'goodapps-guide' ), get_bloginfo( 'name' ) ) ); ?>
								</p>
							</footer>
						<?php } ?>
					</article>
				</section>
			<?php } ?>

			<?php if ( $review && 'publish' === get_post_status( $review ) ) { ?>
				<section>
					<h2><?php esc_html_e( 'Our review', 'goodapps-guide' ); ?></h2>
					<?php goodapps_cards( array( get_post( $review ) ), 'review-card' ); ?>
				</section>
			<?php } ?>

			<section>
				<?php
				if ( $notes || $credit ) {
					echo '<h2>', esc_html__( 'Good to know', 'goodapps-guide' ), '</h2>';
				}
				foreach ( $notes as $note ) {
					echo wpautop( esc_html( $note ) );
				}
				if ( $credit ) {
					/* translators: %s: a person's name */
					echo '<p>', goodapps_icon( 'heart', 24 ), ' ', esc_html( sprintf( __( 'Suggested by %s', 'goodapps-guide' ), $credit ) ), '</p>';
				}
				?>
				<a class="brushed" href="<?php echo esc_url( $suggest ); ?>"><?php esc_html_e( 'Something out of date? Tell us', 'goodapps-guide' ); ?></a>
			</section>
		</div>

		<aside>
			<article>
				<h2><?php esc_html_e( 'At a glance', 'goodapps-guide' ); ?></h2>
				<dl>
					<dt><?php esc_html_e( 'Platforms', 'goodapps-guide' ); ?></dt>
					<dd><?php echo goodapps_platform_tags( $platforms ); ?></dd>
					<?php if ( $category ) { ?>
						<dt><?php esc_html_e( 'Category', 'goodapps-guide' ); ?></dt>
						<dd><?php echo get_the_term_list( get_the_ID(), 'app_category', '', ', ' ); ?></dd>
					<?php } ?>
					<?php if ( $prices ) { ?>
						<dt><?php esc_html_e( 'Price', 'goodapps-guide' ); ?></dt>
						<?php foreach ( $prices as list( $price, $meaning ) ) { ?>
							<dd><strong><?php echo esc_html( $price ); ?></strong><?php echo $meaning ? '<br>' . esc_html( $meaning ) : ''; ?></dd>
						<?php } ?>
					<?php } ?>
					<?php if ( $rating ) { ?>
						<dt><?php esc_html_e( 'Our rating', 'goodapps-guide' ); ?></dt>
						<dd><?php echo goodapps_hearts( $rating ); ?></dd>
					<?php } ?>
					<?php if ( get_field( 'developer' ) ) { ?>
						<dt><?php esc_html_e( 'Made by', 'goodapps-guide' ); ?></dt>
						<dd><?php echo esc_html( get_field( 'developer' ) ); ?></dd>
					<?php } ?>
					<?php if ( get_field( 'open_source' ) ) { ?>
						<dt><?php esc_html_e( 'Source code', 'goodapps-guide' ); ?></dt>
						<dd><span><?php echo goodapps_icon( 'open-source', 24 ); ?> <strong><?php esc_html_e( 'Open source', 'goodapps-guide' ); ?></strong></span></dd>
					<?php } ?>
				</dl>
			</article>

			<?php if ( $links ) { ?>
				<article id="get">
					<h2><?php esc_html_e( 'Get the app', 'goodapps-guide' ); ?></h2>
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
			<h2><?php esc_html_e( 'Similar apps', 'goodapps-guide' ); ?></h2>
			<?php goodapps_cards( $similar, 'app-card' ); ?>
		</section>
	<?php } ?>
</main>
<?php
get_footer();
