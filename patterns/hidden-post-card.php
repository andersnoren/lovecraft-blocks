<?php
/**
 * Title: Post content
 * Slug: lovecraft-blocks/hidden-post-card
 * Inserter: no
 *
 * @package Lovecraft_Blocks
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"blockGap":"var:preset|spacing|80","padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}},"@mobile":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|70"}}}},"backgroundColor":"base","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-base-background-color has-background" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
	<!-- wp:pattern {"slug":"lovecraft-blocks/hidden-post-header"} /-->

	<!-- wp:post-content {"align":"full","layout":{"type":"constrained"}} /-->

	<!-- wp:pattern {"slug":"lovecraft-blocks/hidden-post-footer"} /-->
</div>
<!-- /wp:group -->
