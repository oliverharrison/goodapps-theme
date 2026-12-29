<?php
/**
 * Site text: the headings, intros and buttons that can be edited in the admin.
 *
 * The wording below is what shows until someone changes it, and again if a box is
 * emptied. To add a line, add it here and print it with goodapps_text( 'its_name' ).
 */

/* Every editable line, grouped into the tabs shown in the admin: name => label, wording, hint. */
function goodapps_site_text() {
	static $tabs;
	return $tabs ??= array(
		__( 'Homepage', 'goodapps-guide' )       => array(
			'home_title'   => array( __( 'Title', 'goodapps-guide' ), __( 'Find apps that *respect* your privacy.', 'goodapps-guide' ), __( 'Put *stars* around a word to underline it. The line below the title is the tagline, under Settings > General.', 'goodapps-guide' ) ),
			'home_button'  => array( __( 'Button', 'goodapps-guide' ), __( 'Browse all apps', 'goodapps-guide' ) ),
			'home_recent'  => array( __( 'New apps: heading', 'goodapps-guide' ), __( 'Recently added', 'goodapps-guide' ) ),
			'home_guide'   => array( __( 'New apps: link', 'goodapps-guide' ), __( 'See the whole guide', 'goodapps-guide' ) ),
			'home_labels'  => array( __( 'Privacy labels: heading', 'goodapps-guide' ), __( 'What the labels mean', 'goodapps-guide' ) ),
			'home_reviews' => array( __( 'Reviews: heading', 'goodapps-guide' ), __( 'Latest reviews', 'goodapps-guide' ) ),
			'home_all'     => array( __( 'Reviews: link', 'goodapps-guide' ), __( 'All reviews', 'goodapps-guide' ) ),
		),
		__( 'The guide', 'goodapps-guide' )      => array(
			'guide_title'        => array( __( 'Title', 'goodapps-guide' ), __( 'The guide', 'goodapps-guide' ), __( 'Also used in the browser tab and at the top of app pages.', 'goodapps-guide' ) ),
			'guide_intro'        => array( __( 'Intro', 'goodapps-guide' ), __( 'Every app here has been reviewed by a person.', 'goodapps-guide' ) ),
			'guide_empty_title'  => array( __( 'No matches: heading', 'goodapps-guide' ), __( 'Nothing on this branch', 'goodapps-guide' ) ),
			'guide_empty_text'   => array( __( 'No matches: text', 'goodapps-guide' ), __( 'No apps match those choices. Try removing one.', 'goodapps-guide' ) ),
			'guide_empty_button' => array( __( 'No matches: button', 'goodapps-guide' ), __( 'See every app', 'goodapps-guide' ) ),
		),
		__( 'App pages', 'goodapps-guide' )      => array(
			'app_get'          => array( __( 'Get the app: heading and button', 'goodapps-guide' ), __( 'Get the app', 'goodapps-guide' ) ),
			'app_glance'       => array( __( 'Details: heading', 'goodapps-guide' ), __( 'At a glance', 'goodapps-guide' ) ),
			'app_screenshots'  => array( __( 'Screenshots: heading', 'goodapps-guide' ), __( 'A look inside', 'goodapps-guide' ) ),
			'app_privacy'      => array( __( 'Privacy: heading', 'goodapps-guide' ), __( 'Privacy by platform', 'goodapps-guide' ) ),
			'app_policies'     => array( __( 'Policies: heading', 'goodapps-guide' ), __( 'The small print', 'goodapps-guide' ), __( 'Shown when there are only links to the policies.', 'goodapps-guide' ) ),
			'app_summaries'    => array( __( 'Policy summaries: heading', 'goodapps-guide' ), __( 'The small print, in plain words', 'goodapps-guide' ) ),
			'app_disclaimer'   => array(
				__( 'Policy summaries: disclaimer', 'goodapps-guide' ),
				/* translators: %s: the site's name */
				sprintf( __( 'Policies can change after this date, and a summary can miss things. %s isn’t responsible for changes or mistakes, so read the original before you rely on it.', 'goodapps-guide' ), get_bloginfo( 'name' ) ),
				__( 'Follows the line that says when the summary was checked.', 'goodapps-guide' ),
			),
			'app_review'       => array( __( 'Review: heading', 'goodapps-guide' ), __( 'Our review', 'goodapps-guide' ) ),
			'app_notes'        => array( __( 'Notes: heading', 'goodapps-guide' ), __( 'Good to know', 'goodapps-guide' ) ),
			'app_outdated'     => array( __( 'Link to report a change', 'goodapps-guide' ), __( 'Something out of date? Tell us', 'goodapps-guide' ) ),
			'app_similar'      => array( __( 'Similar apps: heading', 'goodapps-guide' ), __( 'Similar apps', 'goodapps-guide' ) ),
		),
		__( 'Reviews', 'goodapps-guide' )        => array(
			'reviews_title' => array( __( 'Title', 'goodapps-guide' ), __( 'Reviews', 'goodapps-guide' ) ),
			'reviews_intro' => array( __( 'Intro', 'goodapps-guide' ), __( 'Longer looks at the apps in the guide.', 'goodapps-guide' ) ),
			'reviews_app'   => array( __( 'On a review: heading above the app', 'goodapps-guide' ), __( 'The app', 'goodapps-guide' ) ),
			'reviews_more'  => array( __( 'On a review: more reviews', 'goodapps-guide' ), __( 'More reviews', 'goodapps-guide' ) ),
		),
		__( 'Suggest an app', 'goodapps-guide' ) => array(
			'panel_title'         => array( __( 'Panel on other pages: heading', 'goodapps-guide' ), __( 'Know a good one?', 'goodapps-guide' ) ),
			'panel_text'          => array( __( 'Panel on other pages: text', 'goodapps-guide' ), __( 'Tell us about an app that treats people well. A person checks every suggestion.', 'goodapps-guide' ) ),
			'panel_button'        => array( __( 'Panel on other pages: button', 'goodapps-guide' ), __( 'Suggest an app', 'goodapps-guide' ) ),
			'suggest_intro'       => array( __( 'Intro', 'goodapps-guide' ), __( 'Tell us about an app that treats people well.', 'goodapps-guide' ), __( 'The title is the page’s own title, under Pages.', 'goodapps-guide' ) ),
			'suggest_edit_title'  => array( __( 'Reporting a change: title', 'goodapps-guide' ), __( 'Suggest a change', 'goodapps-guide' ) ),
			'suggest_edit_intro'  => array( __( 'Reporting a change: intro', 'goodapps-guide' ), __( 'Tell us what’s out of date, and a person will check it.', 'goodapps-guide' ) ),
			'suggest_thanks'      => array( __( 'Message after sending', 'goodapps-guide' ), __( 'Thanks! That’s in, and a person will check it before anything changes in the guide.', 'goodapps-guide' ) ),
			'suggest_next'        => array( __( 'What happens next: heading', 'goodapps-guide' ), __( 'What happens next', 'goodapps-guide' ) ),
			'suggest_step1_title' => array( __( 'Step 1: heading', 'goodapps-guide' ), __( 'We look it up', 'goodapps-guide' ) ),
			'suggest_step1_text'  => array( __( 'Step 1: text', 'goodapps-guide' ), __( 'A person finds the app and reads its privacy label.', 'goodapps-guide' ) ),
			'suggest_step2_title' => array( __( 'Step 2: heading', 'goodapps-guide' ), __( 'We try it', 'goodapps-guide' ) ),
			'suggest_step2_text'  => array( __( 'Step 2: text', 'goodapps-guide' ), __( 'If it looks like a good fit, it gets a proper review.', 'goodapps-guide' ) ),
			'suggest_step3_title' => array( __( 'Step 3: heading', 'goodapps-guide' ), __( 'It joins the guide', 'goodapps-guide' ) ),
			'suggest_step3_text'  => array( __( 'Step 3: text', 'goodapps-guide' ), __( 'Good apps are listed, with your name if you gave one.', 'goodapps-guide' ) ),
		),
		__( 'Privacy labels', 'goodapps-guide' ) => array(
			'label_not_collected' => array( __( 'Data not collected', 'goodapps-guide' ), __( 'The developer says the app collects no data.', 'goodapps-guide' ), __( 'What each label means, on the homepage and the Method page.', 'goodapps-guide' ) ),
			'label_minimal'       => array( __( 'Minimal collection', 'goodapps-guide' ), __( 'It collects a little, such as crash reports, and nothing tied to who you are.', 'goodapps-guide' ) ),
			'label_transparent'   => array( __( 'Transparent data use', 'goodapps-guide' ), __( 'It collects data tied to you, and is clear about what and why.', 'goodapps-guide' ) ),
			'label_varies'        => array( __( 'Varies by platform', 'goodapps-guide' ), __( 'The answer is different on some platforms. The app’s page shows each one.', 'goodapps-guide' ) ),
		),
		__( 'Page not found', 'goodapps-guide' ) => array(
			'missing_title'  => array( __( 'Title', 'goodapps-guide' ), __( 'Nothing on this branch', 'goodapps-guide' ) ),
			'missing_text'   => array( __( 'Text', 'goodapps-guide' ), __( 'This page has moved or never existed.', 'goodapps-guide' ) ),
			'missing_button' => array( __( 'Button', 'goodapps-guide' ), __( 'Browse the guide', 'goodapps-guide' ) ),
		),
	);
}

