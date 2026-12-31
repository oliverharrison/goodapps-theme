<?php
/**
 * A review or a blog post.
 */
get_header();
the_post();

$is_review = 'review' === get_post_type();
$list      = get_post_type_archive_link( get_post_type() ); // The blog has none until it has a page
$list_name = $is_review ? goodapps_list_page( 'reviews' )[0] : get_the_title( get_option( 'page_for_posts' ) );

// The app this review is chosen on
$apps = ! $is_review ? array() : get_posts(
	array(
		'post_type'   => 'app',
		'numberposts' => 1,
		'meta_key'    => 'review',
		'meta_value'  => get_the_ID(),
	)
);
$others = get_posts(
	array(
		'post_type'    => get_post_type(),
		'numberposts'  => 3,
		'post__not_in' => array( get_the_ID() ),
	)
);
?>
<main id="content" class="container">
	<?php if ( $list ) { ?>
		<nav aria-label="<?php esc_attr_e( 'Breadcrumb', 'goodapps-guide' ); ?>">
			<ul>
				<li><a href="<?php echo esc_url( $list ); ?>"><?php echo esc_html( $list_name ); ?></a></li>
				<li aria-current="page"><?php the_title(); ?></li>
			</ul>
		</nav>
	<?php } ?>

	<header>
		<div>
			<h1><?php the_title(); ?></h1>
			<?php if ( has_excerpt() ) { ?>
				<p><?php echo esc_html( get_the_excerpt() ); ?></p>
			<?php } ?>
			<small><?php echo goodapps_icon( 'review', 24 ); ?> <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></small>
		</div>
		<?php echo goodapps_illustration( 'sprig', 250 ); ?>
	</header>

	<div class="with-aside">
		<div class="prose"><?php the_content(); ?></div>
		<?php if ( $apps ) { ?>
			<aside>
				<h2><?php esc_html_e( 'The app', 'goodapps-guide' ); ?></h2>
				<?php goodapps_cards( $apps, 'app-card' ); ?>
			</aside>
		<?php } ?>
	</div>

	<?php if ( $others ) { ?>
		<section>
			<h2><?php $is_review ? esc_html_e( 'More reviews', 'goodapps-guide' ) : esc_html_e( 'More from the blog', 'goodapps-guide' ); ?></h2>
			<?php goodapps_cards( $others, 'review-card' ); ?>
		</section>
	<?php } ?>
</main>
<?php
get_footer();
