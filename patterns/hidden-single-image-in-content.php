<?php
/**
 * Title: Single Posts Image in Content
 * Slug: lovecraft-blocks/hidden-single-image-in-content
 * Template Types: single
 * Description: A single post with the site’s header image at the top, and the whole featured image above the title, like in the list of posts.
 * Inserter: no
 *
 * @package Lovecraft_Blocks
 */

?>
<!-- wp:template-part {"slug":"header","tagName":"header","area":"header"} /-->

<!-- wp:template-part {"slug":"header-image","area":"uncategorized"} /-->

<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"var:preset|spacing|90"},"padding":{"right":"var:preset|spacing|content-margin","left":"var:preset|spacing|content-margin"}},"@mobile":{"spacing":{"padding":{"left":"0","right":"0"}}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:var(--wp--preset--spacing--90);padding-right:var(--wp--preset--spacing--content-margin);padding-left:var(--wp--preset--spacing--content-margin)">
	<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|80","left":"var:preset|spacing|80"},"margin":{"top":"0","bottom":"0"}}}} -->
	<div class="wp-block-columns alignwide" style="margin-top:0;margin-bottom:0"><!-- wp:column {"width":""} -->
		<div class="wp-block-column">
			<!-- wp:group {"tagName":"main","className":"is-style-lovecraft-blocks-card","style":{"color":{"background":"transparent"},"spacing":{"blockGap":"0","margin":{"top":"-96px"}},"@tablet":{"spacing":{"margin":{"top":"-48px"}}},"@mobile":{"color":{"background":"var:preset|color|base"},"spacing":{"margin":{"top":"0"}}}},"layout":{"type":"default"}} -->
			<main class="wp-block-group is-style-lovecraft-blocks-card has-background" style="background-color:transparent;margin-top:-96px">
				<!-- wp:post-featured-image {"style":{"border":{"radius":"0"},"@mobile":{"border":{"radius":"var:preset|border-radius|medium"},"spacing":{"margin":{"top":"var:preset|spacing|body-margin","left":"var:preset|spacing|body-margin","right":"var:preset|spacing|body-margin"}}}}} /-->

				<!-- wp:pattern {"slug":"lovecraft-blocks/hidden-post-card"} /-->
			</main>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"width":"26.25%","style":{"spacing":{"padding":{"top":"60px"}},"@tablet":{"spacing":{"padding":{"top":"0"}}},"@mobile":{"spacing":{"padding":{"top":"0","left":"var:preset|spacing|body-margin","right":"var:preset|spacing|body-margin"}}}}} -->
		<div class="wp-block-column" style="padding-top:60px;flex-basis:26.25%">
			<!-- wp:template-part {"slug":"sidebar","area":"uncategorized"} /--></div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->

	<!-- wp:pattern {"slug":"lovecraft-blocks/hidden-keep-reading"} /-->
</div>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer","tagName":"footer","area":"footer"} /-->
