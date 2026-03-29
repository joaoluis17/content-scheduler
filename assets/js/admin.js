/**
 * Content Scheduler – admin scripts.
 */
( function( $ ) {
	'use strict';

	$( document ).ready( function() {

		// Copy shortcode snippet to clipboard when clicking a code block.
		$( '.cs-code-block' ).on( 'click', function() {
			var text = $( this ).text().trim();
			if ( navigator.clipboard ) {
				navigator.clipboard.writeText( text );
			}
		} );

	} );

}( jQuery ) );
