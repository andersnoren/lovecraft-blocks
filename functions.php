<?php
/**
 * Lovecraft Blocks functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Lovecraft_Blocks
 * @since Lovecraft Blocks 1.0
 */

/**
 * Declare theme supports.
 *
 * @since Lovecraft Blocks 1.0
 * @return void
 */
function lovecraft_blocks_setup() {
	add_editor_style( array( 'style.css' ) );

	// Aside is from Lovecraft, so posts that use it keep their format.
	add_theme_support( 'post-formats', array( 'aside', 'audio', 'chat', 'gallery', 'image', 'link', 'quote', 'status', 'video' ) );
}
add_action( 'after_setup_theme', 'lovecraft_blocks_setup' );


/**
 * Enqueue stylesheets.
 *
 * @since Lovecraft Blocks 1.0
 * @return void
 */
function lovecraft_blocks_styles() {
	wp_enqueue_style( 'lovecraft-blocks-styles', get_template_directory_uri() . '/style.css', array(), wp_get_theme( get_template() )->get( 'Version' ) );
}
add_action( 'wp_enqueue_scripts', 'lovecraft_blocks_styles' );


/**
 * Enqueue the script that keeps the height of the sticky header in a CSS variable.
 *
 * @since Lovecraft Blocks 1.0
 * @return void
 */
