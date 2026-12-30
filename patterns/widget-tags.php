<?php
/**
 * Title: Tags
 * Slug: lovecraft-blocks/widget-tags
 * Description: The fifteen most used tags as outlined pills. Takes its colors from where it's placed.
 * Categories: lovecraft-blocks, lovecraft-blocks-widgets
 * Keywords: tags, tag cloud, terms, widget, sidebar
 *
 * @package Lovecraft_Blocks
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Tags', 'Block name in the editor', 'lovecraft-blocks' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
	<!-- wp:heading {"style":{"typography":{"fontStyle":"italic","fontWeight":"400"}},"fontSize":"heading-4"} -->
	<h2 class="wp-block-heading has-heading-4-font-size" style="font-style:italic;font-weight:400"><?php echo esc_html_x( 'Tags', 'Widget heading', 'lovecraft-blocks' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:tag-cloud {"numberOfTags":15,"className":"is-style-outline"} /-->
</div>
<!-- /wp:group -->
