<?php
/**
 * Title: Simple footer
 * Slug: lovecraft-blocks/footer-simple
 * Categories: lovecraft-blocks, footer
 * Block Types: core/template-part/footer
 * Description: The credit line on the page background, below a thin line, to match the Simple header.
 *
 * @package Lovecraft_Blocks
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Footer', 'Block name in the editor', 'lovecraft-blocks' ); ?>"},"align":"full","style":{"@mobile":{"spacing":{"padding":{"right":"var:preset|spacing|20","left":"var:preset|spacing|20"}}},"spacing":{"padding":{"top":"var:preset|spacing|60","right":"var:preset|spacing|content-margin","bottom":"var:preset|spacing|60","left":"var:preset|spacing|content-margin"},"margin":{"top":"0","bottom":"0"}},"border":{"top":{"color":"var:preset|color|contrast-5","width":"1px","style":"solid"}}},"fontFamily":"accent","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-accent-font-family" style="border-top-color:var(--wp--preset--color--contrast-5);border-top-style:solid;border-top-width:1px;margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--content-margin);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--content-margin)">
	<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Credits', 'Block name in the editor', 'lovecraft-blocks' ); ?>"},"align":"wide","style":{"@mobile":{"spacing":{"padding":{"right":"var:preset|spacing|body-margin","left":"var:preset|spacing|body-margin"}}},"spacing":{"margin":{"top":"0"}},"elements":{"link":{"color":{"text":"var:preset|color|contrast-3"},"typography":{"textDecoration":"none"},":hover":{"color":{"text":"var:preset|color|accent-1"},"typography":{"textDecoration":"underline"}}}},"typography":{"fontWeight":"500"}},"textColor":"contrast-3","fontSize":"small","fontFamily":"accent","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
	<div class="wp-block-group alignwide has-contrast-3-color has-text-color has-link-color has-small-font-size has-accent-font-family" style="margin-top:0;font-weight:500">

		<!-- wp:group {"style":{"spacing":{"blockGap":"0.3em"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
		<div class="wp-block-group">
			<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"lovecraft-blocks/copyright"}},"name":"<?php echo esc_attr_x( 'Copyright', 'Block name in the editor', 'lovecraft-blocks' ); ?>"}} -->
			<p><?php echo esc_html( lovecraft_blocks_get_copyright() ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:site-title {"level":0,"style":{"elements":{"link":{"color":{"text":"var:preset|color|contrast-3"},":hover":{"color":{"text":"var:preset|color|accent-1"}}}},"typography":{"fontFamily":"inherit","fontSize":"inherit","fontWeight":"inherit","letterSpacing":"inherit","lineHeight":"inherit","textTransform":"inherit"}}} /-->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
		<div class="wp-block-group">
			<!-- wp:paragraph {"metadata":{"blockVisibility":{"viewport":{"mobile":false}}}} -->
			<p><?php /* translators: %s: Link to the theme author's website. */ printf( esc_html__( 'Theme by %s', 'lovecraft-blocks' ), '<a href="https://andersnoren.se">Anders Norén</a>' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:icon {"icon":"lovecraft-blocks/slash","textColor":"contrast-4","style":{"dimensions":{"width":"0.5em"}},"metadata":{"blockVisibility":{"viewport":{"mobile":false}}}} /-->

			<!-- wp:paragraph {"className":"lovecraft-blocks-to-top"} -->
			<p class="lovecraft-blocks-to-top"><a href="#" title="<?php echo esc_attr__( 'To the top', 'lovecraft-blocks' ); ?>"><?php echo esc_html__( 'Up', 'lovecraft-blocks' ); ?></a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
