<?php
/**
 * Title: Post labels
 * Slug: lovecraft-blocks/hidden-post-labels
 * Inserter: no
 *
 * @package Lovecraft_Blocks
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Labels', 'Block name in the editor', 'lovecraft-blocks' ); ?>"},"className":"lovecraft-blocks-post-labels","style":{"spacing":{"blockGap":"var:preset|spacing|20","margin":{"bottom":"var:preset|spacing|40"}},"@mobile":{"spacing":{"margin":{"bottom":"var:preset|spacing|30"}}},"typography":{"fontSize":"calc(15rem / 16)","fontWeight":"500","lineHeight":"1.6"}},"fontFamily":"accent","layout":{"type":"flex"}} -->
<div class="wp-block-group lovecraft-blocks-post-labels has-accent-font-family" style="margin-bottom:var(--wp--preset--spacing--40);font-size:calc(15rem / 16);font-weight:500;line-height:1.6">
	<!-- wp:paragraph {"metadata":{"name":"<?php echo esc_attr_x( 'Featured label (only on sticky posts)', 'Block name in the editor', 'lovecraft-blocks' ); ?>"},"className":"lovecraft-blocks-featured-label","style":{"border":{"radius":"var:preset|border-radius|large"},"spacing":{"padding":{"top":"0.2em","right":"1em","bottom":"0.2em","left":"1em"}}},"backgroundColor":"accent-1","textColor":"base"} -->
	<p class="lovecraft-blocks-featured-label has-base-color has-accent-1-background-color has-text-color has-background" style="border-radius:var(--wp--preset--border-radius--large);padding-top:0.2em;padding-right:1em;padding-bottom:0.2em;padding-left:1em"><?php echo esc_html_x( 'Featured', 'Label on sticky posts', 'lovecraft-blocks' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:post-terms {"term":"category","separator":" ","className":"is-style-lovecraft-blocks-post-terms-pill","style":{"typography":{"fontSize":"calc(15rem / 16)"}}} /-->
</div>
<!-- /wp:group -->
