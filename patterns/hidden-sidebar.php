<?php
/**
 * Title: Sidebar
 * Slug: lovecraft-blocks/hidden-sidebar
 * Inserter: no
 *
 * @package Lovecraft_Blocks
 */

?>

<!-- wp:group {"tagName":"aside","metadata":{"name":"<?php echo esc_attr_x( 'Sidebar', 'Block name in the editor', 'lovecraft-blocks' ); ?>","blockVisibility":{"viewport":{"mobile":false,"tablet":false}}},"style":{"position":{"type":"sticky","top":"0px"},"spacing":{"blockGap":"40px","padding":{"right":"0","left":"0"}},"elements":{"link":{"color":{"text":"var:preset|color|contrast-2"},":hover":{"color":{"text":"var:preset|color|accent-1"}}},"heading":{"color":{"text":"var:preset|color|contrast-2"}}}},"fontFamily":"accent","layout":{"type":"default"},"ariaLabel":"<?php echo esc_attr_x( 'Sidebar', 'Label for the sidebar landmark', 'lovecraft-blocks' ); ?>"} -->
<aside aria-label="<?php echo esc_attr_x( 'Sidebar', 'Label for the sidebar landmark', 'lovecraft-blocks' ); ?>" class="wp-block-group has-link-color has-accent-font-family" style="padding-right:0;padding-left:0">

<!-- wp:pattern {"slug":"lovecraft-blocks/widget-search"} /-->

<!-- wp:separator {"className":"is-style-lovecraft-blocks-separator-thick"} -->
<hr class="wp-block-separator has-alpha-channel-opacity is-style-lovecraft-blocks-separator-thick"/>
<!-- /wp:separator -->

<!-- wp:pattern {"slug":"lovecraft-blocks/widget-recent-posts"} /-->

<!-- wp:separator {"className":"is-style-lovecraft-blocks-separator-thick"} -->
<hr class="wp-block-separator has-alpha-channel-opacity is-style-lovecraft-blocks-separator-thick"/>
<!-- /wp:separator -->

<!-- wp:pattern {"slug":"lovecraft-blocks/widget-recent-comments"} /-->

</aside>
<!-- /wp:group -->
