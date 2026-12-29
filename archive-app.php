<?php
/**
 * The guide. Also used for category, platform and privacy pages (see taxonomy.php).
 */

$filters    = goodapps_filters();
$categories = get_terms(
	array(
		'taxonomy' => 'app_category',
		'orderby'  => 'count',
		'order'    => 'DESC',
	)
);
$categories = array_map( 'wp_specialchars_decode', array_column( $categories, 'name', 'slug' ) );
$privacy    = array_diff_key( array_map( fn( $label ) => $label[0], goodapps_privacy_labels() ), array( 'varies' => '' ) );
$options    = array(
	'platform' => goodapps_platforms(),
	'privacy'  => $privacy,
	'category' => $categories,
);
$count      = $wp_query->found_posts;

get_header();
?>
<main id="content" class="container">
	<header>
		<div>
			<h1><?php echo is_tax() ? esc_html( wp_specialchars_decode( single_term_title( '', false ) ) ) : goodapps_text( 'guide_title' ); ?></h1>
			<p><?php echo goodapps_text( 'guide_intro' ); ?></p>
			<label>
				Search apps
				<input type="search" name="q" form="filters" value="<?php echo esc_attr( $filters['q'] ); ?>" placeholder="Name, category or platform">
			</label>
		</div>
		<?php echo goodapps_illustration( 'bird', 270 ); ?>
	</header>

	<div class="with-sidebar">
		<form id="filters" action="<?php echo esc_url( get_post_type_archive_link( 'app' ) ); ?>">
			<details>
				<summary><?php echo goodapps_icon( 'filter', 28 ); ?> Filters</summary>
				<?php
				goodapps_filter_group( 'platform', 'Platform', $options['platform'] );
				goodapps_filter_group( 'privacy', 'Data collection', $options['privacy'] );
				goodapps_filter_group( 'category', 'Category', $options['category'] );
				?>
				<button>Show apps</button>
			</details>
		</form>

		<section aria-label="Apps">
			<header>
				<h2><?php printf( '%d %s', $count, 1 === $count ? 'app' : 'apps' ); ?></h2>
				<label>
					Sort by
					<select name="sort" form="filters">
						<option value="new">Recently added</option>
						<option value="name"<?php selected( $filters['sort'], 'name' ); ?>>Name, A to Z</option>
					</select>
				</label>
				<?php if ( $filters['q'] || $filters['platform'] || $filters['privacy'] || $filters['category'] ) { ?>
					<ul class="tags">
						<?php
						$remove = '<li><a href="%s" aria-label="Remove %s">%s %s</a></li>';
						if ( $filters['q'] ) {
							$words = '“' . $filters['q'] . '”';
							printf( $remove, esc_url( goodapps_url_without( 'q' ) ), esc_attr( $words ), esc_html( $words ), goodapps_icon( 'close', 14 ) );
						}
						foreach ( $options as $name => $labels ) {
							foreach ( $filters[ $name ] as $slug ) {
								printf( $remove, esc_url( goodapps_url_without( $name, $slug ) ), esc_attr( $labels[ $slug ] ), esc_html( $labels[ $slug ] ), goodapps_icon( 'close', 14 ) );
							}
						}
						?>
						<li><a href="<?php echo esc_url( get_post_type_archive_link( 'app' ) ); ?>">Clear all</a></li>
					</ul>
				<?php } ?>
			</header>

			<?php if ( have_posts() ) { ?>
				<ul class="cards">
					<?php
					while ( have_posts() ) {
						the_post();
						get_template_part( 'parts/app-card' );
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
				<div class="empty">
					<?php echo goodapps_illustration( 'bird', 270 ); ?>
					<h3><?php echo goodapps_text( 'guide_empty_title' ); ?></h3>
					<p><?php echo goodapps_text( 'guide_empty_text' ); ?></p>
					<a href="<?php echo esc_url( get_post_type_archive_link( 'app' ) ); ?>" role="button"><?php echo goodapps_text( 'guide_empty_button' ); ?></a>
				</div>
			<?php } ?>
		</section>
	</div>
</main>
<?php
get_footer();
