<?php
/**
 * Title: Header with centered title
 * Slug: lovecraft-blocks/header-centered
 * Categories: lovecraft-blocks, header
 * Block Types: core/template-part/header
 * Description: The site title and tagline centered on a white background, with the menu below. The menu sticks to the top of the screen on scroll. On phones, the menu button, the site title and the search button share one row.
 *
 * @package Lovecraft_Blocks
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Site title and tagline', 'Block name in the editor', 'lovecraft-blocks' ); ?>","blockVisibility":{"viewport":{"mobile":false}}},"align":"full","style":{"shadow":"0 1px 0 var(--wp--preset--color--base)","spacing":{"padding":{"top":"var:preset|spacing|70","right":"var:preset|spacing|content-margin","bottom":"var:preset|spacing|50","left":"var:preset|spacing|content-margin"},"margin":{"top":"0","bottom":"0"},"blockGap":"var:preset|spacing|30"}},"backgroundColor":"base","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-base-background-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--content-margin);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--content-margin);box-shadow:0 1px 0 var(--wp--preset--color--base)">
	<!-- wp:site-title {"textAlign":"center","style":{"elements":{"link":{"color":{"text":"var:preset|color|contrast"},":hover":{"color":{"text":"var:preset|color|accent-1"}}}}},"fontSize":"heading-1"} /-->

	<!-- wp:site-tagline {"style":{"typography":{"fontWeight":"400"}},"textColor":"contrast-3","fontSize":"heading-4"} /-->
</div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Header bar', 'Block name in the editor', 'lovecraft-blocks' ); ?>"},"align":"full","className":"lovecraft-blocks-header-bar","style":{"shadow":"var:preset|shadow|soft","spacing":{"padding":{"top":"var:preset|spacing|40","right":"var:preset|spacing|content-margin","bottom":"var:preset|spacing|40","left":"var:preset|spacing|content-margin"},"margin":{"top":"0","bottom":"0"}},"@mobile":{"shadow":"none","position":{"type":""},"spacing":{"padding":{"top":"0","right":"var:preset|spacing|20","bottom":"0","left":"var:preset|spacing|20"}}},"elements":{"link":{"color":{"text":"var:preset|color|contrast"},":hover":{"color":{"text":"var:preset|color|accent-1"}}}},"position":{"type":"sticky","top":"0px"}},"backgroundColor":"base","textColor":"contrast","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull lovecraft-blocks-header-bar has-contrast-color has-base-background-color has-text-color has-background has-link-color" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--content-margin);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--content-margin);box-shadow:var(--wp--preset--shadow--soft)">
	<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":{"top":"0","left":"var:preset|spacing|50"}},"@mobile":{"layout":{"flexWrap":"nowrap","justifyContent":"space-between"},"spacing":{"padding":{"top":"var:preset|spacing|10","right":"var:preset|spacing|body-margin","bottom":"var:preset|spacing|10","left":"var:preset|spacing|body-margin"}}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"center"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:navigation {"icon":"menu","overlayBackgroundColor":"base","overlayTextColor":"contrast","className":"is-style-lovecraft-blocks-navigation-slash-separator","style":{"spacing":{"margin":{"top":"0"},"blockGap":"0"},"layout":{"selfStretch":"fit","flexSize":null}},"layout":{"type":"flex","orientation":"horizontal","justifyContent":"center"}} /-->

		<!-- wp:site-title {"textAlign":"center","metadata":{"blockVisibility":{"viewport":{"tablet":false,"desktop":false}}},"style":{"spacing":{"padding":{"top":"var:preset|spacing|20","bottom":"var:preset|spacing|20"}},"elements":{"link":{"color":{"text":"var:preset|color|contrast"},":hover":{"color":{"text":"var:preset|color|accent-1"}}}}}} /-->

		<!-- wp:search {"label":"<?php echo esc_attr_x( 'Search', 'Search form label', 'lovecraft-blocks' ); ?>","showLabel":false,"placeholder":"<?php echo esc_attr_x( 'Search…', 'Search form placeholder', 'lovecraft-blocks' ); ?>","buttonText":"<?php echo esc_attr_x( 'Search', 'Search button text', 'lovecraft-blocks' ); ?>","buttonPosition":"button-only","buttonUseIcon":true,"isSearchFieldHidden":true,"metadata":{"blockVisibility":{"viewport":{"tablet":false,"desktop":false}}},"className":"is-style-lovecraft-blocks-search-navigation-bar"} /-->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
