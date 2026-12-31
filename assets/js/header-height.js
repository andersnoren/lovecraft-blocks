/**
 * Keep the height of the sticky header in a CSS variable, for the sticky sidebar and for links to places on the page.
 *
 * It's 0 when the header isn't sticky. Without this script, the default height in style.css is used.
 */
( function () {
	const header = document.querySelector( '.lovecraft-blocks-header-bar' );
	const height = () => header && 'sticky' === getComputedStyle( header ).position ? header.offsetHeight : 0;
	const update = () => document.documentElement.style.setProperty( '--lovecraft-blocks-header-height', `${ height() }px` );

	update();

	// The header gets taller when the site title and the menu don't fit on one row.
	if ( header ) {
		new ResizeObserver( update ).observe( header, { box: 'border-box' } );
	}
}() );
