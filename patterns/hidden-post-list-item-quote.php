<?php
/**
 * Title: Post list item: Quote
 * Slug: lovecraft-blocks/hidden-post-list-item-quote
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

		<!-- wp:icon {"icon":"lovecraft-blocks/quote","align":"center","style":{"dimensions":{"width":"32px"},"spacing":{"margin":{"top":"0"}}}} /-->

		<!-- wp:post-content {"align":"full","style":{"css":"text-align: center; & > blockquote { background: none; font-size: var(--wp--preset--font-size--x-large); letter-spacing: -0.015em; line-height: 1.35; padding: 0; } & > blockquote p { font-style: italic; margin: 0; } & > blockquote p + p { margin-top: 0.5em; } & > blockquote cite { display: block; margin-top: var(--wp--preset--spacing--40); }"},"layout":{"type":"constrained"}} /-->

		<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Post meta', 'Block name in the editor', 'lovecraft-blocks' ); ?>"},"className":"lovecraft-blocks-post-meta","style":{"spacing":{"blockGap":"var:preset|spacing|30","margin":{"top":"var:preset|spacing|60"}},"elements":{"link":{"color":{"text":"var:preset|color|contrast-3"},"typography":{"textDecoration":"none"},":hover":{"color":{"text":"var:preset|color|accent-1"},"typography":{"textDecoration":"underline"}}}},"typography":{"fontStyle":"normal","fontWeight":"500"}},"textColor":"contrast-3","fontSize":"small","fontFamily":"accent","layout":{"type":"flex","justifyContent":"center"}} -->
		<div class="wp-block-group lovecraft-blocks-post-meta has-contrast-3-color has-text-color has-link-color has-small-font-size has-accent-font-family" style="margin-top:var(--wp--preset--spacing--60);font-style:normal;font-weight:500">
			<!-- wp:post-date {"isLink":true} /-->

			<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Comments link', 'Block name in the editor', 'lovecraft-blocks' ); ?>"},"className":"lovecraft-blocks-meta-comments","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
			<div class="wp-block-group lovecraft-blocks-meta-comments">
				<!-- wp:icon {"icon":"lovecraft-blocks/slash","textColor":"contrast-4","style":{"dimensions":{"width":"0.5em"}}} /-->

				<!-- wp:post-comments-link {"className":"is-style-lovecraft-blocks-comments-link-count"} /-->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
