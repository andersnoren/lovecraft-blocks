<?php
/**
 * Title: Pages
 * Slug: lovecraft-blocks/widget-pages
 * Description: A list of your pages, with a line between them. Takes its colors from where it's placed.
 * Categories: lovecraft-blocks, lovecraft-blocks-widgets
 * Keywords: pages, menu, links, list, widget, sidebar
 *
 * @package Lovecraft_Blocks
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Pages', 'Block name in the editor', 'lovecraft-blocks' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
	<!-- wp:heading {"className":"is-style-lovecraft-blocks-heading-widget-title"} -->
	<h2 class="wp-block-heading is-style-lovecraft-blocks-heading-widget-title"><?php echo esc_html_x( 'Pages', 'Widget heading', 'lovecraft-blocks' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:page-list {"className":"is-style-lovecraft-blocks-list-separated"} /-->
</div>
<!-- /wp:group -->
