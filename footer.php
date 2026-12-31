	<footer>
		<div class="container">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php echo goodapps_logo( 'stacked' ); ?></a>
			<nav aria-label="<?php esc_attr_e( 'Footer', 'goodapps-guide' ); ?>">
				<p><?php bloginfo( 'description' ); ?></p>
				<?php goodapps_menu( 'footer' ); ?>
			</nav>
			<?php echo goodapps_illustration( 'bird', 220 ); ?>
		</div>
	</footer>
	<?php wp_footer(); ?>
</body>
</html>
