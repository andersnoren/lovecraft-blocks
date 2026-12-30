<?php
/**
 * Title: Post Navigation
 * Slug: lovecraft-blocks/hidden-post-navigation
 * Description: Links to the previous and next post, below the content of a single post.
 * Inserter: no
 *
 * @package Lovecraft_Blocks
 */

?>
<!-- wp:group {"tagName":"nav","ariaLabel":"<?php echo esc_attr_x( 'Posts', 'Label for the post navigation', 'lovecraft-blocks' ); ?>","metadata":{"name":"<?php echo esc_attr_x( 'Post Navigation', 'Block name in the editor', 'lovecraft-blocks' ); ?>"},"align":"full","className":"lovecraft-blocks-post-navigation","style":{"border":{"top":{"color":"var:preset|color|contrast-5","style":"solid","width":"1px"},"bottom":{"color":"var:preset|color|contrast-5","style":"solid","width":"1px"}},"spacing":{"blockGap":"0","margin":{"top":"var:preset|spacing|80"}}},"layout":{"type":"default"}} -->
<nav class="wp-block-group alignfull lovecraft-blocks-post-navigation" style="border-top-color:var(--wp--preset--color--contrast-5);border-top-style:solid;border-top-width:1px;border-bottom-color:var(--wp--preset--color--contrast-5);border-bottom-style:solid;border-bottom-width:1px;margin-top:var(--wp--preset--spacing--80)" aria-label="<?php echo esc_attr_x( 'Posts', 'Label for the post navigation', 'lovecraft-blocks' ); ?>">
	<!-- wp:post-navigation-link {"label":"<?php echo esc_attr_x( 'Next post', 'Label above the title of the next post', 'lovecraft-blocks' ); ?>","showTitle":true,"linkLabel":true,"className":"is-style-lovecraft-blocks-image-arrow","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"fontSize":"heading-5"} /-->

	<!-- wp:post-navigation-link {"type":"previous","label":"<?php echo esc_attr_x( 'Previous post', 'Label above the title of the previous post', 'lovecraft-blocks' ); ?>","showTitle":true,"linkLabel":true,"className":"is-style-lovecraft-blocks-image-arrow","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"fontSize":"heading-5"} /-->
</nav>
<!-- /wp:group -->
