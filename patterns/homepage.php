<?php
/**
 * Title: Homepage
 * Slug: goodapps/homepage
 * Description: The whole homepage. Shown on the site while the homepage is still empty.
 * Categories: goodapps
 */
?>
<!-- wp:goodapps/paper {"name": "goodapps/paper", "data": {"icon": "", "_icon": "field_block_paper_icon", "illustration": "songbird", "_illustration": "field_block_paper_illustration"}, "mode": "preview"} -->
<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php echo wp_kses_post( __( 'Find apps that <em>respect</em> your privacy.', 'goodapps-guide' ) ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Human-reviewed software that puts you in control of your data.', 'goodapps-guide' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/apps/"><?php esc_html_e( 'Browse all apps', 'goodapps-guide' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<!-- /wp:goodapps/paper -->

<!-- wp:goodapps/cards {"name": "goodapps/cards", "data": {"show": "app", "_show": "field_block_cards_show", "heading": <?php echo goodapps_block_text( __( 'Recently added', 'goodapps-guide' ) ); ?>, "_heading": "field_block_cards_heading", "link_text": <?php echo goodapps_block_text( __( 'See the whole guide', 'goodapps-guide' ) ); ?>, "_link_text": "field_block_cards_link", "count": "6", "_count": "field_block_cards_count"}, "mode": "preview"} /-->

<!-- wp:group {"tagName":"section"} -->
<section class="wp-block-group"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'What the labels mean', 'goodapps-guide' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:goodapps/labels {"name": "goodapps/labels", "data": {"layout": "grid", "_layout": "field_block_labels_layout"}, "mode": "preview"} /--></section>
<!-- /wp:group -->

<!-- wp:goodapps/cards {"name": "goodapps/cards", "data": {"show": "review", "_show": "field_block_cards_show", "heading": <?php echo goodapps_block_text( __( 'Latest reviews', 'goodapps-guide' ) ); ?>, "_heading": "field_block_cards_heading", "link_text": <?php echo goodapps_block_text( __( 'All reviews', 'goodapps-guide' ) ); ?>, "_link_text": "field_block_cards_link", "count": "3", "_count": "field_block_cards_count"}, "mode": "preview"} /-->

<!-- wp:goodapps/paper {"name": "goodapps/paper", "data": {"icon": "suggest", "_icon": "field_block_paper_icon", "illustration": "sprig", "_illustration": "field_block_paper_illustration"}, "mode": "preview"} -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Know a good one?', 'goodapps-guide' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Tell us about an app that treats people well. A person checks every suggestion.', 'goodapps-guide' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/suggest-an-app/"><?php esc_html_e( 'Suggest an app', 'goodapps-guide' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<!-- /wp:goodapps/paper -->
