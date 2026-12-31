<?php
/**
 * Title: Tags
 * Slug: lovecraft-blocks/widget-tags
 * Description: The fifteen most used tags as pills, like the tags below posts.
 * Categories: lovecraft-blocks, lovecraft-blocks-widgets
 * Keywords: tags, tag cloud, terms, widget, sidebar
 *
 * @package Lovecraft_Blocks
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Tags', 'Block name in the editor', 'lovecraft-blocks' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
	<!-- wp:heading {"className":"is-style-lovecraft-blocks-heading-widget-title"} -->
	<h2 class="wp-block-heading is-style-lovecraft-blocks-heading-widget-title"><?php echo esc_html_x( 'Tags', 'Widget heading', 'lovecraft-blocks' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:tag-cloud {"numberOfTags":15,"className":"is-style-lovecraft-blocks-tag-cloud-pill"} /-->
</div>
<!-- /wp:group -->
