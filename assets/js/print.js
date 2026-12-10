/**
 * Show the print button of legal pages and print on click. Without JavaScript
 * the button stays hidden, and the browser's own print command still works.
 */
( function () {
	document.querySelectorAll( '[data-icisb-print]' ).forEach( function ( button ) {
		button.hidden = false;
		button.addEventListener( 'click', function () {
			window.print();
		} );
	} );
}() );
