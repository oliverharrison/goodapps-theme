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
			<button id="motion-toggle">
				<?php echo goodapps_icon( 'keyframe', 28 ), goodapps_icon( 'keyframes', 28 ); ?>
				<span><?php esc_html_e( 'Turn animations off', 'goodapps-guide' ); ?></span>
				<span><?php esc_html_e( 'Turn animations on', 'goodapps-guide' ); ?></span>
			</button>
			<button id="theme-toggle">
				<?php echo goodapps_icon( 'sun', 28 ), goodapps_icon( 'moon', 28 ); ?>
				<span><?php esc_html_e( 'Switch to dark mode', 'goodapps-guide' ); ?></span>
				<span><?php esc_html_e( 'Switch to light mode', 'goodapps-guide' ); ?></span>
			</button>
		</nav>
	</header>
