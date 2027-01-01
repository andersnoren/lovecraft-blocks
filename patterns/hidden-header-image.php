<?php
/**
 * Title: Header image
 * Slug: lovecraft-blocks/hidden-header-image
 * Inserter: no
 *
 * @package Lovecraft_Blocks
 */

?>
<!-- wp:image {"aspectRatio":"2/1","scale":"cover","sizeSlug":"full","linkDestination":"none","align":"full","style":{"border":{"radius":"0"},"spacing":{"margin":{"top":"0","bottom":"0"}},"@mobile":{"dimensions":{"aspectRatio":"3/2"}},"css":"\u0026 img { max-height: clamp(240px, 65vh, 640px); }"}} -->
<figure class="wp-block-image alignfull size-full has-custom-border has-custom-css" style="margin-top:0;margin-bottom:0"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/header.webp" alt="" style="border-radius:0;aspect-ratio:2/1;object-fit:cover"/></figure>
<!-- /wp:image -->
