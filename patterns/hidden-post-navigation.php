<?php
/**
 * Title: Post navigation
 * Slug: lovecraft-blocks/hidden-post-navigation
 * Inserter: no
 *
 * @package Lovecraft_Blocks
 */

?>

<!-- wp:group {"tagName":"nav","ariaLabel":"<?php esc_attr_e( 'Posts', 'lovecraft-blocks' ); ?>","style":{"spacing":{"margin":{"top":"var:preset|spacing|60"},"blockGap":"0"}},"layout":{"type":"default"}} -->
<nav class="wp-block-group" style="margin-top:var(--wp--preset--spacing--60)" aria-label="<?php esc_attr_e( 'Posts', 'lovecraft-blocks' ); ?>">
	<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|50"},"border":{"top":{"color":"var:preset|color|contrast-5","width":"1px","style":"solid"},"bottom":{"color":"var:preset|color|contrast-5","width":"1px","style":"solid"}}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"top"}} -->
	<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--contrast-5);border-top-style:solid;border-top-width:1px;border-bottom-color:var(--wp--preset--color--contrast-5);border-bottom-style:solid;border-bottom-width:1px">
		<!-- wp:post-navigation-link {"type":"previous","label":"<?php echo esc_html_x( 'Previous post', 'Label above the title of the previous post', 'lovecraft-blocks' ); ?>","showTitle":true,"linkLabel":true,"className":"is-style-lovecraft-blocks-post-navigation-link"} /-->

		<!-- wp:post-navigation-link {"textAlign":"right","label":"<?php echo esc_html_x( 'Next post', 'Label above the title of the next post', 'lovecraft-blocks' ); ?>","showTitle":true,"linkLabel":true,"className":"is-style-lovecraft-blocks-post-navigation-link"} /-->
	</div>
	<!-- /wp:group -->
</nav>
<!-- /wp:group -->
