<?php
/**
 * Title: Footer with topics, latest posts and latest comments
 * Slug: lovecraft-blocks/footer-widgets
 * Categories: lovecraft-blocks, footer
 * Block Types: core/template-part/footer
 * Description: Three columns on a white background (the most used categories, latest posts and latest comments), with a credit line in a black bar below.
 *
 * @package Lovecraft_Blocks
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Footer', 'Block name in the editor', 'lovecraft-blocks' ); ?>"},"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0">
	<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Widgets', 'Block name in the editor', 'lovecraft-blocks' ); ?>"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|80","right":"var:preset|spacing|content-margin","bottom":"var:preset|spacing|80","left":"var:preset|spacing|content-margin"}},"elements":{"link":{"color":{"text":"var:preset|color|contrast-2"},":hover":{"color":{"text":"var:preset|color|accent-1"}}},"heading":{"color":{"text":"var:preset|color|contrast-2"}}},"@mobile":{"spacing":{"padding":{"right":"var:preset|spacing|20","left":"var:preset|spacing|20"}}}},"backgroundColor":"base","textColor":"contrast-2","fontSize":"small","fontFamily":"accent","layout":{"type":"constrained"}} -->
	<div class="wp-block-group has-contrast-2-color has-base-background-color has-text-color has-background has-link-color has-small-font-size has-accent-font-family" style="padding-top:var(--wp--preset--spacing--80);padding-right:var(--wp--preset--spacing--content-margin);padding-bottom:var(--wp--preset--spacing--80);padding-left:var(--wp--preset--spacing--content-margin)">
		<!-- wp:columns {"align":"wide","style":{"@mobile":{"spacing":{"blockGap":{"top":"var:preset|spacing|70"},"padding":{"right":"var:preset|spacing|body-margin","left":"var:preset|spacing|body-margin"}}},"spacing":{"blockGap":{"top":"var:preset|spacing|80","left":"var:preset|spacing|grid-gutter"},"margin":{"top":"0","bottom":"0"}}}} -->
		<div class="wp-block-columns alignwide" style="margin-top:0;margin-bottom:0">
			<!-- wp:column {"style":{"spacing":{"blockGap":"var:preset|spacing|70"}}} -->
			<div class="wp-block-column">
				<!-- wp:pattern {"slug":"lovecraft-blocks/widget-topics"} /-->

				<!-- wp:separator {"metadata":{"blockVisibility":{"viewport":{"tablet":false,"desktop":false}}},"className":"is-style-lovecraft-blocks-separator-thick"} -->
				<hr class="wp-block-separator has-alpha-channel-opacity is-style-lovecraft-blocks-separator-thick"/>
				<!-- /wp:separator -->
			</div>
			<!-- /wp:column -->

			<!-- wp:column {"style":{"spacing":{"blockGap":"var:preset|spacing|70"}}} -->
			<div class="wp-block-column">
				<!-- wp:pattern {"slug":"lovecraft-blocks/widget-recent-posts"} /-->

				<!-- wp:separator {"metadata":{"blockVisibility":{"viewport":{"tablet":false,"desktop":false}}},"className":"is-style-lovecraft-blocks-separator-thick"} -->
				<hr class="wp-block-separator has-alpha-channel-opacity is-style-lovecraft-blocks-separator-thick"/>
				<!-- /wp:separator -->
			</div>
			<!-- /wp:column -->

			<!-- wp:column -->
			<div class="wp-block-column">
				<!-- wp:pattern {"slug":"lovecraft-blocks/widget-recent-comments"} /-->
			</div>
			<!-- /wp:column -->
		</div>
		<!-- /wp:columns -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Credit bar', 'Block name in the editor', 'lovecraft-blocks' ); ?>"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|60","right":"var:preset|spacing|content-margin","bottom":"var:preset|spacing|60","left":"var:preset|spacing|content-margin"},"margin":{"top":"0","bottom":"0"}},"@mobile":{"spacing":{"padding":{"right":"var:preset|spacing|20","left":"var:preset|spacing|20"}}}},"backgroundColor":"contrast","textColor":"contrast-4","layout":{"type":"constrained"}} -->
	<div class="wp-block-group has-contrast-4-color has-contrast-background-color has-text-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--content-margin);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--content-margin)">
		<!-- wp:template-part {"slug":"credits","area":"uncategorized","align":"wide"} /-->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
