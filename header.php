<!doctype html>
<html <?php language_attributes(); ?> data-theme="light">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body>
	<?php wp_body_open(); ?>
	<a href="#content"><?php esc_html_e( 'Skip to the content', 'goodapps-guide' ); ?></a>
	<header class="container">
		<nav aria-label="<?php esc_attr_e( 'Main', 'goodapps-guide' ); ?>">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
				<?php echo goodapps_logo( 'wide' ), goodapps_logo( 'small' ); ?>
			</a>
			<button id="menu-toggle" aria-expanded="false" aria-controls="menu" aria-label="<?php esc_attr_e( 'Menu', 'goodapps-guide' ); ?>">
				<?php echo goodapps_icon( 'menu', 28 ), goodapps_icon( 'close', 28 ); ?>
			</button>
			<?php goodapps_menu( 'header', 'menu' ); ?>
			<button id="theme-toggle" aria-label="<?php esc_attr_e( 'Dark theme', 'goodapps-guide' ); ?>" aria-pressed="false">
				<?php echo goodapps_icon( 'sun', 28 ), goodapps_icon( 'moon', 28 ); ?>
			</button>
		</nav>
	</header>
