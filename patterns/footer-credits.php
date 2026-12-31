<?php
/**
 * Title: Footer with credits only
 * Slug: lovecraft-blocks/footer-credits
 * Categories: lovecraft-blocks, footer
 * Block Types: core/template-part/footer
 * Description: Only the credit line in a black bar: the copyright and site title, the theme credit and a link to the top.
 *
 * @package Lovecraft_Blocks
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Footer', 'Block name in the editor', 'lovecraft-blocks' ); ?>"},"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0">
	<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Credit bar', 'Block name in the editor', 'lovecraft-blocks' ); ?>"},"style":{"@mobile":{"spacing":{"padding":{"right":"calc(var(--wp--preset--spacing--body-margin) + var(--wp--preset--spacing--20))","left":"calc(var(--wp--preset--spacing--body-margin) + var(--wp--preset--spacing--20))"}}},"spacing":{"padding":{"top":"var:preset|spacing|60","right":"var:preset|spacing|content-margin","bottom":"var:preset|spacing|60","left":"var:preset|spacing|content-margin"},"margin":{"top":"0","bottom":"0"}}},"backgroundColor":"contrast","textColor":"contrast-5","layout":{"type":"constrained"}} -->
	<div class="wp-block-group has-contrast-5-color has-contrast-background-color has-text-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--content-margin);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--content-margin)">
		<!-- wp:template-part {"slug":"credits","area":"uncategorized","align":"wide"} /-->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
