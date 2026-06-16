<!doctype html>
<html <?php language_attributes(); ?>  data-theme="light">
<head>
	<title>
		<?php
		if ( is_front_page() ) {
			bloginfo( 'name' );
		} else {
			wp_title( '' );
		}
		?>
	</title>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>
<body>
	<header class="container">
		<nav>
			<ul>
				<li>
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
						<?php bloginfo( 'name' ); ?>
					</a><br/>
					<small><?php bloginfo( 'description' ); ?></small>
				</li>
			</ul>
			<?php wp_nav_menu( array( 'menu' => 'Header' ) ); ?>
			<ul>
				<li>
					<form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
						<input name="s" type="search" placeholder="Search" />
						<input type="submit" value="Search" />
					</form>
				</li>
			</ul>
			<button id="theme-toggle" class="ghost" aria-label="Toggle dark/light mode">
				<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" 
					fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" 
					stroke-linejoin="round" class="icon-sun">
					<path stroke="none" d="M0 0h24v24H0z" fill="none" />
					<path d="M8 12a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" />
					<path d="M3 12h1m8 -9v1m8 8h1m-9 8v1m-6.4 -15.4l.7 .7m12.1 -.7l-.7 .7m0 11.4l.7 .7m-12.1 -.7l-.7 .7" />
				</svg>
				<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" 
					fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" 
					stroke-linejoin="round" class="icon-moon">
					<path stroke="none" d="M0 0h24v24H0z" fill="none" />
					<path d="M12 3c.132 0 .263 0 .393 0a7.5 7.5 0 0 0 7.92 12.446a9 9 0 1 1 -8.313 -12.454l0 .008" />
					<path d="M17 4a2 2 0 0 0 2 2a2 2 0 0 0 -2 2a2 2 0 0 0 -2 -2a2 2 0 0 0 2 -2" />
					<path d="M19 11h2m-1 -1v2" />
				</svg>
			</button>
		</nav>
	</header>
