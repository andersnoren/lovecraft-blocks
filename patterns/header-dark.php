<?php
/**
 * Title: Dark header
 * Slug: lovecraft-blocks/header-dark
 * Categories: lovecraft-blocks, header
 * Block Types: core/template-part/header
 * Description: The site title and tagline centered on a dark background, with the menu centered below. On phones, the menu button, the site title and the search button share one row.
 *
 * @package Lovecraft_Blocks
 */

?>
<!-- wp:group {"metadata":{"blockVisibility":{"viewport":{"mobile":false}}},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|50","right":"var:preset|spacing|50"},"margin":{"top":"0","bottom":"0"},"blockGap":"var:preset|spacing|20"}},"backgroundColor":"contrast","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-contrast-background-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--50)"><!-- wp:site-title {"textAlign":"center","style":{"typography":{"fontSize":"36px"},"elements":{"link":{"color":{"text":"var:preset|color|base"},":hover":{"color":{"text":"var:preset|color|accent-2"}}}}}} /-->

<!-- wp:site-tagline {"textColor":"contrast-4"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","style":{"spacing":{"margin":{"top":"0","bottom":"0"}},"position":{"type":"sticky","top":"0px"},"@mobile":{"position":{"type":""},"border":{"top":{"width":"0px"}}},"border":{"top":{"color":"var:preset|color|contrast-2","width":"1px","style":"solid"},"bottom":{"color":"var:preset|color|contrast-2","width":"1px","style":"solid"}},"elements":{"link":{"color":{"text":"var:preset|color|base"},":hover":{"color":{"text":"var:preset|color|accent-2"}}}}},"backgroundColor":"contrast","textColor":"base","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignwide has-base-color has-contrast-background-color has-text-color has-background has-link-color" style="border-top-color:var(--wp--preset--color--contrast-2);border-top-style:solid;border-top-width:1px;border-bottom-color:var(--wp--preset--color--contrast-2);border-bottom-style:solid;border-bottom-width:1px;margin-top:0;margin-bottom:0">
	<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|50"},"@mobile":{"layout":{"justifyContent":"space-between"}}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"center"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:navigation {"icon":"menu","overlayBackgroundColor":"contrast-2","overlayTextColor":"base","align":"wide","className":"is-style-lovecraft-blocks-navigation-slash-separator","style":{"spacing":{"margin":{"top":"0"},"blockGap":"0"},"layout":{"selfStretch":"fit","flexSize":null}},"layout":{"type":"flex","orientation":"horizontal","justifyContent":"center"}} /-->

		<!-- wp:site-title {"textAlign":"center","metadata":{"blockVisibility":{"viewport":{"tablet":false,"desktop":false}}},"style":{"spacing":{"padding":{"top":"var:preset|spacing|20","bottom":"var:preset|spacing|20"}},"elements":{"link":{"color":{"text":"var:preset|color|base"},":hover":{"color":{"text":"var:preset|color|accent-2"}}}}},"fontSize":"xx-large"} /-->

		<!-- wp:search {"label":"<?php echo esc_attr_x( 'Search', 'Search form label', 'lovecraft-blocks' ); ?>","showLabel":false,"placeholder":"<?php echo esc_attr_x( 'Search…', 'Search form placeholder', 'lovecraft-blocks' ); ?>","buttonText":"<?php echo esc_attr_x( 'Search', 'Search button text', 'lovecraft-blocks' ); ?>","buttonPosition":"button-only","buttonUseIcon":true,"isSearchFieldHidden":true,"metadata":{"blockVisibility":{"viewport":{"tablet":false,"desktop":false}}},"className":"is-style-lovecraft-blocks-search-navigation-bar"} /-->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
