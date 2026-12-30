<?php
/**
 * Title: Topics
 * Slug: lovecraft-blocks/widget-topics
 * Description: The eight most used categories with their post counts, as in the footer. Takes its colors from where it's placed.
 * Categories: lovecraft-blocks, lovecraft-blocks-widgets
 * Keywords: categories, topics, terms, widget, sidebar
 *
 * @package Lovecraft_Blocks
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Topics', 'Block name in the editor', 'lovecraft-blocks' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
	<!-- wp:heading {"className":"is-style-lovecraft-blocks-heading-accent-line","fontSize":"heading-6","fontFamily":"accent"} -->
	<h2 class="wp-block-heading is-style-lovecraft-blocks-heading-accent-line has-accent-font-family has-heading-6-font-size"><?php echo esc_html_x( 'Topics', 'Widget heading', 'lovecraft-blocks' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:terms-query {"termQuery":{"perPage":8,"taxonomy":"category","order":"desc","orderBy":"count","include":[],"hideEmpty":true,"showNested":false,"inherit":false}} -->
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
