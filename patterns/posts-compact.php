<?php
/**
 * Title: Compact post list
 * Slug: lovecraft-blocks/posts-compact
 * Description: A compact list of posts, with the featured image beside the date, comment count, title, excerpt and author. It shows the posts of the archive it’s in. To use it in a page, turn off “Query type: Default” in the Query Loop settings.
 * Categories: lovecraft-blocks, posts
 * Keywords: posts, list, archive, compact, excerpt, query, blog
 * Block Types: core/query
 * Viewport Width: 1200
 *
 * @package Lovecraft_Blocks
 */

?>
<!-- wp:query {"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true},"align":"full","metadata":{"name":"<?php echo esc_attr_x( 'Compact post list', 'Block name in the editor', 'lovecraft-blocks' ); ?>"},"layout":{"type":"constrained"}} -->
<div class="wp-block-query alignfull">
	<!-- wp:post-template {"className":"is-style-lovecraft-blocks-posts-lined","layout":{"type":"default"}} -->
		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"stretch"}} -->
		<div class="wp-block-group">
			<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"1","sizeSlug":"medium_large","useFirstImageFromPost":true,"className":"is-style-lovecraft-blocks-featured-image-placeholder is-style-lovecraft-blocks-featured-image-zoom","style":{"layout":{"selfStretch":"fixedNoShrink","flexSize":"33%"},"@mobile":{"layout":{"selfStretch":"fixedNoShrink","flexSize":"25%"}}}} /-->

			<!-- wp:group {"style":{"layout":{"selfStretch":"fill","flexSize":null},"spacing":{"blockGap":"0"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
			<div class="wp-block-group">
				<!-- wp:group {"style":{"dimensions":{"minHeight":"100%"},"spacing":{"blockGap":"0"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"left","verticalAlignment":"space-between"}} -->
				<div class="wp-block-group" style="min-height:100%">
					<!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
					<div class="wp-block-group">
						<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"},"elements":{"link":{"color":{"text":"var:preset|color|contrast-3"},"typography":{"textDecoration":"none"},":hover":{"color":{"text":"var:preset|color|accent-1"}}}}},"textColor":"contrast-3","fontSize":"x-small","fontFamily":"accent","layout":{"type":"flex","flexWrap":"nowrap"}} -->
						<div class="wp-block-group has-contrast-3-color has-text-color has-link-color has-accent-font-family has-x-small-font-size">
							<!-- wp:post-date {"format":"M j, Y","isLink":true} /-->

							<!-- wp:group {"metadata":{"name":"Comments link"},"className":"lovecraft-blocks-meta-comments","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
							<div class="wp-block-group lovecraft-blocks-meta-comments">
								<!-- wp:icon {"icon":"lovecraft-blocks/slash","textColor":"contrast-4","style":{"dimensions":{"width":"0.5em"}}} /-->

								<!-- wp:post-comments-link {"className":"is-style-lovecraft-blocks-comments-link-count"} /-->
							</div>
							<!-- /wp:group -->
						</div>
						<!-- /wp:group -->

						<!-- wp:post-title {"isLink":true,"style":{"elements":{"link":{"color":{"text":"var:preset|color|contrast-2"},"typography":{"textDecoration":"none"},":hover":{"color":{"text":"var:preset|color|accent-1"},"typography":{"textDecoration":"underline"}}}},"spacing":{"margin":{"top":"var:preset|spacing|30","bottom":"0"}}},"fontSize":"heading-4"} /-->

						<!-- wp:post-excerpt {"excerptLength":55,"className":"is-style-lovecraft-blocks-clamp-lines-3","style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}},"typography":{"lineHeight":"1.4"}}} /-->
					</div>
					<!-- /wp:group -->

					<!-- wp:group {"metadata":{"name":"Author"},"style":{"spacing":{"blockGap":"var:preset|spacing|30","padding":{"top":"var:preset|spacing|40"}},"elements":{"link":{"color":{"text":"var:preset|color|contrast-3"},"typography":{"textDecoration":"none"},":hover":{"color":{"text":"var:preset|color|accent-1"}}}}},"textColor":"contrast-3","fontSize":"x-small","fontFamily":"accent","layout":{"type":"flex","flexWrap":"nowrap"}} -->
					<div class="wp-block-group has-contrast-3-color has-text-color has-link-color has-accent-font-family has-x-small-font-size" style="padding-top:var(--wp--preset--spacing--40)">
						<!-- wp:avatar {"size":24,"isLink":true,"style":{"border":{"radius":"var:preset|border-radius|small"}}} /-->

						<!-- wp:post-author-name {"isLink":true} /-->
					</div>
					<!-- /wp:group -->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->
	<!-- /wp:post-template -->

	<!-- wp:query-pagination {"align":"full","className":"is-style-lovecraft-blocks-pagination-line-above","style":{"spacing":{"margin":{"top":"var:preset|spacing|80"}},"@mobile":{"spacing":{"margin":{"top":"var:preset|spacing|60"}}}},"layout":{"type":"flex","justifyContent":"space-between"}} -->
		<!-- wp:query-pagination-previous {"label":"<?php echo esc_attr_x( 'Previous page', 'Pagination link', 'lovecraft-blocks' ); ?>"} /-->

		<!-- wp:query-pagination-next {"label":"<?php echo esc_attr_x( 'Next page', 'Pagination link', 'lovecraft-blocks' ); ?>"} /-->
	<!-- /wp:query-pagination -->

	<!-- wp:query-no-results -->
		<!-- wp:paragraph {"fontSize":"medium"} -->
		<p class="has-medium-font-size"><?php echo esc_html_x( 'No results. Try again, would you kindly?', 'Message when a search finds nothing', 'lovecraft-blocks' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:search {"label":"<?php echo esc_attr_x( 'Search', 'Search form label', 'lovecraft-blocks' ); ?>","showLabel":false,"placeholder":"<?php echo esc_attr_x( 'Search…', 'Search form placeholder', 'lovecraft-blocks' ); ?>","buttonText":"<?php echo esc_attr_x( 'Search', 'Search button text', 'lovecraft-blocks' ); ?>","buttonPosition":"button-inside","buttonUseIcon":true} /-->
	<!-- /wp:query-no-results -->
</div>
<!-- /wp:query -->
