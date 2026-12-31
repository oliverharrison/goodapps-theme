<?php
/**
 * The guide. Also used for category, platform and privacy pages (see taxonomy.php).
 */

$filters    = goodapps_filters();
$groups     = goodapps_category_groups();
$categories = array_merge( array_column( $groups, 'name', 'slug' ), ...array_column( $groups, 'categories' ) );
$privacy    = array_diff_key( array_map( fn( $label ) => $label[0], goodapps_privacy_labels() ), array( 'varies' => '' ) );
$platforms  = get_terms( array( 'taxonomy' => 'app_platform', 'fields' => 'slugs' ) ); // Only the ones with apps
$options    = array(
	'platform' => array_intersect_key( goodapps_platforms(), array_flip( $platforms ) ),
	'privacy'  => $privacy,
	'source'   => array( 'open' => __( 'Open source', 'goodapps-guide' ) ),
	'category' => $categories,
);
$count      = $wp_query->found_posts;

get_header();
?>
<main id="content" class="container">
	<header>
		<div>
			<h1><?php echo is_tax() ? esc_html( wp_specialchars_decode( single_term_title( '', false ) ) ) : esc_html( goodapps_list_page( 'apps' )[0] ); ?></h1>
			<p><?php echo esc_html( goodapps_list_page( 'apps' )[1] ); ?></p>
			<label>
				<?php esc_html_e( 'Search apps', 'goodapps-guide' ); ?>

				<input type="search" name="q" form="filters" value="<?php echo esc_attr( $filters['q'] ); ?>" placeholder="<?php esc_attr_e( 'Name, category or platform', 'goodapps-guide' ); ?>">
			</label>
		</div>
		<?php echo goodapps_illustration( 'magnifier', 230 ); ?>
	</header>

	<?php goodapps_guide_strip(); ?>

	<div class="with-sidebar">
		<form id="filters" action="<?php echo esc_url( get_post_type_archive_link( 'app' ) ); ?>">
			<details>
				<summary><?php echo goodapps_icon( 'filter', 28 ); ?> <?php esc_html_e( 'Filters', 'goodapps-guide' ); ?></summary>
				<?php
				goodapps_filter_group( 'platform', __( 'Platform', 'goodapps-guide' ), $options['platform'] );
				goodapps_filter_group( 'privacy', __( 'Data collection', 'goodapps-guide' ), $options['privacy'] );
				goodapps_filter_group( 'source', __( 'Source code', 'goodapps-guide' ), $options['source'] );
				goodapps_category_filter( $groups );
				?>
				<button><?php esc_html_e( 'Show apps', 'goodapps-guide' ); ?></button>
			</details>
		</form>

		<section aria-label="<?php esc_attr_e( 'Apps', 'goodapps-guide' ); ?>">
			<header>
				<h2><?php /* translators: %d: number of apps */ echo esc_html( sprintf( _n( '%d app', '%d apps', $count, 'goodapps-guide' ), $count ) ); ?></h2>
				<label>
					<?php esc_html_e( 'Sort by', 'goodapps-guide' ); ?>

					<select name="sort" form="filters">
						<option value="new"><?php esc_html_e( 'Recently added', 'goodapps-guide' ); ?></option>
						<option value="name"<?php selected( $filters['sort'], 'name' ); ?>><?php esc_html_e( 'Name, A to Z', 'goodapps-guide' ); ?></option>
					</select>
				</label>
				<?php if ( $filters['q'] || $filters['platform'] || $filters['privacy'] || $filters['source'] || $filters['category'] ) { ?>
					<ul class="tags">
						<?php
						/* translators: %s: a chosen filter */
						$remove = '<li><a href="%s" aria-label="' . esc_attr__( 'Remove %s', 'goodapps-guide' ) . '">%s %s</a></li>';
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
						<li><a href="<?php echo esc_url( get_post_type_archive_link( 'app' ) ); ?>"><?php esc_html_e( 'Clear all', 'goodapps-guide' ); ?></a></li>
					</ul>
				<?php } ?>
			</header>

			<?php if ( have_posts() ) { ?>
				<ul class="cards">
					<?php
					$feature = goodapps_guide_feature();
					while ( have_posts() ) {
						if ( $feature && $feature[2] === $wp_query->current_post + 1 ) {
							goodapps_feature_card( $feature[0], $feature[1] );
						}
						the_post();
						get_template_part( 'parts/app-card' );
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
				<div class="empty">
					<?php echo goodapps_illustration( 'nest', 270 ); ?>
					<h3><?php esc_html_e( 'Nothing on this branch', 'goodapps-guide' ); ?></h3>
					<p><?php esc_html_e( 'No apps match those choices. Try removing one.', 'goodapps-guide' ); ?></p>
					<a href="<?php echo esc_url( get_post_type_archive_link( 'app' ) ); ?>" role="button"><?php esc_html_e( 'See every app', 'goodapps-guide' ); ?></a>
				</div>
			<?php } ?>
		</section>
	</div>
</main>
<?php
get_footer();
