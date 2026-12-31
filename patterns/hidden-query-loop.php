<?php
/**
 * Title: Query loop
 * Slug: lovecraft-blocks/hidden-query-loop
 * Inserter: no
 *
 * @package Lovecraft_Blocks
 */

?>

<!-- wp:query {"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true},"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-query alignwide">
	<!-- wp:group {"style":{"spacing":{"margin":{"top":"0","bottom":"0"},"blockGap":"var:preset|spacing|80"}},"layout":{"type":"default"}} -->
	<div class="wp-block-group" style="margin-top:0;margin-bottom:0">
		<!-- wp:post-template {"align":"full","style":{"spacing":{"blockGap":"var:preset|spacing|80"},"@mobile":{"spacing":{"blockGap":"var:preset|spacing|20"}}},"layout":{"type":"default"}} -->
			<!-- wp:template-part {"slug":"post-list-item"} /-->
		<!-- /wp:post-template -->

		<!-- wp:query-pagination {"className":"is-style-lovecraft-blocks-pagination-cards","style":{"spacing":{"blockGap":"var:preset|spacing|grid-gutter","margin":{"top":"var:preset|spacing|80"}},"@mobile":{"spacing":{"blockGap":"var:preset|spacing|20","margin":{"top":"var:preset|spacing|20"}}}},"layout":{"type":"flex","justifyContent":"space-between","verticalAlignment":"stretch"}} -->
			<!-- wp:query-pagination-previous {"label":"<?php echo esc_attr_x( 'Newer posts', 'Pagination link', 'lovecraft-blocks' ); ?>"} /-->

			<!-- wp:query-pagination-next {"label":"<?php echo esc_attr_x( 'Older posts', 'Pagination link', 'lovecraft-blocks' ); ?>"} /-->
		<!-- /wp:query-pagination -->
	</div>
	<!-- /wp:group -->

</div>
<!-- /wp:query -->
