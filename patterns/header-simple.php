<?php
/**
 * Title: Simple header
 * Slug: lovecraft-blocks/header-simple
 * Categories: lovecraft-blocks, header
 * Block Types: core/template-part/header
 * Description: A white bar with the site title and tagline to the left and the menu to the right, as wide as the header image below it. On phones, the menu button, the site title and the search button share the row.
 *
 * @package Lovecraft_Blocks
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"right":"var:preset|spacing|page-frame","left":"var:preset|spacing|page-frame"}},"position":{"type":"sticky","top":"0px"},"@mobile":{"position":{"type":""},"spacing":{"padding":{"right":"0","left":"0"}}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-right:var(--wp--preset--spacing--page-frame);padding-left:var(--wp--preset--spacing--page-frame)">
	<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Header bar', 'Block name in the editor', 'lovecraft-blocks' ); ?>"},"className":"lovecraft-blocks-header-bar","style":{"spacing":{"padding":{"top":"var:preset|spacing|20","right":"var:preset|spacing|body-margin","bottom":"var:preset|spacing|20","left":"var:preset|spacing|body-margin"}},"@mobile":{"spacing":{"padding":{"top":"0","bottom":"0"}},"border":{"radius":"0"}},"border":{"radius":{"bottomLeft":"var:preset|border-radius|large","bottomRight":"var:preset|border-radius|large"}},"elements":{"link":{"color":{"text":"var:preset|color|contrast"},":hover":{"color":{"text":"var:preset|color|accent-1"}}}}},"backgroundColor":"base","textColor":"contrast","layout":{"type":"constrained"}} -->
	<div class="wp-block-group lovecraft-blocks-header-bar has-contrast-color has-base-background-color has-text-color has-background has-link-color" style="border-bottom-left-radius:var(--wp--preset--border-radius--large);border-bottom-right-radius:var(--wp--preset--border-radius--large);padding-top:var(--wp--preset--spacing--20);padding-right:var(--wp--preset--spacing--body-margin);padding-bottom:var(--wp--preset--spacing--20);padding-left:var(--wp--preset--spacing--body-margin)">
		<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":{"top":"0","left":"var:preset|spacing|50"}},"@tablet":{"layout":{"justifyContent":"center"}},"@mobile":{"layout":{"flexWrap":"nowrap","justifyContent":"space-between"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
		<div class="wp-block-group alignwide">
			<!-- wp:group {"metadata":{"blockVisibility":{"viewport":{"mobile":false}}},"style":{"spacing":{"blockGap":"var:preset|spacing|40"},"css":"align-items: baseline;"},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
			<div class="wp-block-group has-custom-css">
				<!-- wp:site-title {"style":{"elements":{"link":{"color":{"text":"var:preset|color|contrast"},":hover":{"color":{"text":"var:preset|color|accent-1"}}}}},"fontSize":"x-large"} /-->

				<!-- wp:site-tagline {"className":"lovecraft-blocks-header-tagline","textColor":"contrast-3","fontSize":"small"} /-->
			</div>
			<!-- /wp:group -->

			<!-- wp:navigation {"icon":"menu","overlayBackgroundColor":"contrast-2","overlayTextColor":"base","className":"is-style-lovecraft-blocks-navigation-slash-separator","style":{"spacing":{"margin":{"top":"0"},"blockGap":"0"},"layout":{"selfStretch":"fit","flexSize":null}},"layout":{"type":"flex","orientation":"horizontal","justifyContent":"center"}} /-->

			<!-- wp:site-title {"textAlign":"center","metadata":{"blockVisibility":{"viewport":{"tablet":false,"desktop":false}}},"style":{"spacing":{"padding":{"top":"var:preset|spacing|20","bottom":"var:preset|spacing|20"}},"elements":{"link":{"color":{"text":"var:preset|color|contrast"},":hover":{"color":{"text":"var:preset|color|accent-1"}}}}},"fontSize":"xx-large"} /-->

			<!-- wp:search {"label":"<?php echo esc_attr_x( 'Search', 'Search form label', 'lovecraft-blocks' ); ?>","showLabel":false,"placeholder":"<?php echo esc_attr_x( 'Search…', 'Search form placeholder', 'lovecraft-blocks' ); ?>","buttonText":"<?php echo esc_attr_x( 'Search', 'Search button text', 'lovecraft-blocks' ); ?>","buttonPosition":"button-only","buttonUseIcon":true,"isSearchFieldHidden":true,"metadata":{"blockVisibility":{"viewport":{"tablet":false,"desktop":false}}},"className":"is-style-lovecraft-blocks-search-navigation-bar"} /-->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
