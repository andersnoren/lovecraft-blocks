<?php
/**
 * Title: Comments
 * Slug: lovecraft-blocks/hidden-comments
 * Inserter: no
 *
 * @package Lovecraft_Blocks
 */

?>
<!-- wp:comments {"align":"full","className":"wp-block-comments-query-loop","style":{"spacing":{"margin":{"top":"-1px"}}}} -->
<div class="wp-block-comments alignfull wp-block-comments-query-loop" style="margin-top:-1px">
	<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Comment list', 'Block name in the editor', 'lovecraft-blocks' ); ?>"},"align":"full","className":"lovecraft-blocks-comment-list","style":{"spacing":{"blockGap":"var:preset|spacing|60","padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}},"@mobile":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}}},"layout":{"type":"constrained"}} -->
	<div class="wp-block-group alignfull lovecraft-blocks-comment-list" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
		<!-- wp:comments-title {"showPostTitle":false,"fontSize":"heading-2"} /-->

		<!-- wp:comment-template -->
		<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Comment', 'Block name in the editor', 'lovecraft-blocks' ); ?>"},"style":{"border":{"radius":"var:preset|border-radius|medium"},"color":{"background":"color-mix(in srgb, var(--wp--preset--color--contrast-5) 40%, transparent)"},"spacing":{"blockGap":"var:preset|spacing|40","margin":{"top":"0","bottom":"var:preset|spacing|50"},"padding":{"top":"var:preset|spacing|60","right":"var:preset|spacing|50","bottom":"var:preset|spacing|60","left":"var:preset|spacing|50"}},"@mobile":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
		<div class="wp-block-group has-background" style="border-radius:var(--wp--preset--border-radius--medium);background-color:color-mix(in srgb, var(--wp--preset--color--contrast-5) 40%, transparent);margin-top:0;margin-bottom:var(--wp--preset--spacing--50);padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--50)">
			<!-- wp:avatar {"size":48,"metadata":{"blockVisibility":{"viewport":{"mobile":false}}},"className":"lovecraft-blocks-comment-avatar","style":{"spacing":{"margin":{"left":"clamp(-48px, 12px - 4.7vw, -36px)"}}}} /-->

			<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"},"layout":{"selfStretch":"fill","flexSize":null}},"layout":{"type":"default"}} -->
			<div class="wp-block-group">
				<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
				<div class="wp-block-group">
					<!-- wp:avatar {"size":40,"metadata":{"blockVisibility":{"viewport":{"tablet":false,"desktop":false}}}} /-->

					<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Name and date', 'Block name in the editor', 'lovecraft-blocks' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|30"},"layout":{"selfStretch":"fill","flexSize":null},"@mobile":{"spacing":{"blockGap":"0"},"layout":{"orientation":"vertical","justifyContent":"left"}}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
					<div class="wp-block-group">
						<!-- wp:comment-author-name /-->

						<!-- wp:icon {"icon":"lovecraft-blocks/slash","textColor":"contrast-4","style":{"dimensions":{"width":"0.5em"}},"metadata":{"blockVisibility":{"viewport":{"mobile":false}}}} /-->

						<!-- wp:comment-date /-->
					</div>
					<!-- /wp:group -->

					<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"lovecraft-blocks/comment-author-label"}},"name":"<?php echo esc_attr_x( 'Post author label', 'Block name in the editor', 'lovecraft-blocks' ); ?>"},"className":"lovecraft-blocks-comment-author-label","style":{"border":{"radius":"var:preset|border-radius|large"},"spacing":{"margin":{"top":"-3px","bottom":"-3px"},"padding":{"top":"0.25em","right":"0.75em","bottom":"0.25em","left":"0.75em"}},"typography":{"fontWeight":"500","lineHeight":"1.5"}},"backgroundColor":"contrast-5","textColor":"contrast-2","fontSize":"x-small","fontFamily":"accent"} -->
					<p class="lovecraft-blocks-comment-author-label has-contrast-2-color has-contrast-5-background-color has-text-color has-background has-accent-font-family has-x-small-font-size" style="border-radius:var(--wp--preset--border-radius--large);margin-top:-3px;margin-bottom:-3px;padding-top:0.25em;padding-right:0.75em;padding-bottom:0.25em;padding-left:0.75em;font-weight:500;line-height:1.5"><?php echo esc_html( lovecraft_blocks_get_comment_author_label_text() ); ?></p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->

				<!-- wp:comment-content /-->

				<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40","margin":{"top":"var:preset|spacing|40"}}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
				<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--40)">
					<!-- wp:comment-reply-link /-->

					<!-- wp:comment-edit-link /-->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->
		<!-- /wp:comment-template -->

		<!-- wp:comments-pagination {"layout":{"type":"flex","justifyContent":"space-between"}} -->
			<!-- wp:comments-pagination-previous /-->

			<!-- wp:comments-pagination-next /-->
		<!-- /wp:comments-pagination -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Comment form', 'Block name in the editor', 'lovecraft-blocks' ); ?>"},"align":"full","className":"lovecraft-blocks-comment-form","style":{"border":{"top":{"color":"var:preset|color|contrast-5","width":"1px","style":"solid"}},"spacing":{"padding":{"top":"var:preset|spacing|80"},"margin":{"top":"0"}},"@mobile":{"spacing":{"padding":{"top":"var:preset|spacing|70"}}}},"layout":{"type":"constrained"}} -->
	<div class="wp-block-group alignfull lovecraft-blocks-comment-form" style="border-top-color:var(--wp--preset--color--contrast-5);border-top-style:solid;border-top-width:1px;margin-top:0;padding-top:var(--wp--preset--spacing--80)">
		<!-- wp:post-comments-form /-->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:comments -->
