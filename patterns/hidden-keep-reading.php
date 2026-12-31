<?php
/**
 * Title: Keep reading
 * Slug: lovecraft-blocks/hidden-keep-reading
 * Inserter: no
 *
 * @package Lovecraft_Blocks
 */

?>
<!-- wp:group {"tagName":"aside","metadata":{"name":"<?php echo esc_attr_x( 'Keep Reading', 'Block name in the editor', 'lovecraft-blocks' ); ?>"},"ariaLabel":"<?php echo esc_attr_x( 'Keep reading', 'Label for the latest posts at the end of a post', 'lovecraft-blocks' ); ?>","align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|60","margin":{"top":"var:preset|spacing|90"}}},"layout":{"type":"default"}} -->
<aside class="wp-block-group alignwide" style="margin-top:var(--wp--preset--spacing--90)" aria-label="<?php echo esc_attr_x( 'Keep reading', 'Label for the latest posts at the end of a post', 'lovecraft-blocks' ); ?>">
	<!-- wp:heading {"style":{"@mobile":{"spacing":{"margin":{"left":"var:preset|spacing|body-margin","right":"var:preset|spacing|body-margin"}}}},"fontSize":"heading-2"} -->
	<h2 class="wp-block-heading has-heading-2-font-size"><?php echo esc_html_x( 'Keep Reading', 'Heading above the latest posts at the end of a post', 'lovecraft-blocks' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:query {"query":{"perPage":4,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"ignore","inherit":false,"excludeCurrent":true}} -->
	<div class="wp-block-query">
		<!-- wp:post-template {"className":"lovecraft-blocks-fourth-post-tablets","style":{"spacing":{"blockGap":"var:preset|spacing|grid-gutter"},"@tablet":{"layout":{"columnCount":2,"minimumColumnWidth":null}},"@mobile":{"layout":{"columnCount":1,"minimumColumnWidth":null}}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":null}} -->
			<!-- wp:group {"className":"is-style-lovecraft-blocks-card","style":{"dimensions":{"minHeight":"100%"},"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
			<div class="wp-block-group is-style-lovecraft-blocks-card" style="min-height:100%">
				<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"3/2","sizeSlug":"medium_large","useFirstImageFromPost":true,"className":"is-style-lovecraft-blocks-featured-image-placeholder is-style-lovecraft-blocks-featured-image-zoom","style":{"border":{"radius":"0"}}} /-->

				<!-- wp:group {"style":{"spacing":{"blockGap":"0","padding":{"top":"var:preset|spacing|50","right":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50"}},"@mobile":{"spacing":{"padding":{"right":"var:preset|spacing|body-margin","left":"var:preset|spacing|body-margin"}}}},"layout":{"type":"default"}} -->
				<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50)">
					<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Categories and comments', 'Block name in the editor', 'lovecraft-blocks' ); ?>"},"className":"lovecraft-blocks-post-top","style":{"spacing":{"blockGap":"var:preset|spacing|40","margin":{"bottom":"var:preset|spacing|30"}},"typography":{"fontWeight":"500","lineHeight":"1.6"}},"fontSize":"x-small","fontFamily":"accent","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"top"}} -->
					<div class="wp-block-group lovecraft-blocks-post-top has-accent-font-family has-x-small-font-size" style="margin-bottom:var(--wp--preset--spacing--30);font-weight:500;line-height:1.6">
						<!-- wp:post-terms {"term":"category","separator":" ","className":"is-style-lovecraft-blocks-post-terms-pill","fontSize":"x-small"} /-->

						<!-- wp:post-comments-link {"className":"is-style-lovecraft-blocks-comments-link-button"} /-->
					</div>
					<!-- /wp:group -->

					<!-- wp:post-title {"level":3,"isLink":true,"style":{"elements":{"link":{"color":{"text":"var:preset|color|contrast-2"},"typography":{"textDecoration":"none"},":hover":{"color":{"text":"var:preset|color|accent-1"},"typography":{"textDecoration":"underline"}}}},"spacing":{"margin":{"top":"0","bottom":"0"}}},"fontSize":"heading-3"} /-->

					<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"lovecraft-blocks/post-byline"}},"name":"<?php echo esc_attr_x( 'Post author and date', 'Block name in the editor', 'lovecraft-blocks' ); ?>"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|20"}},"elements":{"link":{"color":{"text":"var:preset|color|contrast-3"},"typography":{"textDecoration":"none"},":hover":{"color":{"text":"var:preset|color|accent-1"},"typography":{"textDecoration":"underline"}}}},"typography":{"fontWeight":"500"}},"textColor":"contrast-3","fontSize":"x-small","fontFamily":"accent"} -->
					<p class="has-contrast-3-color has-text-color has-link-color has-accent-font-family has-x-small-font-size" style="margin-top:var(--wp--preset--spacing--20);font-weight:500"></p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->
		<!-- /wp:post-template -->
	</div>
	<!-- /wp:query -->
</aside>
<!-- /wp:group -->
