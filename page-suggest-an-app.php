<?php
$result = goodapps_suggestion_result();
$values = $result['values'];
$errors = $result['errors'];
$about  = absint( $_GET['about'] ?? 0 );
$about  = $about && 'app' === get_post_type( $about ) && 'publish' === get_post_status( $about ) ? $about : 0;

// Describe a problem to screen readers and mark the field
$check = fn( $name ) => isset( $errors[ $name ] ) ? sprintf( ' aria-invalid="true" aria-describedby="%s-error"', $name ) : '';
$error = fn( $name ) => isset( $errors[ $name ] ) ? sprintf( '<small id="%s-error">%s</small>', $name, esc_html( $errors[ $name ] ) ) : '';

get_header();
the_post();
?>
<main id="content" class="container">
	<header>
		<div>
			<?php echo goodapps_icon( 'suggest', 56 ); ?>
			<h1><?php echo $about ? goodapps_text( 'suggest_edit_title' ) : esc_html( get_the_title() ); ?></h1>
			<p><?php echo goodapps_text( $about ? 'suggest_edit_intro' : 'suggest_intro' ); ?></p>
		</div>
		<?php echo goodapps_illustration( 'bird', 270 ); ?>
	</header>

	<div class="with-aside">
		<?php if ( isset( $_GET['sent'] ) ) { ?>
			<div>
				<p role="status"><?php echo goodapps_text( 'suggest_thanks' ); ?></p>
				<p>
					<a href="<?php the_permalink(); ?>" role="button"><?php echo goodapps_text( 'panel_button' ); ?></a>
					<a class="brushed" href="<?php echo esc_url( get_post_type_archive_link( 'app' ) ); ?>">Back to the guide</a>
				</p>
			</div>
		<?php } else { ?>
			<form method="post">
				<?php if ( $errors ) { ?>
					<p role="alert"><?php echo esc_html( $errors['form'] ?? 'Please check the fields marked below.' ); ?></p>
				<?php } ?>

				<label>
					App name
					<input name="app_name" required maxlength="100" placeholder="For example, Organic Maps" value="<?php echo esc_attr( $values['app_name'] ?? ( $about ? wp_specialchars_decode( get_the_title( $about ), ENT_QUOTES ) : '' ) ); ?>"<?php echo $check( 'app_name' ); ?>>
					<?php echo $error( 'app_name' ); ?>
				</label>

				<label>
					Link to the app
					<input type="url" name="app_link" required maxlength="500" placeholder="https://" value="<?php echo esc_attr( $values['app_link'] ?? ( $about ? get_permalink( $about ) : '' ) ); ?>"<?php echo $check( 'app_link' ); ?>>
					<?php echo $error( 'app_link' ); ?>
				</label>

				<?php if ( ! $about ) { ?>
					<fieldset>
						<legend>Where does it run?</legend>
						<?php foreach ( goodapps_platforms() as $slug => $name ) { ?>
							<label><input type="checkbox" name="platforms[]" value="<?php echo $slug; ?>"<?php checked( in_array( $slug, $values['platforms'] ?? array(), true ) ); ?>> <?php echo $name; ?></label>
						<?php } ?>
					</fieldset>
				<?php } ?>

				<label>
					<?php echo $about ? 'What’s changed?' : 'Why do you like it?'; ?>
					<textarea name="reason" rows="4" maxlength="2000" placeholder="A sentence or two is plenty."><?php echo esc_textarea( $values['reason'] ?? '' ); ?></textarea>
				</label>

				<label>
					Your name (optional)
					<input name="credit" maxlength="100" autocomplete="name" placeholder="So we can credit you on the app’s page" value="<?php echo esc_attr( $values['credit'] ?? '' ); ?>">
				</label>

				<label hidden>
					Leave this empty
					<input name="website" tabindex="-1" autocomplete="off">
				</label>
				<input type="hidden" name="started" value="<?php echo esc_attr( goodapps_form_stamp() ); ?>">
				<button name="goodapps_suggest" value="1">Send suggestion</button>
			</form>
		<?php } ?>

		<aside>
			<h2><?php echo goodapps_text( 'suggest_next' ); ?></h2>
			<ol>
				<li><?php echo goodapps_icon( 'search', 44 ); ?><div><h3><?php echo goodapps_text( 'suggest_step1_title' ); ?></h3><p><?php echo goodapps_text( 'suggest_step1_text' ); ?></p></div></li>
				<li><?php echo goodapps_icon( 'review', 44 ); ?><div><h3><?php echo goodapps_text( 'suggest_step2_title' ); ?></h3><p><?php echo goodapps_text( 'suggest_step2_text' ); ?></p></div></li>
				<li><?php echo goodapps_icon( 'heart', 44 ); ?><div><h3><?php echo goodapps_text( 'suggest_step3_title' ); ?></h3><p><?php echo goodapps_text( 'suggest_step3_text' ); ?></p></div></li>
			</ol>
		</aside>
	</div>
</main>
<?php
get_footer();
