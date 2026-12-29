<?php
/**
 * Title: Suggest an app panel
 * Slug: goodapps/suggest-panel
 * Description: A paper panel that links to the suggestion form.
 * Categories: goodapps
 */
?>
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
