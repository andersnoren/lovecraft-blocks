<?php
/**
 * Title: Dark header
 * Slug: lovecraft-blocks/header-dark
 * Categories: lovecraft-blocks, header
 * Block Types: core/template-part/header
 * Description: A dark bar with the site title to the left and the menu to the right. On phones, the menu button, the site title and the search button share the row.
 *
 * @package Lovecraft_Blocks
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Header bar', 'Block name in the editor', 'lovecraft-blocks' ); ?>"},"align":"full","className":"lovecraft-blocks-header-bar","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","right":"var:preset|spacing|content-margin","bottom":"var:preset|spacing|40","left":"var:preset|spacing|content-margin"},"margin":{"top":"0","bottom":"0"}},"@mobile":{"position":{"type":""},"spacing":{"padding":{"top":"0","right":"var:preset|spacing|20","bottom":"0","left":"var:preset|spacing|20"}}},"elements":{"link":{"color":{"text":"var:preset|color|base"},":hover":{"color":{"text":"var:preset|color|accent-2"}}}},"position":{"type":"sticky","top":"0px"}},"backgroundColor":"contrast","textColor":"base","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull lovecraft-blocks-header-bar has-base-color has-contrast-background-color has-text-color has-background has-link-color" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--content-margin);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--content-margin)">
	<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":{"top":"0","left":"var:preset|spacing|50"}},"@mobile":{"layout":{"flexWrap":"nowrap","justifyContent":"space-between"},"spacing":{"padding":{"right":"var:preset|spacing|body-margin","left":"var:preset|spacing|body-margin"}}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:site-title {"metadata":{"blockVisibility":{"viewport":{"mobile":false}}},"style":{"spacing":{"padding":{"top":"var:preset|spacing|20","bottom":"var:preset|spacing|20"}},"elements":{"link":{"color":{"text":"var:preset|color|base"},":hover":{"color":{"text":"var:preset|color|accent-2"}}}}}} /-->

		<!-- wp:navigation {"icon":"menu","overlayBackgroundColor":"contrast-2","overlayTextColor":"base","className":"is-style-lovecraft-blocks-navigation-slash-separator","style":{"spacing":{"margin":{"top":"0"},"blockGap":"0"},"layout":{"selfStretch":"fit","flexSize":null}},"layout":{"type":"flex","orientation":"horizontal","justifyContent":"center"}} /-->

		<!-- wp:site-title {"textAlign":"center","metadata":{"blockVisibility":{"viewport":{"tablet":false,"desktop":false}}},"style":{"spacing":{"padding":{"top":"var:preset|spacing|20","bottom":"var:preset|spacing|20"}},"elements":{"link":{"color":{"text":"var:preset|color|base"},":hover":{"color":{"text":"var:preset|color|accent-2"}}}}}} /-->

		<!-- wp:search {"label":"<?php echo esc_attr_x( 'Search', 'Search form label', 'lovecraft-blocks' ); ?>","showLabel":false,"placeholder":"<?php echo esc_attr_x( 'Search…', 'Search form placeholder', 'lovecraft-blocks' ); ?>","buttonText":"<?php echo esc_attr_x( 'Search', 'Search button text', 'lovecraft-blocks' ); ?>","buttonPosition":"button-only","buttonUseIcon":true,"isSearchFieldHidden":true,"metadata":{"blockVisibility":{"viewport":{"tablet":false,"desktop":false}}},"className":"is-style-lovecraft-blocks-search-navigation-bar"} /-->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
