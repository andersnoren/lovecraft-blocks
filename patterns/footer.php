<?php
/**
 * Title: Footer with site title, topics and pages
 * Slug: lovecraft-blocks/footer
 * Categories: lovecraft-blocks, footer
 * Block Types: core/template-part/footer
 * Description: The site tagline and a large site title on a white background, next to the six most used categories and the first six pages, with a credit line in a black bar below.
 *
 * @package Lovecraft_Blocks
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Footer', 'Block name in the editor', 'lovecraft-blocks' ); ?>"},"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0">
	<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Widgets', 'Block name in the editor', 'lovecraft-blocks' ); ?>"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|80","right":"var:preset|spacing|content-margin","bottom":"var:preset|spacing|80","left":"var:preset|spacing|content-margin"}},"elements":{"link":{"color":{"text":"var:preset|color|contrast-2"},":hover":{"color":{"text":"var:preset|color|accent-1"}}},"heading":{"color":{"text":"var:preset|color|contrast-2"}}},"@mobile":{"spacing":{"padding":{"right":"var:preset|spacing|20","left":"var:preset|spacing|20"}}}},"backgroundColor":"base","textColor":"contrast-2","fontSize":"small","fontFamily":"accent","layout":{"type":"constrained"}} -->
	<div class="wp-block-group has-contrast-2-color has-base-background-color has-text-color has-background has-link-color has-small-font-size has-accent-font-family" style="padding-top:var(--wp--preset--spacing--80);padding-right:var(--wp--preset--spacing--content-margin);padding-bottom:var(--wp--preset--spacing--80);padding-left:var(--wp--preset--spacing--content-margin)">
		<!-- wp:columns {"align":"wide","className":"is-style-lovecraft-blocks-columns-stack-tablets","style":{"@tablet":{"spacing":{"blockGap":{"top":"var:preset|spacing|70"}}},"@mobile":{"spacing":{"blockGap":{"top":"var:preset|spacing|70"},"padding":{"right":"var:preset|spacing|body-margin","left":"var:preset|spacing|body-margin"}}},"spacing":{"blockGap":{"top":"var:preset|spacing|80","left":"var:preset|spacing|grid-gutter"},"margin":{"top":"0","bottom":"0"}}}} -->
		<div class="wp-block-columns alignwide is-style-lovecraft-blocks-columns-stack-tablets" style="margin-top:0;margin-bottom:0">
			<!-- wp:column {"width":"50%","style":{"spacing":{"blockGap":"var:preset|spacing|70"}}} -->
			<div class="wp-block-column" style="flex-basis:50%">
				<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Site title and tagline', 'Block name in the editor', 'lovecraft-blocks' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"},"dimensions":{"minHeight":"100%"},"@tablet":{"dimensions":{"minHeight":"0"}},"@mobile":{"dimensions":{"minHeight":"0"}}},"layout":{"type":"flex","orientation":"vertical","verticalAlignment":"space-between"}} -->
				<div class="wp-block-group" style="min-height:100%">
					<!-- wp:site-tagline {"style":{"typography":{"fontWeight":"400"}},"textColor":"contrast-3","fontSize":"heading-4"} /-->

					<!-- wp:site-title {"level":0,"style":{"typography":{"fontSize":"clamp(40px, 5.2vw, 80px)","letterSpacing":"-0.025em"},"spacing":{"margin":{"bottom":"0.1em"}},"@tablet":{"spacing":{"margin":{"bottom":"0.15em"}}},"@mobile":{"spacing":{"margin":{"bottom":"0.15em"}}},"css":"text-box: trim-end cap alphabetic;"}} /-->
				</div>
				<!-- /wp:group -->

				<!-- wp:separator {"metadata":{"blockVisibility":{"viewport":{"desktop":false}}},"className":"is-style-lovecraft-blocks-separator-thick"} -->
				<hr class="wp-block-separator has-alpha-channel-opacity is-style-lovecraft-blocks-separator-thick"/>
				<!-- /wp:separator -->
			</div>
			<!-- /wp:column -->

			<!-- wp:column {"width":"50%"} -->
			<div class="wp-block-column" style="flex-basis:50%">
				<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Lists', 'Block name in the editor', 'lovecraft-blocks' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|grid-gutter"},"@mobile":{"spacing":{"blockGap":"var:preset|spacing|70"},"layout":{"columnCount":1,"minimumColumnWidth":null}}},"layout":{"type":"grid","columnCount":2,"minimumColumnWidth":null}} -->
				<div class="wp-block-group">
					<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Topics', 'Block name in the editor', 'lovecraft-blocks' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
					<div class="wp-block-group">
						<!-- wp:heading {"className":"is-style-lovecraft-blocks-heading-widget-title","style":{"typography":{"lineHeight":"2.1"},"@tablet":{"typography":{"lineHeight":"1.5"}},"@mobile":{"typography":{"lineHeight":"1.5"}}}} -->
						<h2 class="wp-block-heading is-style-lovecraft-blocks-heading-widget-title" style="line-height:2.1"><?php echo esc_html_x( 'Topics', 'Widget heading', 'lovecraft-blocks' ); ?></h2>
						<!-- /wp:heading -->

						<!-- wp:terms-query {"termQuery":{"perPage":6,"taxonomy":"category","order":"desc","orderBy":"count","include":[],"hideEmpty":true,"showNested":false,"inherit":false}} -->
						<div class="wp-block-terms-query">
							<!-- wp:term-template {"className":"is-style-lovecraft-blocks-terms-separated-clickable"} -->
								<!-- wp:group {"style":{"spacing":{"blockGap":"0.5em"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
								<div class="wp-block-group">
									<!-- wp:term-name {"isLink":true} /-->
									<!-- wp:term-count {"bracketType":"none","className":"is-style-lovecraft-blocks-term-count-pill"} /-->
								</div>
								<!-- /wp:group -->
							<!-- /wp:term-template -->
						</div>
						<!-- /wp:terms-query -->
					</div>
					<!-- /wp:group -->

					<!-- wp:separator {"metadata":{"blockVisibility":{"viewport":{"tablet":false,"desktop":false}}},"className":"is-style-lovecraft-blocks-separator-thick"} -->
					<hr class="wp-block-separator has-alpha-channel-opacity is-style-lovecraft-blocks-separator-thick"/>
					<!-- /wp:separator -->

					<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Pages', 'Block name in the editor', 'lovecraft-blocks' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
					<div class="wp-block-group">
						<!-- wp:heading {"className":"is-style-lovecraft-blocks-heading-widget-title","style":{"typography":{"lineHeight":"2.1"},"@tablet":{"typography":{"lineHeight":"1.5"}},"@mobile":{"typography":{"lineHeight":"1.5"}}}} -->
						<h2 class="wp-block-heading is-style-lovecraft-blocks-heading-widget-title" style="line-height:2.1"><?php echo esc_html_x( 'Pages', 'Widget heading', 'lovecraft-blocks' ); ?></h2>
						<!-- /wp:heading -->

						<!-- wp:query {"query":{"perPage":6,"pages":0,"offset":0,"postType":"page","order":"asc","orderBy":"menu_order","author":"","search":"","exclude":[],"sticky":"","inherit":false,"parents":[0]}} -->
						<div class="wp-block-query">
							<!-- wp:post-template {"className":"is-style-lovecraft-blocks-posts-separated-clickable","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
								<!-- wp:post-title {"level":0,"isLink":true,"style":{"spacing":{"margin":{"top":"0","bottom":"0"}}}} /-->
							<!-- /wp:post-template -->
						</div>
						<!-- /wp:query -->
					</div>
					<!-- /wp:group -->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:column -->
		</div>
		<!-- /wp:columns -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Credit bar', 'Block name in the editor', 'lovecraft-blocks' ); ?>"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|60","right":"var:preset|spacing|content-margin","bottom":"var:preset|spacing|60","left":"var:preset|spacing|content-margin"},"margin":{"top":"0","bottom":"0"}},"@mobile":{"spacing":{"padding":{"right":"var:preset|spacing|20","left":"var:preset|spacing|20"}}}},"backgroundColor":"contrast","textColor":"contrast-4","layout":{"type":"constrained"}} -->
	<div class="wp-block-group has-contrast-4-color has-contrast-background-color has-text-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--content-margin);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--content-margin)">
		<!-- wp:template-part {"slug":"credits","area":"uncategorized","align":"wide"} /-->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
