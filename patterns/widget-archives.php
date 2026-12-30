<?php
/**
 * Title: Archives
 * Slug: lovecraft-blocks/widget-archives
 * Description: The monthly archives as a dropdown, so the widget stays short however long you've been writing. Takes its colors from where it's placed.
 * Categories: lovecraft-blocks, lovecraft-blocks-widgets
 * Keywords: archives, months, dropdown, widget, sidebar
 *
 * @package Lovecraft_Blocks
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Archives', 'Block name in the editor', 'lovecraft-blocks' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
	<!-- wp:heading {"style":{"typography":{"fontStyle":"italic","fontWeight":"400"}},"fontSize":"heading-4"} -->
	<h2 class="wp-block-heading has-heading-4-font-size" style="font-style:italic;font-weight:400"><?php echo esc_html_x( 'Archives', 'Widget heading', 'lovecraft-blocks' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:archives {"displayAsDropdown":true,"showLabel":false,"showPostCounts":true} /-->
</div>
<!-- /wp:group -->
