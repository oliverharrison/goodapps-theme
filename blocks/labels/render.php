<?php
/* What the privacy labels mean. */
$labels = goodapps_privacy_labels();

if ( 'grid' === get_field( 'layout' ) ) {
	unset( $labels['varies'] );
	?>
	<div class="grid" data-nudge>
		<?php foreach ( $labels as $slug => list( $name, $meaning ) ) { ?>
			<div>
				<?php echo goodapps_icon( $slug, 56 ); ?>
				<h3><?php echo esc_html( $name ); ?></h3>
				<p><?php echo esc_html( $meaning ); ?></p>
			</div>
		<?php } ?>
	</div>
<?php } else { ?>
	<ul class="with-icons" data-nudge>
		<?php foreach ( $labels as $slug => list( $name, $meaning ) ) { ?>
			<li><?php echo goodapps_icon( $slug, 44 ); ?><div><h3><?php echo esc_html( $name ); ?></h3><p><?php echo esc_html( $meaning ); ?></p></div></li>
		<?php } ?>
	</ul>
	<?php
}
