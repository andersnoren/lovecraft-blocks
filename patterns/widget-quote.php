<?php
/**
 * Title: Quote
 * Slug: lovecraft-blocks/widget-quote
 * Description: A short quote with a citation, sized for a sidebar or a footer column. Takes its colors from where it's placed.
 * Categories: lovecraft-blocks, lovecraft-blocks-widgets, text
 * Keywords: quote, pullquote, citation, words, widget, sidebar
 *
 * @package Lovecraft_Blocks
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Quote', 'Block name in the editor', 'lovecraft-blocks' ); ?>"},"layout":{"type":"default"}} -->
<div class="wp-block-group">
	<!-- wp:pullquote {"textAlign":"left","style":{"spacing":{"margin":{"top":"0","bottom":"0"}}},"fontSize":"large"} -->
	<figure class="wp-block-pullquote has-text-align-left has-large-font-size" style="margin-top:0;margin-bottom:0"><blockquote><p><?php echo esc_html_x( 'The most merciful thing in the world, I think, is the inability of the human mind to correlate all its contents.', 'Quote widget text, from The Call of Cthulhu by H. P. Lovecraft', 'lovecraft-blocks' ); ?></p><cite><?php echo esc_html_x( 'H. P. Lovecraft', 'Quote widget citation', 'lovecraft-blocks' ); ?></cite></blockquote></figure>
	<!-- /wp:pullquote -->
</div>
<!-- /wp:group -->
