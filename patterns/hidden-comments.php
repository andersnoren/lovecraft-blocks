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
	<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Comment list', 'Block name in the editor', 'lovecraft-blocks' ); ?>"},"align":"full","className":"lovecraft-blocks-comment-list","style":{"spacing":{"blockGap":"var:preset|spacing|60","padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained"}} -->
	<div class="wp-block-group alignfull lovecraft-blocks-comment-list" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
		<!-- wp:comments-title {"showPostTitle":false,"fontSize":"heading-3"} /-->

		<!-- wp:comment-template -->
		<!-- wp:group {"style":{"spacing":{"margin":{"top":"0","bottom":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
		<div class="wp-block-group" style="margin-top:0;margin-bottom:var(--wp--preset--spacing--50)">
			<!-- wp:avatar {"size":56,"metadata":{"blockVisibility":{"viewport":{"mobile":false}}}} /-->

			<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Comment', 'Block name in the editor', 'lovecraft-blocks' ); ?>"},"style":{"border":{"radius":"var:preset|border-radius|medium"},"color":{"background":"color-mix(in srgb, var(--wp--preset--color--contrast) 6%, transparent)"},"spacing":{"blockGap":"var:preset|spacing|20","padding":{"top":"var:preset|spacing|50","right":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50"}},"layout":{"selfStretch":"fill","flexSize":null}},"layout":{"type":"default"}} -->
			<div class="wp-block-group has-background" style="border-radius:var(--wp--preset--border-radius--medium);background-color:color-mix(in srgb, var(--wp--preset--color--contrast) 6%, transparent);padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50)">
				<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
				<div class="wp-block-group">
					<!-- wp:avatar {"size":28,"metadata":{"blockVisibility":{"viewport":{"tablet":false,"desktop":false}}}} /-->

					<!-- wp:comment-author-name /-->

					<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"lovecraft-blocks/comment-author-label"}},"name":"<?php echo esc_attr_x( 'Post author label', 'Block name in the editor', 'lovecraft-blocks' ); ?>"},"className":"lovecraft-blocks-comment-author-label","style":{"border":{"radius":"var:preset|border-radius|large"},"spacing":{"padding":{"top":"1px","right":"8px","bottom":"1px","left":"8px"}},"typography":{"fontStyle":"normal","fontWeight":"600"}},"backgroundColor":"base","textColor":"accent-1","fontSize":"xx-small","fontFamily":"accent"} -->
					<p class="lovecraft-blocks-comment-author-label has-accent-1-color has-base-background-color has-text-color has-background has-accent-font-family has-xx-small-font-size" style="border-radius:var(--wp--preset--border-radius--large);padding-top:1px;padding-right:8px;padding-bottom:1px;padding-left:8px;font-style:normal;font-weight:600"><?php echo esc_html( lovecraft_blocks_get_comment_author_label_text() ); ?></p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->

				<!-- wp:comment-content /-->

				<!-- wp:group {"style":{"elements":{"link":{"color":{"text":"var:preset|color|contrast-3"},":hover":{"color":{"text":"var:preset|color|accent-1"}}}},"spacing":{"blockGap":{"top":"var:preset|spacing|20","left":"var:preset|spacing|40"},"margin":{"top":"var:preset|spacing|30"}}},"textColor":"contrast-3","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
				<div class="wp-block-group has-contrast-3-color has-text-color has-link-color" style="margin-top:var(--wp--preset--spacing--30)">
					<!-- wp:comment-date {"fontSize":"heading-6"} /-->

					<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
					<div class="wp-block-group">
						<!-- wp:comment-edit-link /-->

						<!-- wp:comment-reply-link /-->
					</div>
					<!-- /wp:group -->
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

	<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Comment form', 'Block name in the editor', 'lovecraft-blocks' ); ?>"},"align":"full","className":"lovecraft-blocks-comment-form","style":{"border":{"top":{"color":"var:preset|color|contrast-5","width":"1px","style":"solid"}},"spacing":{"padding":{"top":"var:preset|spacing|80"},"margin":{"top":"0"}}},"layout":{"type":"constrained"}} -->
	<div class="wp-block-group alignfull lovecraft-blocks-comment-form" style="border-top-color:var(--wp--preset--color--contrast-5);border-top-style:solid;border-top-width:1px;margin-top:0;padding-top:var(--wp--preset--spacing--80)">
		<!-- wp:post-comments-form /-->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:comments -->
