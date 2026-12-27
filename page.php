<?php
get_header();
the_post();
$is_about = is_page( 'about' );
?>
<main id="content" class="container">
	<header>
		<div>
			<h1><?php the_title(); ?></h1>
			<?php if ( has_excerpt() ) { ?>
				<p><?php echo esc_html( get_the_excerpt() ); ?></p>
			<?php } ?>
		</div>
		<?php echo $is_about ? goodapps_illustration( 'bird', 250 ) : goodapps_illustration( 'sprig', 250 ); ?>
	</header>

	<div class="prose"><?php the_content(); ?></div>

	<?php
	if ( $is_about ) {
		get_template_part( 'parts/suggest' );
	}
	?>
</main>
<?php
get_footer();