/* One line of site text, ready to print. */
function goodapps_text( $name ) {
	return esc_html( get_field( "field_text_$name", 'option' ) );
}

/* The "Site text" page in the admin. */
add_action( 'acf/init', 'goodapps_register_site_text' );
function goodapps_register_site_text() {
	acf_add_options_page(
		array(
			'page_title'      => __( 'Site text', 'goodapps-guide' ),
			'menu_slug'       => 'site-text',
			'capability'      => 'edit_theme_options',
			'icon_url'        => 'dashicons-edit-page',
			'position'        => 21, // Below Pages
			'autoload'        => true,
			'update_button'   => __( 'Save', 'goodapps-guide' ),
			'updated_message' => __( 'Site text saved.', 'goodapps-guide' ),
		)
	);

	$fields = array();
	foreach ( goodapps_site_text() as $tab => $lines ) {
		$fields[] = array(
			'key'   => 'field_text_tab_' . array_key_first( $lines ),
			'label' => $tab,
			'type'  => 'tab',
		);
		foreach ( $lines as $name => $line ) {
			$key      = "field_text_$name";
			$wording  = $line[1];
			$fields[] = array(
				'key'          => $key,
				'name'         => "text_$name",
				'label'        => $line[0],
				'instructions' => $line[2] ?? '',
				'type'         => mb_strlen( $wording ) > 60 ? 'textarea' : 'text',
				'rows'         => 3,
			);

			// Only store real changes, so anything untouched keeps following the wording above.
			add_filter( "acf/load_value/key=$key", fn( $value ) => '' === trim( (string) $value ) ? $wording : $value );
			add_filter( "acf/update_value/key=$key", fn( $value ) => trim( (string) $value ) === $wording ? '' : $value );
		}
	}

	acf_add_local_field_group(
		array(
			'key'      => 'group_site_text',
			'title'    => __( 'Site text', 'goodapps-guide' ),
			'fields'   => $fields,
			'location' => array( array( array( 'param' => 'options_page', 'operator' => '==', 'value' => 'site-text' ) ) ),
		)
	);
}
