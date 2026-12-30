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

	// Shown for all posts in the editor, so the block can be selected and styled. On the site, only sticky posts have it.
	wp.blocks.registerBlockBindingsSource( {
		name: 'lovecraft-blocks/sticky-post',
		getValues: function ( args ) {
			var values = {};
			Object.keys( args.bindings ).forEach( function ( attribute ) {
				values[ attribute ] = 'lovecraft-blocks/bookmark';
			} );
			return values;
		},
	} );

	// Shown on all comments in the editor, for the same reason.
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
} )();
