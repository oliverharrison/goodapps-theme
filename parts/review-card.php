<li>
	<article>
		<small><?php echo goodapps_icon( 'review', 22 ); ?> <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></small>
		<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<?php if ( has_excerpt() ) { ?>
			<p><?php echo esc_html( get_the_excerpt() ); ?></p>
		<?php } ?>
	</article>
</li>
