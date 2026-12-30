<?php
/**
 * Title: Call to action
 * Slug: lovecraft-blocks/widget-call-to-action
 * Description: A short invitation with an outlined button, for a newsletter, a contact page or a post to start with. Takes its colors from where it's placed.
 * Categories: lovecraft-blocks, lovecraft-blocks-widgets, call-to-action
 * Keywords: call to action, newsletter, subscribe, button, widget, sidebar
 *
 * @package Lovecraft_Blocks
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Call to Action', 'Block name in the editor', 'lovecraft-blocks' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
	<!-- wp:heading {"className":"is-style-lovecraft-blocks-heading-accent-line","fontSize":"heading-6","fontFamily":"accent"} -->
	<h2 class="wp-block-heading is-style-lovecraft-blocks-heading-accent-line has-accent-font-family has-heading-6-font-size"><?php echo esc_html_x( 'Newsletter', 'Widget heading', 'lovecraft-blocks' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph -->
	<p><?php echo esc_html_x( 'New posts in your inbox, once a month. No noise, just the writing.', 'Call to action widget text', 'lovecraft-blocks' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}},"fontSize":"x-small"} -->
	<div class="wp-block-buttons has-custom-font-size has-x-small-font-size" style="margin-top:var(--wp--preset--spacing--40)"><!-- wp:button {"className":"is-style-outline"} -->
	<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html_x( 'Subscribe', 'Call to action widget button', 'lovecraft-blocks' ); ?></a></div>
	<!-- /wp:button --></div>
	<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
