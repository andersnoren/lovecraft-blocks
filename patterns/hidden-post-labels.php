<?php
/**
 * Title: Post labels
 * Slug: lovecraft-blocks/hidden-post-labels
 * Inserter: no
 *
 * @package Lovecraft_Blocks
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Labels', 'Block name in the editor', 'lovecraft-blocks' ); ?>"},"className":"lovecraft-blocks-post-labels","style":{"spacing":{"blockGap":"var:preset|spacing|20","margin":{"bottom":"var:preset|spacing|40"}},"@mobile":{"spacing":{"margin":{"bottom":"var:preset|spacing|30"}}},"typography":{"fontWeight":"500","lineHeight":"1.6"}},"fontSize":"x-small","fontFamily":"accent","layout":{"type":"flex"}} -->
<div class="wp-block-group lovecraft-blocks-post-labels has-accent-font-family has-x-small-font-size" style="margin-bottom:var(--wp--preset--spacing--40);font-weight:500;line-height:1.6">
	<!-- wp:paragraph {"metadata":{"name":"<?php echo esc_attr_x( 'Featured label (only on sticky posts)', 'Block name in the editor', 'lovecraft-blocks' ); ?>"},"className":"lovecraft-blocks-featured-label","style":{"border":{"radius":"var:preset|border-radius|large"},"spacing":{"padding":{"top":"0.125em","right":"0.875em","bottom":"0.125em","left":"0.875em"}}},"backgroundColor":"accent-1","textColor":"base"} -->
	<p class="lovecraft-blocks-featured-label has-base-color has-accent-1-background-color has-text-color has-background" style="border-radius:var(--wp--preset--border-radius--large);padding-top:0.125em;padding-right:0.875em;padding-bottom:0.125em;padding-left:0.875em"><?php echo esc_html_x( 'Featured', 'Label on sticky posts', 'lovecraft-blocks' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:post-terms {"term":"category","separator":" ","className":"is-style-lovecraft-blocks-post-terms-pill","fontSize":"x-small"} /-->
</div>
<!-- /wp:group -->
