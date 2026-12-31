<?php
/**
 * Title: Search results
 * Slug: lovecraft-blocks/hidden-search-results
 * Inserter: no
 *
 * @package Lovecraft_Blocks
 */

?>
<!-- wp:query {"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true},"metadata":{"name":"<?php echo esc_attr_x( 'Search results', 'Block name in the editor', 'lovecraft-blocks' ); ?>"},"layout":{"type":"default"}} -->
<div class="wp-block-query">
	<!-- wp:post-template {"style":{"spacing":{"blockGap":"var:preset|spacing|50"},"@mobile":{"spacing":{"blockGap":"var:preset|spacing|20"}}},"layout":{"type":"default"}} -->
		<!-- wp:group {"className":"is-style-lovecraft-blocks-card","style":{"spacing":{"blockGap":"var:preset|spacing|50","padding":{"top":"var:preset|spacing|50","right":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50"}},"@mobile":{"spacing":{"blockGap":"var:preset|spacing|40","padding":{"top":"var:preset|spacing|40","right":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40"}}}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"stretch"}} -->
		<div class="wp-block-group is-style-lovecraft-blocks-card" style="padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50)">
			<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"1","sizeSlug":"medium_large","useFirstImageFromPost":true,"className":"is-style-lovecraft-blocks-featured-image-placeholder is-style-lovecraft-blocks-featured-image-zoom","style":{"layout":{"selfStretch":"fixedNoShrink","flexSize":"33%"},"@mobile":{"layout":{"selfStretch":"fixedNoShrink","flexSize":"25%"}}}} /-->

			<!-- wp:group {"style":{"layout":{"selfStretch":"fill","flexSize":null},"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
			<div class="wp-block-group">
				<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"},"elements":{"link":{"color":{"text":"var:preset|color|contrast-3"},"typography":{"textDecoration":"none"},":hover":{"color":{"text":"var:preset|color|accent-1"}}}}},"textColor":"contrast-3","fontSize":"x-small","fontFamily":"accent","layout":{"type":"flex","flexWrap":"nowrap"}} -->
				<div class="wp-block-group has-contrast-3-color has-text-color has-link-color has-accent-font-family has-x-small-font-size">
					<!-- wp:post-date {"format":"M j, Y","isLink":true} /-->

					<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Comments link', 'Block name in the editor', 'lovecraft-blocks' ); ?>"},"className":"lovecraft-blocks-meta-comments","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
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
		</div>
		<!-- /wp:group -->
	<!-- /wp:post-template -->

	<!-- wp:query-pagination {"className":"is-style-lovecraft-blocks-pagination-cards","style":{"spacing":{"blockGap":"var:preset|spacing|grid-gutter","margin":{"top":"var:preset|spacing|80"}},"@mobile":{"spacing":{"blockGap":"var:preset|spacing|20","margin":{"top":"var:preset|spacing|20"}}}},"layout":{"type":"flex","justifyContent":"space-between","verticalAlignment":"stretch"}} -->
		<!-- wp:query-pagination-previous {"label":"<?php echo esc_attr_x( 'Previous page', 'Pagination link', 'lovecraft-blocks' ); ?>"} /-->

		<!-- wp:query-pagination-next {"label":"<?php echo esc_attr_x( 'Next page', 'Pagination link', 'lovecraft-blocks' ); ?>"} /-->
	<!-- /wp:query-pagination -->

	<!-- wp:query-no-results -->
		<!-- wp:group {"className":"is-style-lovecraft-blocks-card","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}},"@mobile":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}}},"layout":{"type":"constrained"}} -->
		<div class="wp-block-group is-style-lovecraft-blocks-card" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
			<!-- wp:paragraph {"fontSize":"medium"} -->
			<p class="has-medium-font-size"><?php echo esc_html_x( 'No results. Try again, would you kindly?', 'Message when a search finds nothing', 'lovecraft-blocks' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:search {"label":"<?php echo esc_attr_x( 'Search', 'Search form label', 'lovecraft-blocks' ); ?>","showLabel":false,"placeholder":"<?php echo esc_attr_x( 'Search…', 'Search form placeholder', 'lovecraft-blocks' ); ?>","buttonText":"<?php echo esc_attr_x( 'Search', 'Search button text', 'lovecraft-blocks' ); ?>","buttonPosition":"button-inside","buttonUseIcon":true} /-->
		</div>
		<!-- /wp:group -->
	<!-- /wp:query-no-results -->
</div>
<!-- /wp:query -->
