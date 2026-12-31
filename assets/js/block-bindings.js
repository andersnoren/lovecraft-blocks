/**
 * Show the values of the theme's block bindings sources in the editor.
 */
( function () {
	if ( ! window.wp || ! wp.blocks || ! wp.blocks.registerBlockBindingsSource ) {
		return;
	}

	wp.blocks.registerBlockBindingsSource( {
		name: 'lovecraft-blocks/copyright',
		getValues: function ( args ) {
			var values = {};
			Object.keys( args.bindings ).forEach( function ( attribute ) {
				values[ attribute ] = window.lovecraftBlocksBindings ? window.lovecraftBlocksBindings.copyright : '';
			} );
			return values;
		},
	} );

	// Shown on all comments in the editor, so the block can be selected and styled. On the site, only the post author's have it.
	wp.blocks.registerBlockBindingsSource( {
		name: 'lovecraft-blocks/comment-author-label',
		getValues: function ( args ) {
			var values = {};
			Object.keys( args.bindings ).forEach( function ( attribute ) {
				values[ attribute ] = window.lovecraftBlocksBindings ? window.lovecraftBlocksBindings.commentAuthorLabel : '';
			} );
			return values;
		},
	} );

	// Shows the author and date of the comment, or the words "Author" and "Date" for the placeholder comments in templates.
	wp.blocks.registerBlockBindingsSource( {
		name: 'lovecraft-blocks/comment-byline',
		getValues: function ( args ) {
			var values = {};
			var settings = window.lovecraftBlocksBindings;
			var id = args.context ? parseInt( args.context.commentId, 10 ) : 0;
			var comment = id > 0 ? args.select( 'core' ).getEntityRecord( 'root', 'comment', id ) : null;

			Object.keys( args.bindings ).forEach( function ( attribute ) {
				if ( ! settings ) {
					values[ attribute ] = '';
					return;
				}

				var author = wp.escapeHtml.escapeHTML( comment && comment.author_name ? comment.author_name : settings.postByline.authorPlaceholder );
				var date = wp.escapeHtml.escapeHTML( comment && comment.date ? wp.date.dateI18n( settings.dateFormat, comment.date ) : settings.postByline.datePlaceholder );

				values[ attribute ] = settings.commentByline
					.replace( '%1$s', function () { return author; } )
					.replace( '%2$s', function () { return '<a href="#">' + date + '</a>'; } );
			} );
			return values;
		},
	} );

	// Shows the author and date of the post. In templates without a post to show, it has the words "Author" and "Date" instead.
	wp.blocks.registerBlockBindingsSource( {
		name: 'lovecraft-blocks/post-byline',
		getValues: function ( args ) {
			var values = {};
			var strings = window.lovecraftBlocksBindings ? window.lovecraftBlocksBindings.postByline : null;
			var context = args.context || {};
			var post = context.postId && context.postType ? args.select( 'core' ).getEditedEntityRecord( 'postType', context.postType, context.postId ) : null;
			var user = post && post.author ? args.select( 'core' ).getUser( post.author, { context: 'view' } ) : null;

			function link( text ) {
				return '<a href="#">' + wp.escapeHtml.escapeHTML( text ) + '</a>';
			}

			Object.keys( args.bindings ).forEach( function ( attribute ) {
				if ( ! strings ) {
					values[ attribute ] = '';
					return;
				}

				var bindingArgs = args.bindings[ attribute ].args || {};
				var date = link( post && post.date ? wp.date.dateI18n( window.lovecraftBlocksBindings.dateFormat, post.date ) : strings.datePlaceholder );
				var author = link( user && user.name ? user.name : strings.authorPlaceholder );

				values[ attribute ] = false === bindingArgs.showAuthor
					? strings.date.replace( '%s', function () { return date; } )
					: strings.authorAndDate.replace( '%1$s', function () { return author; } ).replace( '%2$s', function () { return date; } );
			} );
			return values;
		},
	} );

	// Shows the caption of the featured image, or the words "Image caption" if there isn't one.
	wp.blocks.registerBlockBindingsSource( {
		name: 'lovecraft-blocks/post-image-caption',
		getValues: function ( args ) {
			var values = {};
			var context = args.context || {};
			var post = context.postId && context.postType ? args.select( 'core' ).getEditedEntityRecord( 'postType', context.postType, context.postId ) : null;
			var image = post && post.featured_media ? args.select( 'core' ).getEntityRecord( 'postType', 'attachment', post.featured_media ) : null;
			var caption = image && image.caption ? image.caption.raw : '';

			Object.keys( args.bindings ).forEach( function ( attribute ) {
				values[ attribute ] = caption || ( window.lovecraftBlocksBindings ? window.lovecraftBlocksBindings.imageCaption : '' );
			} );
			return values;
		},
	} );

	// The archive and search templates have no archive or search to show in the editor, so these three show a placeholder.
	wp.blocks.registerBlockBindingsSource( {
		name: 'lovecraft-blocks/archive-label',
		getValues: function ( args ) {
			var values = {};
			Object.keys( args.bindings ).forEach( function ( attribute ) {
				values[ attribute ] = window.lovecraftBlocksBindings ? window.lovecraftBlocksBindings.archiveLabel : '';
			} );
			return values;
		},
	} );

	wp.blocks.registerBlockBindingsSource( {
		name: 'lovecraft-blocks/search-results-count',
		getValues: function ( args ) {
			var values = {};
			Object.keys( args.bindings ).forEach( function ( attribute ) {
				values[ attribute ] = window.lovecraftBlocksBindings ? window.lovecraftBlocksBindings.searchResultsCount : '';
			} );
			return values;
		},
	} );

	wp.blocks.registerBlockBindingsSource( {
		name: 'lovecraft-blocks/search-term',
		getValues: function ( args ) {
			var values = {};
			Object.keys( args.bindings ).forEach( function ( attribute ) {
				values[ attribute ] = window.lovecraftBlocksBindings ? window.lovecraftBlocksBindings.searchTerm : '';
			} );
			return values;
		},
	} );
} )();
