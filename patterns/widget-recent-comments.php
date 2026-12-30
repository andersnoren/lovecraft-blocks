<?php
/**
 * Title: Recent comments
 * Slug: lovecraft-blocks/widget-recent-comments
 * Description: The latest comments with avatars, as in the sidebar and footer. Takes its colors from where it's placed.
 * Categories: lovecraft-blocks, lovecraft-blocks-widgets
 * Keywords: comments, recent, latest, widget, sidebar
 *
 * @package Lovecraft_Blocks
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Recent Comments', 'Block name in the editor', 'lovecraft-blocks' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
	<!-- wp:heading {"style":{"typography":{"fontStyle":"italic","fontWeight":"400"}},"fontSize":"heading-4"} -->
	<h2 class="wp-block-heading has-heading-4-font-size" style="font-style:italic;font-weight:400"><?php echo esc_html_x( 'Recent Comments', 'Widget heading', 'lovecraft-blocks' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:latest-comments {"displayAvatar":true,"displayDate":false,"displayExcerpt":false} /-->
</div>
<!-- /wp:group -->
