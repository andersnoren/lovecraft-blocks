<?php
/**
 * Title: Recent posts
 * Slug: lovecraft-blocks/widget-recent-posts
 * Description: The five latest posts with thumbnails and dates, as in the sidebar and footer. Takes its colors from where it's placed.
 * Categories: lovecraft-blocks, lovecraft-blocks-widgets, posts
 * Keywords: posts, recent, latest, widget, sidebar
 *
 * @package Lovecraft_Blocks
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Recent Posts', 'Block name in the editor', 'lovecraft-blocks' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
	<!-- wp:heading {"style":{"typography":{"fontStyle":"italic","fontWeight":"400"}},"fontSize":"heading-4"} -->
	<h2 class="wp-block-heading has-heading-4-font-size" style="font-style:italic;font-weight:400"><?php echo esc_html_x( 'Recent Posts', 'Widget heading', 'lovecraft-blocks' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:query {"query":{"perPage":5,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"ignore","inherit":false}} -->
	<div class="wp-block-query">
		<!-- wp:post-template {"className":"is-style-lovecraft-blocks-posts-clickable","style":{"spacing":{"blockGap":"var:preset|spacing|40"},"typography":{"lineHeight":"1.3"}},"layout":{"type":"default"}} -->
			<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
			<div class="wp-block-group">
				<!-- wp:post-featured-image {"aspectRatio":"1","width":"3.5em","height":"3.5em","sizeSlug":"thumbnail","useFirstImageFromPost":true,"className":"is-style-lovecraft-blocks-featured-image-placeholder","style":{"border":{"radius":"var:preset|border-radius|medium"},"layout":{"selfStretch":"fixedNoShrink","flexSize":"3.5em"}}} /-->

				<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10"},"dimensions":{"minHeight":"3.5em"}},"layout":{"type":"flex","orientation":"vertical","verticalAlignment":"center"}} -->
				<div class="wp-block-group" style="min-height:3.5em">
					<!-- wp:post-title {"level":0,"isLink":true,"style":{"elements":{"link":{"typography":{"textDecoration":"none"},":hover":{"typography":{"textDecoration":"underline"}}}},"typography":{"fontSize":"calc(17rem / 16)","fontStyle":"normal","fontWeight":"600","letterSpacing":"-0.01em"}},"fontFamily":"heading"} /-->

					<!-- wp:post-date {"textColor":"contrast-3","fontSize":"x-small"} /-->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->
		<!-- /wp:post-template -->
	</div>
	<!-- /wp:query -->
</div>
<!-- /wp:group -->
