<?php
/**
 * Title: Post list item: Image
 * Slug: lovecraft-blocks/hidden-post-list-item-image
 * Inserter: no
 *
 * @package Lovecraft_Blocks
 */

?>
<!-- wp:group {"className":"is-style-lovecraft-blocks-card","style":{"border":{"radius":"0"},"color":{"background":"transparent"},"@mobile":{"color":{"background":"var:preset|color|base"},"spacing":{"padding":{"top":"var:preset|spacing|body-margin","right":"var:preset|spacing|body-margin","bottom":"var:preset|spacing|80","left":"var:preset|spacing|body-margin"}}},"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-lovecraft-blocks-card has-background" style="border-radius:0;background-color:transparent">
	<!-- wp:post-title {"metadata":{"name":"<?php echo esc_attr_x( 'Title for screen readers', 'Block name in the editor', 'lovecraft-blocks' ); ?>"},"className":"screen-reader-text"} /-->

	<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Image', 'Block name in the editor', 'lovecraft-blocks' ); ?>"},"style":{"css":"overflow: clip;","border":{"radius":"var:preset|border-radius|large"},"@mobile":{"border":{"radius":"var:preset|border-radius|medium"}},"spacing":{"margin":{"top":"0"}}},"layout":{"type":"default"}} -->
	<div class="wp-block-group has-custom-css" style="border-radius:var(--wp--preset--border-radius--large);margin-top:0">
		<!-- wp:post-featured-image {"isLink":true,"useFirstImageFromPost":true,"className":"is-style-lovecraft-blocks-featured-image-zoom","style":{"border":{"radius":"0"}}} /-->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Caption, date and comments', 'Block name in the editor', 'lovecraft-blocks' ); ?>"},"className":"lovecraft-blocks-image-meta","style":{"spacing":{"blockGap":"var:preset|spacing|40"},"elements":{"link":{"color":{"text":"var:preset|color|contrast-3"},"typography":{"textDecoration":"none"},":hover":{"color":{"text":"var:preset|color|accent-1"},"typography":{"textDecoration":"underline"}}}},"typography":{"fontWeight":"500"}},"textColor":"contrast-3","fontSize":"small","fontFamily":"accent","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"top"}} -->
	<div class="wp-block-group lovecraft-blocks-image-meta has-contrast-3-color has-text-color has-link-color has-accent-font-family has-small-font-size" style="font-weight:500">
		<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"lovecraft-blocks/post-image-caption"}},"name":"<?php echo esc_attr_x( 'Image caption', 'Block name in the editor', 'lovecraft-blocks' ); ?>"}} -->
		<p></p>
		<!-- /wp:paragraph -->

		<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Date and comments', 'Block name in the editor', 'lovecraft-blocks' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
		<div class="wp-block-group">
			<!-- wp:post-date {"isLink":true} /-->

			<!-- wp:post-comments-link {"className":"is-style-lovecraft-blocks-comments-link-button"} /-->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
