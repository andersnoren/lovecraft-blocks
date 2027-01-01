<?php
/**
 * Title: Simple header
 * Slug: lovecraft-blocks/header-simple
 * Categories: lovecraft-blocks, header
 * Block Types: core/template-part/header
 * Description: A white card on top of the header image, with the site title to the left and the menu to the right. It sticks to the top of the screen on scroll. On phones, a menu button replaces the menu.
 *
 * @package Lovecraft_Blocks
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Header card', 'Block name in the editor', 'lovecraft-blocks' ); ?>"},"align":"full","className":"lovecraft-blocks-header-card","style":{"spacing":{"padding":{"right":"var:preset|spacing|content-margin","left":"var:preset|spacing|content-margin"},"margin":{"top":"0","bottom":"0"}},"@mobile":{"position":{"type":""},"spacing":{"padding":{"right":"var:preset|spacing|20","left":"var:preset|spacing|20"}}},"position":{"type":"sticky","top":"0px"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull lovecraft-blocks-header-card" style="margin-top:0;margin-bottom:0;padding-right:var(--wp--preset--spacing--content-margin);padding-left:var(--wp--preset--spacing--content-margin)">
	<!-- wp:group {"align":"wide","style":{"shadow":"var:preset|shadow|soft","border":{"radius":"var:preset|border-radius|large"},"spacing":{"blockGap":{"top":"0","left":"var:preset|spacing|50"},"margin":{"top":"24px","bottom":"24px"},"padding":{"top":"var:preset|spacing|40","right":"var:preset|spacing|body-margin","bottom":"var:preset|spacing|40","left":"var:preset|spacing|body-margin"}},"@mobile":{"shadow":"none","layout":{"flexWrap":"nowrap","justifyContent":"space-between"},"spacing":{"margin":{"top":"var:preset|spacing|20","bottom":"var:preset|spacing|40"},"padding":{"top":"var:preset|spacing|10","bottom":"var:preset|spacing|10"}}},"elements":{"link":{"color":{"text":"var:preset|color|contrast"},":hover":{"color":{"text":"var:preset|color|accent-1"}}}}},"backgroundColor":"base","textColor":"contrast","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
	<div class="wp-block-group alignwide has-contrast-color has-base-background-color has-text-color has-background has-link-color" style="border-radius:var(--wp--preset--border-radius--large);margin-top:24px;margin-bottom:24px;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--body-margin);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--body-margin);box-shadow:var(--wp--preset--shadow--soft)">
		<!-- wp:site-title {"style":{"spacing":{"padding":{"top":"var:preset|spacing|20","bottom":"var:preset|spacing|20"}},"elements":{"link":{"color":{"text":"var:preset|color|contrast"},":hover":{"color":{"text":"var:preset|color|accent-1"}}}}},"fontSize":"heading-3"} /-->

		<!-- wp:navigation {"icon":"menu","overlayBackgroundColor":"base","overlayTextColor":"contrast","className":"is-style-lovecraft-blocks-navigation-slash-separator","style":{"spacing":{"margin":{"top":"0"},"blockGap":"0"},"layout":{"selfStretch":"fit","flexSize":null}},"layout":{"type":"flex","orientation":"horizontal","justifyContent":"center"}} /-->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
