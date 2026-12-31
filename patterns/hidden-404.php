<?php
/**
 * Title: 404
 * Slug: lovecraft-blocks/hidden-404
 * Inserter: no
 *
 * @package Lovecraft_Blocks
 */

?>

<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( '404', 'Block name in the editor', 'lovecraft-blocks' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
	<!-- wp:paragraph {"style":{"typography":{"fontWeight":"500"}},"textColor":"contrast-4","fontSize":"small","fontFamily":"accent"} -->
	<p class="has-contrast-4-color has-text-color has-accent-font-family has-small-font-size" style="font-weight:500"><?php echo esc_html_x( 'Error 404', 'Label above the heading for a page that is not found', 'lovecraft-blocks' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"level":1,"style":{"spacing":{"margin":{"top":"var:preset|spacing|10","bottom":"0"}}}} -->
	<h1 class="wp-block-heading" style="margin-top:var(--wp--preset--spacing--10);margin-bottom:0"><?php /* translators: A play on “The Colour Out of Space” by H. P. Lovecraft. It doesn’t have to be translated literally. */ echo esc_html_x( 'The Page Out of Space', 'Heading for a page that is not found', 'lovecraft-blocks' ); ?></h1>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"textColor":"contrast-4","fontSize":"medium"} -->
	<p class="has-contrast-4-color has-text-color has-medium-font-size"><?php echo esc_html_x( 'You’ve found a page that was never meant to be found. It may have been moved or deleted, or perhaps it never existed at all. Try searching for something less unspeakable.', 'Message explaining that a page could not be found', 'lovecraft-blocks' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:search {"label":"<?php echo esc_attr_x( 'Search', 'Search form label', 'lovecraft-blocks' ); ?>","showLabel":false,"placeholder":"<?php echo esc_attr_x( 'Search…', 'Search form placeholder', 'lovecraft-blocks' ); ?>","width":400,"widthUnit":"px","buttonText":"<?php echo esc_attr_x( 'Search', 'Search button text', 'lovecraft-blocks' ); ?>","buttonPosition":"button-inside","buttonUseIcon":true,"style":{"spacing":{"margin":{"top":"var:preset|spacing|60"}}}} /-->
</div>
<!-- /wp:group -->
