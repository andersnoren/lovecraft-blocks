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
	<!-- wp:post-template {"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
		<!-- wp:group {"className":"is-style-lovecraft-blocks-card","style":{"spacing":{"blockGap":"0","padding":{"top":"var:preset|spacing|60","right":"var:preset|spacing|body-margin","bottom":"var:preset|spacing|60","left":"var:preset|spacing|body-margin"}}},"layout":{"type":"default"}} -->
		<div class="wp-block-group is-style-lovecraft-blocks-card" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--body-margin);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--body-margin)">
			<!-- wp:post-title {"isLink":true,"style":{"elements":{"link":{"color":{"text":"var:preset|color|contrast-2"},"typography":{"textDecoration":"none"},":hover":{"color":{"text":"var:preset|color|accent-1"},"typography":{"textDecoration":"underline"}}}},"spacing":{"margin":{"top":"0","bottom":"0"}}},"fontSize":"heading-3"} /-->

			<!-- wp:post-excerpt {"excerptLength":25,"className":"is-style-lovecraft-blocks-clamp-lines-3","style":{"spacing":{"margin":{"top":"var:preset|spacing|30"}},"typography":{"lineHeight":"1.4"}}} /-->

			<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Date and categories', 'Block name in the editor', 'lovecraft-blocks' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|30","margin":{"top":"var:preset|spacing|40"}},"elements":{"link":{"color":{"text":"var:preset|color|contrast-3"},"typography":{"textDecoration":"none"},":hover":{"color":{"text":"var:preset|color|accent-1"},"typography":{"textDecoration":"underline"}}}},"typography":{"fontWeight":"500"}},"textColor":"contrast-3","fontSize":"x-small","fontFamily":"accent","layout":{"type":"flex","flexWrap":"nowrap"}} -->
			<div class="wp-block-group has-contrast-3-color has-text-color has-link-color has-accent-font-family has-x-small-font-size" style="margin-top:var(--wp--preset--spacing--40);font-weight:500">
				<!-- wp:post-date {"isLink":true,"style":{"layout":{"selfStretch":"fixedNoShrink","flexSize":"max-content"}}} /-->

				<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Categories', 'Block name in the editor', 'lovecraft-blocks' ); ?>"},"className":"lovecraft-blocks-meta-categories","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
				<div class="wp-block-group lovecraft-blocks-meta-categories">
					<!-- wp:icon {"icon":"lovecraft-blocks/slash","textColor":"contrast-4","style":{"dimensions":{"width":"0.5em"}}} /-->

					<!-- wp:post-terms {"term":"category","fontSize":"x-small"} /-->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->
	<!-- /wp:post-template -->

	<?php get_template_part( 'patterns/hidden-query-pagination' ); // A Pattern block loses the query on the front end. ?>

	<!-- wp:query-no-results -->
		<!-- wp:group {"className":"is-style-lovecraft-blocks-card","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","right":"var:preset|spacing|body-margin","bottom":"var:preset|spacing|80","left":"var:preset|spacing|body-margin"}},"@mobile":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}}},"layout":{"type":"constrained"}} -->
		<div class="wp-block-group is-style-lovecraft-blocks-card" style="padding-top:var(--wp--preset--spacing--80);padding-right:var(--wp--preset--spacing--body-margin);padding-bottom:var(--wp--preset--spacing--80);padding-left:var(--wp--preset--spacing--body-margin)">
			<!-- wp:paragraph {"fontSize":"medium"} -->
			<p class="has-medium-font-size"><?php echo esc_html_x( 'No results. Try again, would you kindly?', 'Message when a search finds nothing', 'lovecraft-blocks' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:search {"label":"<?php echo esc_attr_x( 'Search', 'Search form label', 'lovecraft-blocks' ); ?>","showLabel":false,"placeholder":"<?php echo esc_attr_x( 'Search…', 'Search form placeholder', 'lovecraft-blocks' ); ?>","buttonText":"<?php echo esc_attr_x( 'Search', 'Search button text', 'lovecraft-blocks' ); ?>","buttonPosition":"button-inside","buttonUseIcon":true} /-->
		</div>
		<!-- /wp:group -->
	<!-- /wp:query-no-results -->
</div>
<!-- /wp:query -->