function lovecraft_blocks_scripts() {
	wp_enqueue_script(
		'lovecraft-blocks-header-height',
		get_template_directory_uri() . '/assets/js/header-height.js',
		array(),
		wp_get_theme( get_template() )->get( 'Version' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'lovecraft_blocks_scripts' );


/**
 * Register block styles.
 */
if ( ! function_exists( 'lovecraft_blocks_block_styles' ) ) :
	/**
	 * Register custom block styles
	 *
	 * @since Lovecraft Blocks 1.0
	 * @return void
	 */
	function lovecraft_blocks_block_styles() {

		register_block_style(
			'core/search',
			array(
				'name'  => 'lovecraft-blocks-search-navigation-bar',
				'label' => __( 'Navigation bar', 'lovecraft-blocks' ),
			)
		);

		register_block_style(
			'core/term-template',
			array(
				'name'  => 'lovecraft-blocks-terms-separated-clickable',
				'label' => __( 'Separated, clickable items', 'lovecraft-blocks' ),
			)
		);

		register_block_style(
			'core/columns',
			array(
				'name'  => 'lovecraft-blocks-columns-stack-tablets',
				'label' => __( 'Stack on tablets', 'lovecraft-blocks' ),
			)
		);

		register_block_style(
			'core/navigation',
			array(
				'name'  => 'lovecraft-blocks-navigation-slash-separator',
				'label' => __( 'Separate desktop menu items with slash', 'lovecraft-blocks' ),
			)
		);

		register_block_style(
			'core/post-excerpt',
			array(
				'name'  => 'lovecraft-blocks-clamp-lines-2',
				'label' => __( 'Clamp: 2 lines', 'lovecraft-blocks' ),
			)
		);

		register_block_style(
			'core/post-excerpt',
			array(
				'name'  => 'lovecraft-blocks-clamp-lines-3',
				'label' => __( 'Clamp: 3 lines', 'lovecraft-blocks' ),
			)
		);

		register_block_style(
			'core/post-featured-image',
			array(
				'name'  => 'lovecraft-blocks-featured-image-placeholder',
				'label' => __( 'Placeholder', 'lovecraft-blocks' ),
			)
		);

		register_block_style(
			'core/post-featured-image',
			array(
				'name'  => 'lovecraft-blocks-featured-image-zoom',
				'label' => __( 'Zoom on hover', 'lovecraft-blocks' ),
			)
		);

		register_block_style(
			'core/cover',
			array(
				'name'  => 'lovecraft-blocks-cover-parallax',
				'label' => __( 'Parallax', 'lovecraft-blocks' ),
			)
		);

		register_block_style(
			'core/post-template',
			array(
				'name'  => 'lovecraft-blocks-posts-clickable',
				'label' => __( 'Clickable items', 'lovecraft-blocks' ),
			)
		);

		register_block_style(
			'core/post-template',
			array(
				'name'  => 'lovecraft-blocks-posts-separated-clickable',
				'label' => __( 'Separated, clickable items', 'lovecraft-blocks' ),
			)
		);

		register_block_style(
			array( 'core/archives', 'core/categories', 'core/page-list' ),
			array(
				'name'  => 'lovecraft-blocks-list-separated',
				'label' => __( 'Separated items', 'lovecraft-blocks' ),
			)
		);
	}
endif;

add_action( 'init', 'lovecraft_blocks_block_styles' );


/**
 * Output a placeholder for featured images without an image.
 */
if ( ! function_exists( 'lovecraft_blocks_featured_image_placeholder' ) ) :
	/**
	 * Wrap the render callback of the Post Featured Image block, so a block with the Placeholder block style outputs an
	 * empty figure when the post has no featured image, instead of nothing. The figure keeps the block's aspect ratio,
	 * width, height, border and link, and the block style's stylesheet gives it a background, so lists of posts stay
	 * aligned.
	 *
	 * @since Lovecraft Blocks 1.0
	 *
	 * @param array  $args       The block type arguments.
	 * @param string $block_type The block type name, including namespace.
	 * @return array The filtered block type arguments.
	 */
	function lovecraft_blocks_featured_image_placeholder( $args, $block_type ) {

		if ( 'core/post-featured-image' !== $block_type || empty( $args['render_callback'] ) ) {
			return $args;
		}

		$render_callback = $args['render_callback'];

		$args['render_callback'] = static function ( $attributes, $content, $block ) use ( $render_callback ) {

			$output = call_user_func( $render_callback, $attributes, $content, $block );

			$class_name = $attributes['className'] ?? '';

			if ( $output || ! isset( $block->context['postId'] ) || ! str_contains( $class_name, 'is-style-lovecraft-blocks-featured-image-placeholder' ) ) {
				return $output;
			}

			$border = function_exists( 'get_block_core_post_featured_image_border_attributes' ) ? get_block_core_post_featured_image_border_attributes( $attributes ) : array();
			$styles = array();

			if ( ! empty( $attributes['aspectRatio'] ) && 'auto' !== $attributes['aspectRatio'] ) {
				$styles[] = 'aspect-ratio:' . $attributes['aspectRatio'];
			}

			foreach ( array( 'width', 'height' ) as $dimension ) {
				if ( ! empty( $attributes[ $dimension ] ) ) {
					$styles[] = $dimension . ':' . $attributes[ $dimension ];
				}
			}

			$wrapper_attributes = get_block_wrapper_attributes(
				array(
					'aria-hidden' => 'true',
					'class'       => 'is-placeholder',
					'style'       => safecss_filter_attr( implode( ';', array_filter( $styles ) ) ),
				)
			);

			// The block's border settings also apply to its overlay element, including those for phones and tablets.
			$box = sprintf(
				'<span class="%1$s" style="%2$s"></span>',
				esc_attr( trim( 'wp-block-post-featured-image__overlay ' . ( $border['class'] ?? '' ) ) ),
				esc_attr( safecss_filter_attr( $border['style'] ?? '' ) )
			);

			// Link the placeholder like the image, but leave it out of the tab order and to screen readers, since the
			// post title next to it has the same link.
			$link = '';

			if ( ! empty( $attributes['isLink'] ) ) {
				$link = sprintf(
					'<a href="%1$s" target="%2$s"%3$s tabindex="-1"></a>',
					esc_url( get_the_permalink( $block->context['postId'] ) ),
					esc_attr( $attributes['linkTarget'] ?? '_self' ),
					! empty( $attributes['rel'] ) ? ' rel="' . esc_attr( $attributes['rel'] ) . '"' : ''
				);
			}

			return "<figure {$wrapper_attributes}>{$box}{$link}</figure>";
		};

		return $args;
	}
endif;

add_filter( 'register_block_type_args', 'lovecraft_blocks_featured_image_placeholder', 10, 2 );


/**
 * Show the site's header image in Cover blocks with the class lovecraft-blocks-header-image-when-empty, when the post has no
 * featured image.
 *
 * It comes from the template part, so it only has to be changed in one place.
 *
 * @since Lovecraft Blocks 1.0
 *
 * @param string $block_content The block content.
 * @param array  $block         The full block, including name and attributes.
 * @return string The block content, or the header image.
 */
function lovecraft_blocks_cover_header_image( $block_content, $block ) {
	if ( ! str_contains( $block['attrs']['className'] ?? '', 'lovecraft-blocks-header-image-when-empty' ) || has_post_thumbnail() ) {
		return $block_content;
	}

	return do_blocks( '<!-- wp:template-part {"slug":"header-image"} /-->' );
}
add_filter( 'render_block_core/cover', 'lovecraft_blocks_cover_header_image', 10, 2 );


/**
 * Zoom on hover: give the link the same corners as the image, so the image keeps its shape when it zooms.
 *
 * Only for corners set on the block. The theme's default is in post-featured-image.css.
 *
 * @since Lovecraft Blocks 1.0
 *
 * @param string $block_content The block content.
 * @param array  $block         The parsed block.
 * @return string The filtered block content.
 */
function lovecraft_blocks_featured_image_zoom_corners( $block_content, $block ) {
	if ( ! str_contains( $block['attrs']['className'] ?? '', 'is-style-lovecraft-blocks-featured-image-zoom' ) ) {
		return $block_content;
	}

	$tags = new WP_HTML_Tag_Processor( $block_content );
	if ( ! $tags->next_tag( 'a' ) ) {
		return $block_content;
	}
	$tags->set_bookmark( 'link' );

	if ( $tags->next_tag( 'img' ) && preg_match_all( '/border-(?:[a-z]+-[a-z]+-)?radius:[^;]+/', (string) $tags->get_attribute( 'style' ), $corners ) ) {
		$tags->seek( 'link' );
		$style = rtrim( (string) $tags->get_attribute( 'style' ), '; ' );
		$tags->set_attribute( 'style', ltrim( $style . ';' . implode( ';', $corners[0] ), ';' ) );
	}

	return $tags->get_updated_html();
}
add_filter( 'render_block_core/post-featured-image', 'lovecraft_blocks_featured_image_zoom_corners', 10, 2 );


/**
 * Register the template part area for the header image on posts and pages.
 */
if ( ! function_exists( 'lovecraft_blocks_template_part_areas' ) ) :
	/**
	 * Add an area for the image on posts and pages, so the Site Editor shows the choices for it under Design.
	 *
	 * @since Lovecraft Blocks 1.0
	 *
	 * @param array $areas The template part areas.
	 * @return array The filtered template part areas.
	 */
	function lovecraft_blocks_template_part_areas( $areas ) {

		$areas[] = array(
			'area'        => 'post-header-image',
			'area_tag'    => 'div',
			'label'       => _x( 'Post header image', 'Template part area', 'lovecraft-blocks' ),
			'description' => __( 'The image below the header on posts and pages, with the content lying over it.', 'lovecraft-blocks' ),
			'icon'        => 'header',
		);

		return $areas;
	}
endif;

add_filter( 'default_wp_template_part_areas', 'lovecraft_blocks_template_part_areas' );


/**
 * Register icons.
 */
if ( ! function_exists( 'lovecraft_blocks_icons' ) ) :
	/**
	 * Register the theme's icons in their own collection, for the Icon block. The stylesheets use the same files as masks.
	 *
	 * @since Lovecraft Blocks 1.0
	 * @return void
	 */
	function lovecraft_blocks_icons() {

		wp_register_icon_collection(
			'lovecraft-blocks',
			array(
				'label' => __( 'Lovecraft Blocks', 'lovecraft-blocks' ),
			)
		);

		$lovecraft_blocks_icons = array(
			'arrow-left'  => __( 'Arrow left', 'lovecraft-blocks' ),
			'arrow-right' => __( 'Arrow right', 'lovecraft-blocks' ),
			'arrow-up'    => __( 'Arrow up', 'lovecraft-blocks' ),
			'comment'     => __( 'Comment', 'lovecraft-blocks' ),
			'quote'       => __( 'Quotation mark', 'lovecraft-blocks' ),
			'slash'       => __( 'Slash', 'lovecraft-blocks' ),
			'star'        => __( 'Star', 'lovecraft-blocks' ),
		);

		foreach ( $lovecraft_blocks_icons as $icon_name => $label ) {
			wp_register_icon(
				'lovecraft-blocks/' . $icon_name,
				array(
					'label'     => $label,
					'file_path' => get_template_directory() . '/assets/icons/' . $icon_name . '.svg',
				)
			);
		}
	}
endif;

add_action( 'init', 'lovecraft_blocks_icons' );


/**
 * Register pattern categories.
 */
if ( ! function_exists( 'lovecraft_blocks_pattern_categories' ) ) :
	/**
	 * Register the pattern categories: one with all of the theme's patterns, and one for the widget patterns (the sidebar
	 * and footer sections, which users can insert anywhere).
	 *
	 * @since Lovecraft Blocks 1.0
	 * @return void
	 */
	function lovecraft_blocks_pattern_categories() {

		register_block_pattern_category(
			'lovecraft-blocks',
			array(
				'label'       => _x( 'Lovecraft Blocks', 'Block pattern category', 'lovecraft-blocks' ),
				'description' => __( 'All the patterns that come with the Lovecraft Blocks theme.', 'lovecraft-blocks' ),
			)
		);

		register_block_pattern_category(
			'lovecraft-blocks-widgets',
			array(
				'label'       => _x( 'Widgets', 'Block pattern category', 'lovecraft-blocks' ),
				'description' => __( 'Small sections for the sidebar and footer, like an introduction, recent posts, tags and a newsletter signup.', 'lovecraft-blocks' ),
			)
		);
	}
endif;

add_action( 'init', 'lovecraft_blocks_pattern_categories' );


/**
 * Enqueue block stylesheets.
 */
if ( ! function_exists( 'lovecraft_blocks_block_stylesheets' ) ) :
	/**
	 * Enqueue custom block stylesheets
	 *
	 * @since Lovecraft Blocks 1.0
	 * @return void
	 */
	function lovecraft_blocks_block_stylesheets() {

		$theme_version = wp_get_theme( get_template() )->get( 'Version' );

		/* BLOCKS */

		$lovecraft_blocks_styled_blocks = array(
			'core/accordion-heading'    => 'accordion-heading',
			'core/avatar'               => 'avatar',
			'core/breadcrumbs'          => 'breadcrumbs',
			'core/button'               => 'button',
			'core/calendar'             => 'calendar',
			'core/columns'              => 'columns',
			'core/comments'             => 'comments',
			'core/comments-pagination'  => 'comments-pagination',
			'core/cover'                => 'cover',
			'core/details'              => 'details',
			'core/file'                 => 'file',
			'core/latest-comments'      => 'latest-comments',
			'core/latest-posts'         => 'latest-posts',
			'core/navigation'           => 'navigation',
			'core/playlist'             => 'playlist',
			'core/post-comments-form'   => 'post-comments-form',
			'core/post-comments-link'   => 'post-comments-link',
			'core/post-excerpt'         => 'post-excerpt',
			'core/post-featured-image'  => 'post-featured-image',
			'core/post-navigation-link' => 'post-navigation-link',
			'core/post-template'        => 'post-template',
			'core/post-terms'           => 'post-terms',
			'core/pullquote'            => 'pullquote',
			'core/query-pagination'     => 'query-pagination',
			'core/rss'                  => 'rss',
			'core/search'               => 'search',
			'core/separator'            => 'separator',
			'core/tab-list'             => 'tab-list',
			'core/table'                => 'table',
			'core/tag-cloud'            => 'tag-cloud',
			'core/term-count'           => 'term-count',
			'core/term-template'        => 'term-template',
		);

		foreach ( $lovecraft_blocks_styled_blocks as $block_name_with_namespace => $block_name ) {
			wp_enqueue_block_style(
				$block_name_with_namespace,
				array(
					'handle' => 'lovecraft-blocks-' . $block_name,
					'src'    => get_template_directory_uri() . '/assets/css/blocks/' . $block_name . '.css',
					'path'   => get_template_directory() . '/assets/css/blocks/' . $block_name . '.css',
					'ver'    => $theme_version,
				)
			);
		}

		/* DROPDOWNS */

		foreach ( array( 'core/archives', 'core/categories' ) as $block_name_with_namespace ) {
			wp_enqueue_block_style(
				$block_name_with_namespace,
				array(
					'handle' => 'lovecraft-blocks-dropdown',
					'src'    => get_template_directory_uri() . '/assets/css/dropdown.css',
					'path'   => get_template_directory() . '/assets/css/dropdown.css',
					'ver'    => $theme_version,
				)
			);
		}

		/* BLOCK STYLES */

		foreach ( array( 'core/archives', 'core/categories', 'core/page-list' ) as $block_name_with_namespace ) {
			wp_enqueue_block_style(
				$block_name_with_namespace,
				array(
					'handle' => 'lovecraft-blocks-list-separated',
					'src'    => get_template_directory_uri() . '/assets/css/block-styles/list-separated.css',
					'path'   => get_template_directory() . '/assets/css/block-styles/list-separated.css',
					'ver'    => $theme_version,
				)
			);
		}
	}
endif;

add_action( 'init', 'lovecraft_blocks_block_stylesheets' );


/**
 * Get the copyright text for the footer, with the current year.
 *
 * @since Lovecraft Blocks 1.0
 * @return string
 */
function lovecraft_blocks_get_copyright() {
	/* translators: %s: Current year. */
	return sprintf( _x( '© %s', 'Copyright notice in the footer', 'lovecraft-blocks' ), wp_date( 'Y' ) );
}


/**
 * Get the text of the label on the post author's own comments.
 *
 * @since Lovecraft Blocks 1.0
 * @return string The label.
 */
function lovecraft_blocks_get_comment_author_label_text() {
	return _x( 'Author', 'Label on comments by the author of the post', 'lovecraft-blocks' );
}


/**
 * Get the label for a comment, or an empty string if it isn't by the author of the post.
 *
 * @since Lovecraft Blocks 1.0
 *
 * @param array    $source_args    The arguments of the binding.
 * @param WP_Block $block_instance The block instance.
 * @return string The label.
 */
function lovecraft_blocks_get_comment_author_label( $source_args, $block_instance ) {
	$comment = get_comment( $block_instance->context['commentId'] ?? 0 );

	if ( ! $comment || ! $comment->user_id ) {
		return '';
	}

	return (int) get_post_field( 'post_author', $comment->comment_post_ID ) === (int) $comment->user_id ? lovecraft_blocks_get_comment_author_label_text() : '';
}


/**
 * Get the text formats for the post byline, with and without the author.
 *
 * @since Lovecraft Blocks 1.0
 * @return array The formats.
 */
function lovecraft_blocks_get_post_byline_formats() {
	return array(
		/* translators: 1: Name of the post author, 2: Publish date. */
		'authorAndDate' => _x( 'Posted by %1$s on %2$s', 'Post author and date', 'lovecraft-blocks' ),
		/* translators: %s: Publish date. */
		'date'          => _x( 'Posted on %s', 'Post date', 'lovecraft-blocks' ),
	);
}


/**
 * Get the byline for a post: "Posted by [author] on [date]", with links to the author's posts and the post.
 *
 * Without an author, or with "showAuthor" set to false in the binding, it's "Posted on [date]".
 *
 * @since Lovecraft Blocks 1.0
 *
 * @param array    $source_args    The arguments of the binding.
 * @param WP_Block $block_instance The block instance.
 * @return string The byline.
 */
function lovecraft_blocks_get_post_byline( $source_args, $block_instance ) {
	$post = get_post( $block_instance->context['postId'] ?? 0 );

	if ( ! $post ) {
		return '';
	}

	$formats = lovecraft_blocks_get_post_byline_formats();
	$author  = post_type_supports( $post->post_type, 'author' ) ? get_the_author_meta( 'display_name', (int) $post->post_author ) : '';
	$date    = sprintf(
		'<a href="%1$s"><time datetime="%2$s">%3$s</time></a>',
		esc_url( get_permalink( $post ) ),
		esc_attr( get_the_date( 'c', $post ) ),
		esc_html( get_the_date( '', $post ) )
	);

	if ( ! $author || false === ( $source_args['showAuthor'] ?? true ) ) {
		return sprintf( esc_html( $formats['date'] ), $date );
	}

	$author = sprintf( '<a href="%1$s">%2$s</a>', esc_url( get_author_posts_url( (int) $post->post_author ) ), esc_html( $author ) );

	return sprintf( esc_html( $formats['authorAndDate'] ), $author, $date );
}


/**
 * Get the caption of a post's featured image, or of the first image in the content if it doesn't have one.
 *
 * It's the image the Featured Image block shows when it's set to use the first image in the post.
 *
 * @since Lovecraft Blocks 1.0
 *
 * @param array    $source_args    The arguments of the binding.
 * @param WP_Block $block_instance The block instance.
 * @return string The caption, or an empty string.
 */
function lovecraft_blocks_get_post_image_caption( $source_args, $block_instance ) {
	$post = get_post( $block_instance->context['postId'] ?? 0 );

	if ( ! $post || post_password_required( $post ) ) {
		return '';
	}

	if ( has_post_thumbnail( $post ) ) {
		return (string) get_the_post_thumbnail_caption( $post );
	}

	// The first image, with the caption that follows it in an Image block or a caption shortcode.
	if ( ! preg_match( '#<img\b[^>]*>(?:\s*</a>)?\s*(?:<figcaption\b[^>]*>(?P<block>.*?)</figcaption>|(?P<shortcode>[^\[<]*)\[/caption\])?#s', $post->post_content, $matches ) ) {
		return '';
	}

	$caption = trim( $matches['shortcode'] ?? $matches['block'] ?? '' );

	// Images without a caption in the post can have one in the media library.
	if ( '' === $caption && preg_match( '/\bwp-image-(\d+)\b/', $matches[0], $image ) ) {
		$caption = (string) wp_get_attachment_caption( (int) $image[1] );
	}

	return $caption;
}


/**
 * Get the type of archive for the label above the archive title, like "Category" or "Month".
 *
 * It's the prefix of the archive title, without the colon, so it follows the site's language and changes made with the
 * get_the_archive_title_prefix filter. Archives without a prefix don't have a label.
 *
 * @since Lovecraft Blocks 1.0
 * @return string
 */
function lovecraft_blocks_get_archive_label() {
	if ( ! is_archive() ) {
		return '';
	}

	$label = '';
	$save  = function ( $prefix ) use ( &$label ) {
		$label = (string) $prefix;
		return $prefix;
	};

	add_filter( 'get_the_archive_title_prefix', $save, PHP_INT_MAX );
	get_the_archive_title();
	remove_filter( 'get_the_archive_title_prefix', $save, PHP_INT_MAX );

	// Some languages have a space before the colon.
	return (string) preg_replace( '/(?:\s|&nbsp;)*[:\x{FF1A}]\s*$/u', '', $label );
}


/**
 * Get the number of search results for the label above the search term, like "5 search results".
 *
 * @since Lovecraft Blocks 1.0
 * @return string
 */
function lovecraft_blocks_get_search_results_count() {
	global $wp_query;

	$count = is_search() ? (int) $wp_query->found_posts : 0;

	if ( ! $count ) {
		return __( 'No search results', 'lovecraft-blocks' );
	}

	/* translators: %s: The number of search results. */
	return sprintf( _n( '%s search result', '%s search results', $count, 'lovecraft-blocks' ), number_format_i18n( $count ) );
}


/**
 * Get the search term for the title of the search results, in quotation marks.
 *
 * @since Lovecraft Blocks 1.0
 * @return string
 */
function lovecraft_blocks_get_search_term() {
	$search_term = get_search_query();

	if ( '' === trim( $search_term ) ) {
		return __( 'All posts', 'lovecraft-blocks' );
	}

	/* translators: %s: The search term. */
	return sprintf( _x( '“%s”', 'Search term', 'lovecraft-blocks' ), $search_term );
}


/**
 * Get the author and date of a comment as one sentence, with links to the author's website and to the comment.
 *
 * The words around the author and date are in an element of their own. They're hidden on phones, where the author and the
 * date are on separate rows (see comments.css).
 *
 * @since Lovecraft Blocks 1.0
 *
 * @param string $author The author, as HTML.
 * @param string $date   The date, as HTML.
 * @return string The sentence.
 */
function lovecraft_blocks_format_comment_byline( $author, $date ) {
	/* translators: 1: Name of the comment author, 2: Date of the comment. */
	$format = _x( '%1$s on %2$s', 'Comment author and date', 'lovecraft-blocks' );
	$format = preg_replace( '/(?:^|(?<=\$s))((?:(?!%\d\$s).)+)/su', '<span class="lovecraft-blocks-comment-byline-text">$1</span>', esc_html( $format ) );

	return sprintf( $format, '<strong>' . $author . '</strong>', $date );
}


/**
 * Get the author and date of the current comment, for the block binding.
 *
 * @since Lovecraft Blocks 1.0
 *
 * @param array    $source_args    The arguments of the binding.
 * @param WP_Block $block_instance The block instance.
 * @return string The byline.
 */
function lovecraft_blocks_get_comment_byline( $source_args, $block_instance ) {
	$comment = get_comment( $block_instance->context['commentId'] ?? 0 );

	if ( ! $comment ) {
		return '';
	}

	$author     = esc_html( wp_strip_all_tags( get_comment_author( $comment ) ) );
	$author_url = get_comment_author_url( $comment );
	$commenter  = wp_get_current_commenter();

	// Like the Comment Author Name block, comments that wait for approval only have a link for those who have commented.
	if ( $author_url && ( '0' !== $comment->comment_approved || ! empty( $commenter['comment_author'] ) ) ) {
		$author = sprintf( '<a rel="external nofollow ugc" href="%1$s">%2$s</a>', esc_url( $author_url ), $author );
	}

	$date = sprintf(
		'<a href="%1$s"><time datetime="%2$s">%3$s</time></a>',
		esc_url( get_comment_link( $comment ) ),
		esc_attr( get_comment_date( 'c', $comment ) ),
		esc_html( get_comment_date( '', $comment ) )
	);

	return lovecraft_blocks_format_comment_byline( $author, $date );
}


/**
 * Register the theme's block bindings sources: the copyright text, so the year in the footer stays current after the footer
 * is edited, the label on the post author's comments, the author and date of posts and comments as one sentence, the caption of the
 * post's image, the type of archive, the number of search results and the search term.
 *
 * @since Lovecraft Blocks 1.0
 * @return void
 */
function lovecraft_blocks_register_block_bindings() {
	register_block_bindings_source(
		'lovecraft-blocks/copyright',
		array(
			'label'              => __( 'Copyright', 'lovecraft-blocks' ),
			'get_value_callback' => 'lovecraft_blocks_get_copyright',
		)
	);

	register_block_bindings_source(
		'lovecraft-blocks/comment-author-label',
		array(
			'label'              => __( 'Label on the post author’s comments', 'lovecraft-blocks' ),
			'get_value_callback' => 'lovecraft_blocks_get_comment_author_label',
			'uses_context'       => array( 'commentId' ),
		)
	);

	register_block_bindings_source(
		'lovecraft-blocks/comment-byline',
		array(
			'label'              => __( 'Comment author and date', 'lovecraft-blocks' ),
			'get_value_callback' => 'lovecraft_blocks_get_comment_byline',
			'uses_context'       => array( 'commentId' ),
		)
	);

	register_block_bindings_source(
		'lovecraft-blocks/post-byline',
		array(
			'label'              => __( 'Post author and date', 'lovecraft-blocks' ),
			'get_value_callback' => 'lovecraft_blocks_get_post_byline',
			'uses_context'       => array( 'postId', 'postType' ),
		)
	);

	register_block_bindings_source(
		'lovecraft-blocks/post-image-caption',
		array(
			'label'              => __( 'Caption of the post’s image', 'lovecraft-blocks' ),
			'get_value_callback' => 'lovecraft_blocks_get_post_image_caption',
			'uses_context'       => array( 'postId', 'postType' ),
		)
	);

	register_block_bindings_source(
		'lovecraft-blocks/archive-label',
		array(
			'label'              => __( 'Type of archive', 'lovecraft-blocks' ),
			'get_value_callback' => 'lovecraft_blocks_get_archive_label',
		)
	);

	register_block_bindings_source(
		'lovecraft-blocks/search-results-count',
		array(
			'label'              => __( 'Number of search results', 'lovecraft-blocks' ),
			'get_value_callback' => 'lovecraft_blocks_get_search_results_count',
		)
	);

	register_block_bindings_source(
		'lovecraft-blocks/search-term',
		array(
			'label'              => __( 'Search term', 'lovecraft-blocks' ),
			'get_value_callback' => 'lovecraft_blocks_get_search_term',
		)
	);
}
add_action( 'init', 'lovecraft_blocks_register_block_bindings' );


/**
 * Enqueue the script that shows the theme's block bindings values in the editor.
 *
 * @since Lovecraft Blocks 1.0
 * @return void
 */
function lovecraft_blocks_enqueue_block_bindings_script() {
	wp_enqueue_script( 'lovecraft-blocks-block-bindings', get_template_directory_uri() . '/assets/js/block-bindings.js', array( 'wp-blocks', 'wp-date', 'wp-escape-html' ), wp_get_theme( get_template() )->get( 'Version' ), true );
	$values = array(
		'archiveLabel'       => _x( 'Type of archive', 'Placeholder in the editor', 'lovecraft-blocks' ),
		'copyright'          => lovecraft_blocks_get_copyright(),
		'commentAuthorLabel' => lovecraft_blocks_get_comment_author_label_text(),
		'commentByline'      => lovecraft_blocks_format_comment_byline( '%1$s', '%2$s' ),
		'dateFormat'         => get_option( 'date_format' ),
		'imageCaption'       => _x( 'Image caption', 'Placeholder in the editor', 'lovecraft-blocks' ),
		'searchResultsCount' => _x( 'Number of search results', 'Placeholder in the editor', 'lovecraft-blocks' ),
		'searchTerm'         => _x( '“Search term”', 'Placeholder in the editor', 'lovecraft-blocks' ),
		'postByline'         => array_merge(
			lovecraft_blocks_get_post_byline_formats(),
			array(
				'authorPlaceholder' => _x( 'Author', 'Placeholder in the editor', 'lovecraft-blocks' ),
				'datePlaceholder'   => _x( 'Date', 'Placeholder in the editor', 'lovecraft-blocks' ),
			)
		),
	);

	wp_add_inline_script( 'lovecraft-blocks-block-bindings', 'window.lovecraftBlocksBindings = ' . wp_json_encode( $values ) . ';', 'before' );
}
add_action( 'enqueue_block_editor_assets', 'lovecraft_blocks_enqueue_block_bindings_script' );


/**
 * Give the heading font size classes the typography of the matching heading level.
 *
 * Elements with a .has-heading-{level}-font-size class get the typography of that heading level from the global
 * styles (theme.json merged with changes made in the Site Editor), except the font size, which the class sets. The
 * Details summary gets the Heading 6 typography, font size included, and the header cells of tables and calendars and
 * the calendar caption get it except the font size. The styles are generated, so they stay in sync when the heading
 * styles change.
 *
 * @since Lovecraft Blocks 1.0
 * @return void
 */
function lovecraft_blocks_heading_font_size_styles() {

	$css = '';

	foreach ( range( 1, 6 ) as $level ) {

		// The shared heading styles, overridden by the styles for this level.
		$typography = array_merge(
			(array) wp_get_global_styles( array( 'elements', 'heading', 'typography' ) ),
			(array) wp_get_global_styles( array( 'elements', 'h' . $level, 'typography' ) )
		);

		// The Details summary gets all of the Heading 6 typography, font size included.
		if ( 6 === $level && $typography ) {
			$summary_styles = wp_style_engine_get_styles(
				array( 'typography' => $typography ),
				array( 'selector' => ':root :where(.wp-block-details summary)' )
			);

			if ( ! empty( $summary_styles['css'] ) ) {
				$css .= $summary_styles['css'];
			}

			// The header cells of tables and calendars, and the calendar caption, get the Heading 6 typography except the font
			// size, which follows the font size of the block. The calendar selector is stronger than :where(), to override the
			// font weight from Core.
			$table_styles = wp_style_engine_get_styles(
				array( 'typography' => array_diff_key( $typography, array( 'fontSize' => true ) ) ),
				array( 'selector' => ':root :where(.wp-block-calendar caption, .wp-block-table th), .wp-block-calendar table th' )
			);

			if ( ! empty( $table_styles['css'] ) ) {
				$css .= $table_styles['css'];
			}
		}

		// The class sets the font size.
		unset( $typography['fontSize'] );

		if ( ! $typography ) {
			continue;
		}

		$styles = wp_style_engine_get_styles(
			array( 'typography' => $typography ),
			array( 'selector' => ':root :where(.has-heading-' . $level . '-font-size)' )
		);

		if ( ! empty( $styles['css'] ) ) {
			$css .= $styles['css'];
		}

		// The post navigation label follows the Heading 6 weight, letter spacing and case, which style variations can change.
		if ( 6 === $level ) {
			$label_styles = wp_style_engine_get_styles(
				array( 'typography' => array_intersect_key( $typography, array_flip( array( 'fontWeight', 'letterSpacing', 'textTransform' ) ) ) ),
				array( 'selector' => ':root :where(.is-style-lovecraft-blocks-image-arrow .post-navigation-link__label, .is-style-lovecraft-blocks-image-arrow > a.block-editor-rich-text__editable)' )
			);

			if ( ! empty( $label_styles['css'] ) ) {
				$css .= $label_styles['css'];
			}
		}
	}

	if ( ! $css ) {
		return;
	}

	wp_register_style( 'lovecraft-blocks-heading-font-sizes', false, array(), wp_get_theme( get_template() )->get( 'Version' ) );
	wp_add_inline_style( 'lovecraft-blocks-heading-font-sizes', $css );
	wp_enqueue_style( 'lovecraft-blocks-heading-font-sizes' );
}
add_action( 'enqueue_block_assets', 'lovecraft_blocks_heading_font_size_styles' );


/**
 * Render the site title as a paragraph instead of a heading on all pages except the blog.
 *
 * On other pages, a static front page included, the page has its own main heading, like the post title or the archive
 * title. Only applies when the Site Title block uses its default heading level (H1), so a level chosen in the editor is
 * respected.
 *
 * @since Lovecraft Blocks 1.0
 *
 * @param string $block_content The block content.
 * @param array  $block         The full block, including name and attributes.
 * @return string The filtered block content.
 */
function lovecraft_blocks_site_title_tag( $block_content, $block ) {

	if ( is_home() ) {
		return $block_content;
	}

	if ( isset( $block['attrs']['level'] ) && 1 !== (int) $block['attrs']['level'] ) {
		return $block_content;
	}

	return preg_replace( array( '/^(\s*)<h1\b/', '/<\/h1>(\s*)$/' ), array( '$1<p', '</p>$1' ), $block_content );
}
add_filter( 'render_block_core/site-title', 'lovecraft_blocks_site_title_tag', 10, 2 );


/**
 * Make the site logo the main heading on the blog when it replaces the site title in the header.
 *
 * WordPress sets the site title as the image's alternative text, if it has none, so the heading has the same text as
 * the site title. A site title that is hidden on desktop doesn't count, since the centered header has one for phones.
 *
 * @since Lovecraft Blocks 1.0
 *
 * @param string $block_content The block content.
 * @param array  $block         The full block, including name and attributes.
 * @return string The filtered block content.
 */
function lovecraft_blocks_site_logo_heading( $block_content, $block ) {

	if ( ! is_home() || 'header' !== ( $block['attrs']['area'] ?? $block['attrs']['tagName'] ?? '' ) ) {
		return $block_content;
	}

	if ( preg_match( '/<h1\b(?![^>]*\bwp-block-hidden-desktop\b)/', $block_content ) ) {
		return $block_content;
	}

	return preg_replace( '/<div\b([^>]*\bwp-block-site-logo\b[^>]*)>(.*?)<\/div>/s', '<h1$1>$2</h1>', $block_content );
}
add_filter( 'render_block_core/template-part', 'lovecraft_blocks_site_logo_heading', 10, 2 );


/**
 * Bring the right menu along from a classic theme, like Lovecraft.
 *
 * Without menu locations, WordPress shows the newest menu in the Navigation block, and not the one the old theme used.
 * The location is only registered right after the switch, before WordPress maps the old theme's menus to it at the
 * default priority, so it doesn't add a Menus page to the admin.
 *
 * @since Lovecraft Blocks 1.0
 */
function lovecraft_blocks_map_classic_menu() {
	register_nav_menus( array( 'primary' => __( 'Primary Menu', 'lovecraft-blocks' ) ) );
}
add_action( 'after_switch_theme', 'lovecraft_blocks_map_classic_menu', 1 );


/**
 * Make the comment form title an H2.
 *
 * WordPress renders it as an H3, which skips a level on posts without an H2 in the content and no comments yet. As an
 * H2, it sits at the same level as the comments title above it, and it has the same size.
 *
 * @since Lovecraft Blocks 1.0
 *
 * @param array $defaults The default comment form arguments.
 * @return array The filtered comment form arguments.
 */
function lovecraft_blocks_comment_form_title( $defaults ) {
	$defaults['title_reply_before'] = '<h2 id="reply-title" class="comment-reply-title has-heading-2-font-size">';
	$defaults['title_reply_after']  = '</h2>';
	return $defaults;
}
add_filter( 'comment_form_defaults', 'lovecraft_blocks_comment_form_title' );


/**
 * Show only the number in the Comments Link block with the "Button with icon and count" style.
 *
 * The block's own text, like "2 comments on Post title", moves into screen reader text, so screen readers still hear
 * the full link text. The icon is drawn by the block style's stylesheet. The button is hidden when there are no comments.
 *
 * @since Lovecraft Blocks 1.0
 *
 * @param string   $block_content The block content.
 * @param array    $block         The full block, including name and attributes.
 * @param WP_Block $instance      The block instance.
 * @return string The filtered block content.
 */
function lovecraft_blocks_comments_link_count( $block_content, $block, $instance ) {

	if ( '' === $block_content || ! str_contains( $block['attrs']['className'] ?? '', 'is-style-lovecraft-blocks-comments-link-button' ) ) {
		return $block_content;
	}

	if ( empty( $instance->context['postId'] ) ) {
		return $block_content;
	}

	$comments_number = (int) get_comments_number( $instance->context['postId'] );

	if ( ! $comments_number ) {
		return '';
	}

	$count = number_format_i18n( $comments_number );

	return preg_replace_callback(
		'/(<a\b[^>]*>)(.*?)(<\/a>)/s',
		function ( $matches ) use ( $count ) {
			return $matches[1] . '<span aria-hidden="true">' . esc_html( $count ) . '</span><span class="screen-reader-text">' . esc_html( wp_strip_all_tags( $matches[2] ) ) . '</span>' . $matches[3];
		},
		$block_content,
		1
	);
}
add_filter( 'render_block_core/post-comments-link', 'lovecraft_blocks_comments_link_count', 10, 3 );


/**
 * Style the "more" link as a button, with "Continue reading" as its default text.
 *
 * The More block outputs a classic link with no block wrapper, so theme.json can't reach it. The element button class
 * gives it the button styles from the global styles, like in the classic theme. Custom text set in the More block is
 * kept. WordPress wraps only its default "(more…)" text in a span with an aria-label ("Continue reading [title]"), so
 * that span is how the default text is recognized, in any language. The aria-label stays.
 *
 * @since Lovecraft Blocks 1.0
 *
 * @param string $more_link      The "more" link markup.
 * @param string $more_link_text The text of the link.
 * @return string The filtered "more" link markup.
 */
function lovecraft_blocks_more_link( $more_link, $more_link_text ) {

	$more_link = str_replace( 'class="more-link"', 'class="more-link wp-element-button"', $more_link );

	if ( str_contains( $more_link_text, '<span aria-label=' ) ) {
		$more_link = preg_replace( '#(<span aria-label="[^"]*">).*?(</span>)#s', '${1}' . esc_html__( 'Continue reading', 'lovecraft-blocks' ) . '${2}', $more_link, 1 );
	}

	// WordPress only adds a paragraph around the link in posts without blocks. Without one, the link isn't aligned with the text.
	if ( has_blocks() ) {
		$more_link = '<p>' . $more_link . '</p>';
	}

	return $more_link;
}
add_filter( 'the_content_more_link', 'lovecraft_blocks_more_link', 10, 2 );


/**
 * Keep track of whether blocks are rendered inside the Post List Item template part.
 *
 * The part holds each post on the blog and archives, except those with a format that has a part of its own.
 *
 * @since Lovecraft Blocks 1.0
 *
 * @param int $change 1 when the part starts rendering, -1 when it's done, 0 to read the depth.
 * @return int How many Post List Item parts are being rendered.
 */
function lovecraft_blocks_post_list_item_depth( $change = 0 ) {
	static $depth = 0;

	$depth = max( 0, $depth + $change );
	return $depth;
}

/**
 * Note when the Post List Item template part starts rendering.
 *
 * @since Lovecraft Blocks 1.0
 *
 * @param string|null $pre_render   The pre-rendered content, or null.
 * @param array       $parsed_block The block being rendered.
 * @return string|null The unchanged pre-rendered content.
 */
function lovecraft_blocks_post_list_item_start( $pre_render, $parsed_block ) {
	if ( null === $pre_render && 'core/template-part' === $parsed_block['blockName'] && isset( $parsed_block['attrs']['slug'] ) && 'post-list-item' === $parsed_block['attrs']['slug'] ) {
		lovecraft_blocks_post_list_item_depth( 1 );
	}
	return $pre_render;
}
add_filter( 'pre_render_block', 'lovecraft_blocks_post_list_item_start', 11, 2 );

/**
 * Note when the Post List Item template part is done rendering.
 *
 * @since Lovecraft Blocks 1.0
 *
 * @param string $block_content The block content.
 * @param array  $block         The full block, including name and attributes.
 * @return string The unchanged block content.
 */
function lovecraft_blocks_post_list_item_end( $block_content, $block ) {
	if ( isset( $block['attrs']['slug'] ) && 'post-list-item' === $block['attrs']['slug'] ) {
		lovecraft_blocks_post_list_item_depth( -1 );
	}
	return $block_content;
}
add_filter( 'render_block_core/template-part', 'lovecraft_blocks_post_list_item_end', 10, 2 );

/**
 * Show the "Featured" label above the title only on sticky posts in post lists.
 *
 * The label is always visible in the Site Editor, so it can be selected and edited.
 *
 * @since Lovecraft Blocks 1.0
 *
 * @param string $block_content The block content.
 * @param array  $block         The full block, including name and attributes.
 * @return string The block content, or an empty string.
 */
function lovecraft_blocks_featured_label( $block_content, $block ) {
	if ( ! str_contains( $block['attrs']['className'] ?? '', 'lovecraft-blocks-featured-label' ) ) {
		return $block_content;
	}

	return lovecraft_blocks_post_list_item_depth() && is_sticky( get_the_ID() ) ? $block_content : '';
}
add_filter( 'render_block_core/paragraph', 'lovecraft_blocks_featured_label', 10, 2 );

/**
 * Show the author's biography in the archive header only on author archives.
 *
 * On other archives, the block would show the biography of the author of the first post.
 *
 * @since Lovecraft Blocks 1.0
 *
 * @param string $block_content The block content.
 * @param array  $block         The full block, including name and attributes.
 * @return string The block content, or an empty string.
 */
function lovecraft_blocks_archive_author_biography( $block_content, $block ) {
	if ( ! str_contains( $block['attrs']['className'] ?? '', 'lovecraft-blocks-archive-author-biography' ) ) {
		return $block_content;
	}

	return is_author() ? $block_content : '';
}
add_filter( 'render_block_core/post-author-biography', 'lovecraft_blocks_archive_author_biography', 10, 2 );

/**
 * Use a separate template part for posts with a post format, if there is one, so it can be edited in the Site Editor.
 *
 * The template part's slug is post-list-item-{format}. The theme has parts for Aside, Image, Quote and Status, and users and
 * child themes can add their own for the other formats. They replace the Post List Item template part in lists of posts.
 *
 * Core has a function on this hook, at priority 10, that always returns null. This one has to run after it, and before
 * lovecraft_blocks_post_list_item_start(), which skips posts that are already rendered.
 *
 * @since Lovecraft Blocks 1.0
 *
 * @param string|null $pre_render   The pre-rendered content, or null to render the block as usual.
 * @param array       $parsed_block The parsed block.
 * @return string|null The rendered template part for the format, or the unchanged value.
 */
function lovecraft_blocks_post_format_list_item( $pre_render, $parsed_block ) {

	if ( null !== $pre_render || 'core/template-part' !== $parsed_block['blockName'] || 'post-list-item' !== ( $parsed_block['attrs']['slug'] ?? '' ) ) {
		return $pre_render;
	}

	$format = get_post_format();

	if ( ! $format ) {
		return $pre_render;
	}

	// Image posts without an image to show look like all other posts.
	if ( 'image' === $format && ( post_password_required() || ( ! has_post_thumbnail() && ! lovecraft_blocks_first_content_image( get_post(), 'thumbnail', array() ) ) ) ) {
		return $pre_render;
	}

	// Formats without a template part of their own look like all other posts.
	static $has_part = array();

	$slug = 'post-list-item-' . $format;

	if ( ! isset( $has_part[ $slug ] ) ) {
		$has_part[ $slug ] = (bool) get_block_template( get_stylesheet() . '//' . $slug, 'wp_template_part' );
	}

	if ( ! $has_part[ $slug ] ) {
		return $pre_render;
	}

	return render_block(
		array(
			'blockName'    => 'core/template-part',
			'attrs'        => array( 'slug' => $slug ),
			'innerBlocks'  => array(),
			'innerHTML'    => '',
			'innerContent' => array(),
		)
	);
}
add_filter( 'pre_render_block', 'lovecraft_blocks_post_format_list_item', 10, 2 );


/**
 * Get the first image in a post's content, for posts without a featured image. The Featured Image block has the same
 * option, which the widget patterns use.
 *
 * @since Lovecraft Blocks 1.0
 *
 * @param WP_Post $post The post.
 * @param string  $size The image size, for images from the media library.
 * @param array   $attr The attributes for images from the media library.
 * @return string The image element, or an empty string.
 */
function lovecraft_blocks_first_content_image( $post, $size, $attr ) {

	$tags = new WP_HTML_Tag_Processor( $post->post_content );

	if ( post_password_required( $post ) || ! $tags->next_tag( 'img' ) ) {
		return '';
	}

	// Images from the media library have their ID in a class name, so they can be loaded in the right size.
	if ( preg_match( '/\bwp-image-(\d+)\b/', (string) $tags->get_attribute( 'class' ), $matches ) ) {
		$image = wp_get_attachment_image( (int) $matches[1], $size, false, $attr );
		if ( $image ) {
			return $image;
		}
	}

	$src = $tags->get_attribute( 'src' );

	return is_string( $src ) && '' !== $src ? sprintf( '<img src="%s" alt="" loading="lazy" decoding="async">', esc_url( $src ) ) : '';
}


/**
 * Add an image to Post Navigation Link blocks with the "Image and arrow" style: the featured image, or the first image
 * in the content. Posts without images get an empty box, so the links stay aligned.
 *
 * @since Lovecraft Blocks 1.0
 *
 * @param string $block_content The block content.
 * @param array  $block         The parsed block.
 * @return string The filtered block content.
 */
function lovecraft_blocks_post_navigation_image( $block_content, $block ) {

	if ( ! str_contains( $block['attrs']['className'] ?? '', 'is-style-lovecraft-blocks-image-arrow' ) || ! str_contains( $block_content, '<a ' ) ) {
		return $block_content;
	}

	// The same post as the block links to.
	$previous = 'previous' === ( $block['attrs']['type'] ?? 'next' );
	$taxonomy = $block['attrs']['taxonomy'] ?? '';
	$post     = get_adjacent_post( (bool) $taxonomy, '', $previous, $taxonomy ? $taxonomy : 'category' );
	$attr     = array(
		'alt'   => '',
		'sizes' => '132px',
	);
	$image    = $post ? get_the_post_thumbnail( $post, 'medium', $attr ) : '';

	if ( ! $image && $post ) {
		$image = lovecraft_blocks_first_content_image( $post, 'medium', $attr );
	}

	$image = '<span class="post-navigation-link__image">' . $image . '</span>';

	return preg_replace_callback(
		'/<a\b[^>]*>/',
		function ( $matches ) use ( $image ) {
			return $matches[0] . $image;
		},
		$block_content,
		1
	);
}
add_filter( 'render_block_core/post-navigation-link', 'lovecraft_blocks_post_navigation_image', 10, 2 );
