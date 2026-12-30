<?php
/**
 * Title: Header image
 * Slug: lovecraft-blocks/hidden-header-image
 * Inserter: no
 *
 * @package Lovecraft_Blocks
 */

?>
<!-- wp:image {"aspectRatio":"1280/444","scale":"cover","sizeSlug":"full","linkDestination":"none","align":"full","style":{"border":{"radius":{"topLeft":"0","topRight":"0","bottomLeft":"var:preset|border-radius|large","bottomRight":"var:preset|border-radius|large"}},"spacing":{"margin":{"top":"0","right":"var:preset|spacing|page-frame","bottom":"0","left":"var:preset|spacing|page-frame"}},"@mobile":{"spacing":{"margin":{"right":"0","left":"0"}},"border":{"radius":"0"}},"css":"\u0026 img { max-height: clamp(240px, 55vh, 520px); }"}} -->
<figure class="wp-block-image alignfull size-full has-custom-border has-custom-css" style="margin-top:0;margin-right:var(--wp--preset--spacing--page-frame);margin-bottom:0;margin-left:var(--wp--preset--spacing--page-frame)"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/header.webp" alt="" style="border-top-left-radius:0;border-top-right-radius:0;border-bottom-left-radius:var(--wp--preset--border-radius--large);border-bottom-right-radius:var(--wp--preset--border-radius--large);aspect-ratio:1280/444;object-fit:cover"/></figure>
<!-- /wp:image -->
