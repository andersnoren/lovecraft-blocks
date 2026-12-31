<?php
/**
 * Title: Featured post
 * Slug: lovecraft-blocks/widget-featured-post
 * Description: Your newest sticky post, with its image, categories, title, excerpt and date. Shows nothing when no post is sticky. Takes its colors from where it's placed.
 * Categories: lovecraft-blocks, lovecraft-blocks-widgets, posts
 * Keywords: featured, sticky, post, highlight, widget, sidebar
 *
 * @package Lovecraft_Blocks
 */

?>
<!-- wp:query {"metadata":{"name":"<?php echo esc_attr_x( 'Featured Post', 'Block name in the editor', 'lovecraft-blocks' ); ?>"},"query":{"perPage":1,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"only","inherit":false}} -->
<div class="wp-block-query">
	<!-- wp:post-template {"layout":{"type":"default"}} -->
		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
		<div class="wp-block-group">
			<!-- wp:heading {"className":"is-style-lovecraft-blocks-heading-widget-title"} -->
			<h2 class="wp-block-heading is-style-lovecraft-blocks-heading-widget-title"><?php echo esc_html_x( 'Featured Post', 'Widget heading', 'lovecraft-blocks' ); ?></h2>
			<!-- /wp:heading -->

			<!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
			<div class="wp-block-group">
				<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"3/2","sizeSlug":"medium_large","useFirstImageFromPost":true,"className":"is-style-lovecraft-blocks-featured-image-placeholder is-style-lovecraft-blocks-featured-image-zoom","style":{"border":{"radius":"var:preset|border-radius|medium"},"spacing":{"margin":{"bottom":"var:preset|spacing|40"}}}} /-->

				<!-- wp:post-terms {"term":"category","separator":" ","className":"is-style-lovecraft-blocks-post-terms-pill","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|30"}},"typography":{"fontWeight":"500","lineHeight":"1.6"}},"fontSize":"x-small","fontFamily":"accent"} /-->

				<!-- wp:post-title {"level":3,"isLink":true,"style":{"elements":{"link":{"typography":{"textDecoration":"none"}}},"spacing":{"margin":{"top":"0","bottom":"0"}}},"fontSize":"heading-5"} /-->

				<!-- wp:post-excerpt {"excerptLength":25,"className":"is-style-lovecraft-blocks-clamp-lines-3","style":{"spacing":{"margin":{"top":"var:preset|spacing|30"}}},"fontSize":"small"} /-->

				<!-- wp:post-date {"isLink":true,"style":{"spacing":{"margin":{"top":"var:preset|spacing|30"}},"elements":{"link":{"color":{"text":"var:preset|color|contrast-3"},"typography":{"textDecoration":"none"},":hover":{"color":{"text":"var:preset|color|accent-1"}}}},"typography":{"fontWeight":"500"}},"textColor":"contrast-3","fontSize":"x-small"} /-->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->
	<!-- /wp:post-template -->
</div>
<!-- /wp:query -->
