<?php
/**
 * Title: Credits
 * Slug: lovecraft-blocks/hidden-credits
 * Inserter: no
 *
 * @package Lovecraft_Blocks
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Credits', 'Block name in the editor', 'lovecraft-blocks' ); ?>"},"align":"wide","style":{"@mobile":{"spacing":{"padding":{"right":"var:preset|spacing|body-margin","left":"var:preset|spacing|body-margin"}}},"spacing":{"margin":{"top":"0"}},"elements":{"link":{"color":{"text":"var:preset|color|contrast-4"},"typography":{"textDecoration":"none"},":hover":{"color":{"text":"var:preset|color|base"},"typography":{"textDecoration":"underline"}}}},"typography":{"fontWeight":"500"}},"textColor":"contrast-4","fontSize":"small","fontFamily":"accent","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide has-contrast-4-color has-text-color has-link-color has-small-font-size has-accent-font-family" style="margin-top:0;font-weight:500">

	<!-- wp:group {"style":{"spacing":{"blockGap":"0.3em"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
	<div class="wp-block-group">
		<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"lovecraft-blocks/copyright"}},"name":"<?php echo esc_attr_x( 'Copyright', 'Block name in the editor', 'lovecraft-blocks' ); ?>"}} -->
		<p><?php echo esc_html( lovecraft_blocks_get_copyright() ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:site-title {"level":0,"style":{"elements":{"link":{"color":{"text":"var:preset|color|contrast-4"},":hover":{"color":{"text":"var:preset|color|base"}}}},"typography":{"fontFamily":"inherit","fontSize":"inherit","fontWeight":"inherit","letterSpacing":"inherit","lineHeight":"inherit","textTransform":"inherit"}}} /-->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
	<div class="wp-block-group">
		<!-- wp:paragraph {"metadata":{"blockVisibility":{"viewport":{"mobile":false}}}} -->
		<p><?php /* translators: %s: Link to the theme author's website. */ printf( esc_html__( 'Theme by %s', 'lovecraft-blocks' ), '<a href="https://andersnoren.se">Anders Norén</a>' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:icon {"icon":"lovecraft-blocks/slash","textColor":"contrast-3","style":{"dimensions":{"width":"0.5em"}},"metadata":{"blockVisibility":{"viewport":{"mobile":false}}}} /-->

		<!-- wp:paragraph {"className":"lovecraft-blocks-to-top"} -->
		<p class="lovecraft-blocks-to-top"><a href="#" title="<?php echo esc_attr__( 'To the top', 'lovecraft-blocks' ); ?>"><?php echo esc_html__( 'Up', 'lovecraft-blocks' ); ?></a></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

</div>
<!-- /wp:group -->
