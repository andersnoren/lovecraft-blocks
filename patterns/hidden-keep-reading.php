<?php
/**
 * Title: Keep reading
 * Slug: lovecraft-blocks/hidden-keep-reading
 * Inserter: no
 *
 * @package Lovecraft_Blocks
 */

?>
<!-- wp:group {"tagName":"aside","metadata":{"name":"<?php echo esc_attr_x( 'Keep Reading', 'Block name in the editor', 'lovecraft-blocks' ); ?>"},"ariaLabel":"<?php echo esc_attr_x( 'Keep reading', 'Label for the latest posts at the end of a post', 'lovecraft-blocks' ); ?>","align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|60","margin":{"top":"var:preset|spacing|90"}}},"layout":{"type":"default"}} -->
<aside class="wp-block-group alignwide" style="margin-top:var(--wp--preset--spacing--90)" aria-label="<?php echo esc_attr_x( 'Keep reading', 'Label for the latest posts at the end of a post', 'lovecraft-blocks' ); ?>">
	<!-- wp:heading {"style":{"@mobile":{"spacing":{"margin":{"left":"var:preset|spacing|body-margin","right":"var:preset|spacing|body-margin"}}}},"fontSize":"heading-2"} -->
	<h2 class="wp-block-heading has-heading-2-font-size"><?php echo esc_html_x( 'Keep Reading', 'Heading above the latest posts at the end of a post', 'lovecraft-blocks' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:query {"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"ignore","inherit":false,"excludeCurrent":true}} -->
	<div class="wp-block-query">
		<!-- wp:post-template {"style":{"spacing":{"blockGap":"var:preset|spacing|grid-gutter"},"@mobile":{"spacing":{"blockGap":"0"},"layout":{"columnCount":1,"minimumColumnWidth":null}}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"12rem"}} -->
			<!-- wp:group {"className":"is-style-lovecraft-blocks-card","style":{"dimensions":{"minHeight":"100%"},"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
			<div class="wp-block-group is-style-lovecraft-blocks-card" style="min-height:100%">
				<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"3/2","sizeSlug":"medium_large","useFirstImageFromPost":true,"className":"is-style-lovecraft-blocks-featured-image-placeholder is-style-lovecraft-blocks-featured-image-zoom","style":{"border":{"radius":"0"},"@mobile":{"border":{"radius":"var:preset|border-radius|medium"},"spacing":{"margin":{"top":"var:preset|spacing|body-margin","left":"var:preset|spacing|body-margin","right":"var:preset|spacing|body-margin"}}}}} /-->

				<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30","padding":{"top":"var:preset|spacing|50","right":"var:preset|spacing|50","bottom":"var:preset|spacing|60","left":"var:preset|spacing|50"}},"@mobile":{"spacing":{"padding":{"right":"var:preset|spacing|body-margin","left":"var:preset|spacing|body-margin"}}}},"layout":{"type":"default"}} -->
				<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--50)">
					<!-- wp:post-terms {"term":"category","separator":" ","className":"is-style-lovecraft-blocks-post-terms-pill","style":{"typography":{"fontWeight":"500","lineHeight":"1.6"}},"fontSize":"x-small","fontFamily":"accent"} /-->

					<!-- wp:post-title {"level":3,"isLink":true,"style":{"elements":{"link":{"color":{"text":"var:preset|color|contrast-2"},"typography":{"textDecoration":"none"},":hover":{"color":{"text":"var:preset|color|accent-1"},"typography":{"textDecoration":"underline"}}}},"spacing":{"margin":{"top":"var:preset|spacing|30","bottom":"0"}}},"fontSize":"heading-4"} /-->

					<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30","margin":{"top":"var:preset|spacing|30"}},"elements":{"link":{"color":{"text":"var:preset|color|contrast-3"},"typography":{"textDecoration":"none"},":hover":{"color":{"text":"var:preset|color|accent-1"},"typography":{"textDecoration":"underline"}}}},"typography":{"fontStyle":"normal","fontWeight":"500"}},"textColor":"contrast-3","fontSize":"x-small","fontFamily":"accent","layout":{"type":"flex","flexWrap":"nowrap"}} -->
					<div class="wp-block-group has-contrast-3-color has-text-color has-link-color has-accent-font-family has-x-small-font-size" style="margin-top:var(--wp--preset--spacing--30);font-style:normal;font-weight:500">
						<!-- wp:post-date {"isLink":true} /-->

						<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Comments link', 'Block name in the editor', 'lovecraft-blocks' ); ?>"},"className":"lovecraft-blocks-meta-comments","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
						<div class="wp-block-group lovecraft-blocks-meta-comments">
							<!-- wp:icon {"icon":"lovecraft-blocks/slash","textColor":"contrast-4","style":{"dimensions":{"width":"0.5em"}}} /-->

							<!-- wp:post-comments-link {"className":"is-style-lovecraft-blocks-comments-link-count"} /-->
						</div>
						<!-- /wp:group -->
					</div>
					<!-- /wp:group -->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->
		<!-- /wp:post-template -->
	</div>
	<!-- /wp:query -->
</aside>
<!-- /wp:group -->
