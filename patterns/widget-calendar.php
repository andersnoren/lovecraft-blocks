<?php
/**
 * Title: Calendar
 * Slug: lovecraft-blocks/widget-calendar
 * Description: A calendar of the current month, with links to the days you published posts. Takes its colors from where it's placed.
 * Categories: lovecraft-blocks, lovecraft-blocks-widgets
 * Keywords: calendar, dates, month, widget, sidebar
 *
 * @package Lovecraft_Blocks
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Calendar', 'Block name in the editor', 'lovecraft-blocks' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
	<!-- wp:heading {"className":"is-style-lovecraft-blocks-heading-accent-line","fontSize":"heading-6","fontFamily":"accent"} -->
	<h2 class="wp-block-heading is-style-lovecraft-blocks-heading-accent-line has-accent-font-family has-heading-6-font-size"><?php echo esc_html_x( 'Calendar', 'Widget heading', 'lovecraft-blocks' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:calendar /-->
</div>
<!-- /wp:group -->
