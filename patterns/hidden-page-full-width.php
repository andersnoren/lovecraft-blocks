<?php
/**
 * Title: Pages Full Width
 * Slug: lovecraft-blocks/hidden-page-full-width
 * Template Types: page
 * Description: A page without the sidebar, with the title and content almost as wide as the card.
 * Inserter: no
 *
 * @package Lovecraft_Blocks
 */

?>
<!-- wp:template-part {"slug":"header","tagName":"header","area":"header"} /-->

<!-- wp:template-part {"slug":"post-header-image","area":"post-header-image"} /-->

<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"var:preset|spacing|90"},"padding":{"right":"var:preset|spacing|content-margin","left":"var:preset|spacing|content-margin"}},"@mobile":{"spacing":{"padding":{"left":"var:preset|spacing|20","right":"var:preset|spacing|20"}}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:var(--wp--preset--spacing--90);padding-right:var(--wp--preset--spacing--content-margin);padding-left:var(--wp--preset--spacing--content-margin)">
	<!-- wp:group {"tagName":"main","align":"wide","className":"is-style-lovecraft-blocks-card","style":{"spacing":{"blockGap":"0","margin":{"top":"-96px"}},"@tablet":{"spacing":{"margin":{"top":"-48px"}}},"@mobile":{"spacing":{"margin":{"top":"var:preset|spacing|20"}}}},"layout":{"type":"default"}} -->
	<main class="wp-block-group alignwide is-style-lovecraft-blocks-card" style="margin-top:-96px">
		<!-- wp:group {"align":"full","style":{"spacing":{"blockGap":"var:preset|spacing|80","padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}},"@mobile":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}}},"layout":{"type":"constrained","contentSize":"960px","wideSize":"1280px"}} -->
		<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
			<!-- wp:post-title {"level":1} /-->

			<!-- wp:post-content {"align":"full","layout":{"type":"constrained","contentSize":"960px","wideSize":"1280px"}} /-->
		</div>
		<!-- /wp:group -->
	</main>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer","tagName":"footer","area":"footer"} /-->
