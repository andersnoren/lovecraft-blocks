<?php
/**
 * Title: Post list item
 * Slug: lovecraft-blocks/hidden-post-list-item
 * Inserter: no
 *
 * @package Lovecraft_Blocks
 */

?>
<!-- wp:group {"className":"is-style-lovecraft-blocks-card","style":{"color":{"background":"transparent"},"@mobile":{"color":{"background":"var:preset|color|base"}},"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-lovecraft-blocks-card has-background" style="background-color:transparent">
	<!-- wp:icon {"icon":"lovecraft-blocks/bookmark","ariaLabel":"<?php echo esc_attr_x( 'Sticky post', 'Label for the bookmark on sticky posts', 'lovecraft-blocks' ); ?>","metadata":{"bindings":{"icon":{"source":"lovecraft-blocks/sticky-post"}},"name":"<?php echo esc_attr_x( 'Sticky post bookmark', 'Block name in the editor', 'lovecraft-blocks' ); ?>"},"className":"is-style-lovecraft-blocks-icon-corner","style":{"dimensions":{"width":"30px"},"@mobile":{"dimensions":{"width":"20px"}}},"textColor":"accent-1"} /-->

	<!-- wp:post-featured-image {"isLink":true,"className":"is-style-lovecraft-blocks-featured-image-zoom","style":{"border":{"radius":"0"},"@mobile":{"spacing":{"margin":{"top":"var:preset|spacing|50","left":"var:preset|spacing|body-margin","right":"var:preset|spacing|body-margin"}}}}} /-->

	<!-- wp:group {"align":"full","style":{"spacing":{"blockGap":"var:preset|spacing|70","padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}},"@mobile":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|70"}}}},"backgroundColor":"base","layout":{"type":"constrained"}} -->
	<div class="wp-block-group alignfull has-base-background-color has-background" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
		<!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
		<div class="wp-block-group">
			<!-- wp:post-title {"isLink":true,"fontSize":"heading-1"} /-->

			<!-- wp:template-part {"slug":"post-meta"} /-->
		</div>
		<!-- /wp:group -->

		<!-- wp:post-content {"align":"full","layout":{"type":"constrained"}} /-->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
