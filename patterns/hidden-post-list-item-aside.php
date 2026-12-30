<?php
/**
 * Title: Post list item: Aside
 * Slug: lovecraft-blocks/hidden-post-list-item-aside
 * Inserter: no
 *
 * @package Lovecraft_Blocks
 */

?>
<!-- wp:group {"className":"is-style-lovecraft-blocks-card","style":{"color":{"background":"transparent"},"@mobile":{"color":{"background":"var:preset|color|base"}},"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-lovecraft-blocks-card has-background" style="background-color:transparent">
	<!-- wp:group {"align":"full","style":{"spacing":{"blockGap":"var:preset|spacing|50","padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}},"@mobile":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|70"}}}},"backgroundColor":"base","layout":{"type":"constrained"}} -->
	<div class="wp-block-group alignfull has-base-background-color has-background" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
		<!-- wp:post-title {"metadata":{"name":"<?php echo esc_attr_x( 'Title for screen readers', 'Block name in the editor', 'lovecraft-blocks' ); ?>"},"className":"screen-reader-text"} /-->

		<!-- wp:post-content {"align":"full","style":{"spacing":{"margin":{"top":"0"}}},"layout":{"type":"constrained"}} /-->

		<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Post meta', 'Block name in the editor', 'lovecraft-blocks' ); ?>"},"className":"lovecraft-blocks-post-meta","style":{"spacing":{"blockGap":"var:preset|spacing|30"},"elements":{"link":{"color":{"text":"var:preset|color|contrast-3"},"typography":{"textDecoration":"none"},":hover":{"color":{"text":"var:preset|color|accent-1"},"typography":{"textDecoration":"underline"}}}},"typography":{"fontStyle":"normal","fontWeight":"500"}},"textColor":"contrast-3","fontSize":"small","fontFamily":"accent","layout":{"type":"flex","justifyContent":"space-between"}} -->
		<div class="wp-block-group lovecraft-blocks-post-meta has-contrast-3-color has-text-color has-link-color has-small-font-size has-accent-font-family" style="font-style:normal;font-weight:500">
			<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"lovecraft-blocks/post-byline","args":{"showAuthor":false}}},"name":"<?php echo esc_attr_x( 'Post date', 'Block name in the editor', 'lovecraft-blocks' ); ?>"}} -->
			<p></p>
			<!-- /wp:paragraph -->

			<!-- wp:post-comments-link {"className":"is-style-lovecraft-blocks-comments-link-button"} /-->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
