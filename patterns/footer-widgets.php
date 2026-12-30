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
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Footer', 'Block name in the editor', 'lovecraft-blocks' ); ?>"},"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"right":"var:preset|spacing|page-frame","left":"var:preset|spacing|page-frame"},"blockGap":"0"},"@mobile":{"spacing":{"padding":{"right":"0","left":"0"}}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-right:var(--wp--preset--spacing--page-frame);padding-left:var(--wp--preset--spacing--page-frame)">
	<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Widgets', 'Block name in the editor', 'lovecraft-blocks' ); ?>"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|70","right":"var:preset|spacing|body-margin","bottom":"var:preset|spacing|70","left":"var:preset|spacing|body-margin"}},"elements":{"link":{"color":{"text":"var:preset|color|contrast-2"},":hover":{"color":{"text":"var:preset|color|accent-1"}}},"heading":{"color":{"text":"var:preset|color|contrast-2"}}},"@mobile":{"border":{"radius":"0"}},"border":{"radius":{"topLeft":"var:preset|border-radius|large","topRight":"var:preset|border-radius|large"}}},"backgroundColor":"base","textColor":"contrast-2","fontSize":"small","fontFamily":"accent","layout":{"type":"constrained"}} -->
	<div class="wp-block-group has-contrast-2-color has-base-background-color has-text-color has-background has-link-color has-small-font-size has-accent-font-family" style="border-top-left-radius:var(--wp--preset--border-radius--large);border-top-right-radius:var(--wp--preset--border-radius--large);padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--body-margin);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--body-margin)">
		<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|80","left":"var:preset|spacing|grid-gutter"},"margin":{"top":"0","bottom":"0"}}}} -->
		<div class="wp-block-columns alignwide" style="margin-top:0;margin-bottom:0">
			<!-- wp:column -->
			<div class="wp-block-column">
				<!-- wp:pattern {"slug":"lovecraft-blocks/widget-topics"} /-->
			</div>
			<!-- /wp:column -->

			<!-- wp:column -->
			<div class="wp-block-column">
				<!-- wp:pattern {"slug":"lovecraft-blocks/widget-recent-posts"} /-->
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

	<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Credit bar', 'Block name in the editor', 'lovecraft-blocks' ); ?>"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|60","right":"var:preset|spacing|body-margin","bottom":"var:preset|spacing|60","left":"var:preset|spacing|body-margin"},"margin":{"top":"0","bottom":"0"}}},"backgroundColor":"contrast","textColor":"contrast-5","layout":{"type":"constrained"}} -->
	<div class="wp-block-group has-contrast-5-color has-contrast-background-color has-text-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--body-margin);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--body-margin)">
		<!-- wp:template-part {"slug":"credits","area":"uncategorized","align":"wide"} /-->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
