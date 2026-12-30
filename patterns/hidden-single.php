<?php
/**
 * Title: Single Posts
 * Slug: lovecraft-blocks/hidden-single
 * Template Types: single
 * Description: A single post with the sidebar beside it.
 * Inserter: no
 *
 * @package Lovecraft_Blocks
 */

?>
<!-- wp:template-part {"slug":"header","tagName":"header","area":"header"} /-->

<!-- wp:group {"metadata":{"name":"Header image and content"},"align":"full","className":"lovecraft-blocks-overlap","style":{"spacing":{"blockGap":"0","margin":{"top":"0","bottom":"var:preset|spacing|90"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignfull lovecraft-blocks-overlap" style="margin-top:0;margin-bottom:var(--wp--preset--spacing--90)">
<!-- wp:template-part {"slug":"post-header-image","area":"post-header-image"} /-->

<!-- wp:group {"align":"full","style":{"@mobile":{"spacing":{"padding":{"left":"0","right":"0"}}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull">
	<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|80","left":"5%"},"margin":{"top":"0","bottom":"0"}}}} -->
	<div class="wp-block-columns alignwide" style="margin-top:0;margin-bottom:0"><!-- wp:column {"width":""} -->
		<div class="wp-block-column">
			<!-- wp:group {"tagName":"main","className":"is-style-lovecraft-blocks-card","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","right":"7.5%","bottom":"var:preset|spacing|80","left":"7.5%"}}},"layout":{"type":"default"}} -->
			<main class="wp-block-group is-style-lovecraft-blocks-card" style="padding-top:var(--wp--preset--spacing--80);padding-right:7.5%;padding-bottom:var(--wp--preset--spacing--80);padding-left:7.5%">

			<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|80"}},"layout":{"type":"constrained"}} -->
			<div class="wp-block-group">
				<!-- wp:pattern {"slug":"lovecraft-blocks/hidden-post-header"} /-->

				<!-- wp:post-content /-->
			</div>
			<!-- /wp:group -->

			<!-- wp:pattern {"slug":"lovecraft-blocks/hidden-post-footer"} /-->

			</main>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"width":"26.25%","style":{"spacing":{"padding":{"top":"calc(var(--lovecraft-blocks-overlap) + var(--wp--preset--spacing--80))"}},"@tablet":{"spacing":{"padding":{"top":"0"}}},"@mobile":{"spacing":{"padding":{"top":"0","left":"var:preset|spacing|body-margin","right":"var:preset|spacing|body-margin"}}}}} -->
		<div class="wp-block-column" style="padding-top:calc(var(--lovecraft-blocks-overlap) + var(--wp--preset--spacing--80));flex-basis:26.25%">
			<!-- wp:template-part {"slug":"sidebar","area":"uncategorized"} /--></div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->

	<!-- wp:pattern {"slug":"lovecraft-blocks/hidden-keep-reading"} /-->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer","tagName":"footer","area":"footer"} /-->
