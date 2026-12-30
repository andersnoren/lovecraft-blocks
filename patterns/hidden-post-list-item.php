<?php
/**
 * Title: Post list item
 * Slug: lovecraft-blocks/hidden-post-list-item
 * Inserter: no
 *
 * @package Lovecraft_Blocks
 */

?>
<!-- wp:group {"className":"is-style-lovecraft-blocks-card","style":{"color":{"background":"transparent"},"@mobile":{"color":{"background":"var:preset|color|base"}},"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-lovecraft-blocks-card has-background" style="background-color:transparent">
	<!-- wp:post-featured-image {"isLink":true,"className":"is-style-lovecraft-blocks-featured-image-zoom","style":{"border":{"radius":"0"},"@mobile":{"spacing":{"margin":{"top":"var:preset|spacing|body-margin","left":"var:preset|spacing|body-margin","right":"var:preset|spacing|body-margin"}}}}} /-->

	<!-- wp:group {"align":"full","style":{"spacing":{"blockGap":"var:preset|spacing|70","padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}},"@mobile":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|70"}}}},"backgroundColor":"base","layout":{"type":"constrained"}} -->
	<div class="wp-block-group alignfull has-base-background-color has-background" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
		<!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
		<div class="wp-block-group">
			<!-- wp:pattern {"slug":"lovecraft-blocks/hidden-post-labels"} /-->

			<!-- wp:post-title {"isLink":true,"fontSize":"heading-1"} /-->

			<!-- wp:template-part {"slug":"post-meta"} /-->
		</div>
		<!-- /wp:group -->

		<!-- wp:post-content {"align":"full","layout":{"type":"constrained"}} /-->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
