<?php
/**
 * Title: Latest posts grid
 * Slug: lovecraft-blocks/posts-grid
 * Description: The three latest posts with their featured images, categories, titles and dates, side by side.
 * Categories: lovecraft-blocks, posts
 * Keywords: posts, latest, recent, grid, query
 * Viewport Width: 1200
 *
 * @package Lovecraft_Blocks
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Latest posts', 'Block name in the editor', 'lovecraft-blocks' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
	<!-- wp:heading {"fontSize":"heading-3"} -->
	<h2 class="wp-block-heading has-heading-3-font-size"><?php echo esc_html_x( 'Latest Posts', 'Latest posts grid pattern heading', 'lovecraft-blocks' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:query {"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"ignore","inherit":false}} -->
	<div class="wp-block-query">
		<!-- wp:post-template {"style":{"spacing":{"blockGap":"var:preset|spacing|60"},"@mobile":{"spacing":{"blockGap":"var:preset|spacing|80"}}},"layout":{"type":"grid","columnCount":null,"minimumColumnWidth":"12rem"}} -->
			<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"3/2","sizeSlug":"medium_large","useFirstImageFromPost":true,"className":"is-style-lovecraft-blocks-featured-image-placeholder is-style-lovecraft-blocks-featured-image-zoom","style":{"border":{"radius":"var:preset|border-radius|medium"},"spacing":{"margin":{"bottom":"var:preset|spacing|40"}}}} /-->

			<!-- wp:post-terms {"term":"category","separator":" ","className":"is-style-lovecraft-blocks-post-terms-pill","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|30"}},"typography":{"fontWeight":"500","lineHeight":"1.6"}},"fontSize":"x-small","fontFamily":"accent"} /-->

			<!-- wp:post-title {"level":3,"isLink":true,"style":{"elements":{"link":{"color":{"text":"var:preset|color|contrast-2"},"typography":{"textDecoration":"none"},":hover":{"color":{"text":"var:preset|color|accent-1"}}}},"spacing":{"margin":{"top":"0","bottom":"0"}}},"fontSize":"heading-5"} /-->

			<!-- wp:post-date {"isLink":true,"style":{"spacing":{"margin":{"top":"var:preset|spacing|20"}},"elements":{"link":{"color":{"text":"var:preset|color|contrast-3"},"typography":{"textDecoration":"none"},":hover":{"color":{"text":"var:preset|color|accent-1"}}}},"typography":{"fontWeight":"500"}},"textColor":"contrast-3","fontSize":"x-small"} /-->
		<!-- /wp:post-template -->
	</div>
	<!-- /wp:query -->
</div>
<!-- /wp:group -->
