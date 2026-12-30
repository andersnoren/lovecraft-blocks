<?php
/**
 * Title: Post meta
 * Slug: lovecraft-blocks/hidden-post-meta
 * Inserter: no
 *
 * @package Lovecraft_Blocks
 */

?>
<!-- wp:group {"className":"lovecraft-blocks-post-meta","style":{"border":{"top":{"color":"var:preset|color|contrast-5","style":"solid","width":"1px"}},"spacing":{"blockGap":"var:preset|spacing|30","margin":{"top":"var:preset|spacing|50"},"padding":{"top":"var:preset|spacing|50"}},"@mobile":{"spacing":{"padding":{"top":"var:preset|spacing|40"}}},"elements":{"link":{"color":{"text":"var:preset|color|contrast-3"},"typography":{"textDecoration":"none"},":hover":{"color":{"text":"var:preset|color|accent-1"},"typography":{"textDecoration":"underline"}}}},"typography":{"fontStyle":"normal","fontWeight":"500"}},"textColor":"contrast-3","fontSize":"small","fontFamily":"accent","layout":{"type":"flex","justifyContent":"space-between"}} -->
<div class="wp-block-group lovecraft-blocks-post-meta has-contrast-3-color has-text-color has-link-color has-small-font-size has-accent-font-family" style="border-top-color:var(--wp--preset--color--contrast-5);border-top-style:solid;border-top-width:1px;margin-top:var(--wp--preset--spacing--50);padding-top:var(--wp--preset--spacing--50);font-style:normal;font-weight:500">
	<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Author and date', 'Block name in the editor', 'lovecraft-blocks' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex"}} -->
	<div class="wp-block-group">
		<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Featured label (only on sticky posts)', 'Block name in the editor', 'lovecraft-blocks' ); ?>"},"className":"lovecraft-blocks-meta-featured","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
		<div class="wp-block-group lovecraft-blocks-meta-featured">
			<!-- wp:group {"style":{"spacing":{"blockGap":"0.5em"}},"textColor":"accent-1","layout":{"type":"flex","flexWrap":"nowrap"}} -->
			<div class="wp-block-group has-accent-1-color has-text-color">
				<!-- wp:icon {"icon":"lovecraft-blocks/bookmark","style":{"dimensions":{"width":"0.75em"}}} /-->

				<!-- wp:paragraph -->
				<p><?php echo esc_html_x( 'Featured', 'Label on sticky posts', 'lovecraft-blocks' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->

			<!-- wp:icon {"icon":"lovecraft-blocks/slash","textColor":"contrast-4","style":{"dimensions":{"width":"0.5em"}}} /-->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Author', 'Block name in the editor', 'lovecraft-blocks' ); ?>","blockVisibility":{"viewport":{"mobile":false}}},"style":{"spacing":{"blockGap":"0.3em"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
		<div class="wp-block-group">
			<!-- wp:paragraph {"textColor":"contrast-2"} -->
			<p class="has-contrast-2-color has-text-color"><?php echo esc_html_x( 'By', 'Before the name of the post author', 'lovecraft-blocks' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:post-author-name {"isLink":true,"style":{"elements":{"link":{"color":{"text":"var:preset|color|contrast-2"},":hover":{"color":{"text":"var:preset|color|accent-1"}}}}}} /-->
		</div>
		<!-- /wp:group -->

		<!-- wp:icon {"icon":"lovecraft-blocks/slash","textColor":"contrast-4","style":{"dimensions":{"width":"0.5em"}},"metadata":{"blockVisibility":{"viewport":{"mobile":false}}}} /-->

		<!-- wp:post-date {"isLink":true} /-->
	</div>
	<!-- /wp:group -->

	<!-- wp:post-comments-link {"className":"is-style-lovecraft-blocks-comments-link-count"} /-->
</div>
<!-- /wp:group -->
