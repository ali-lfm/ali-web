/**
 * Map that loads only when the visitor asks for it.
 * The embedded map belongs to Google: until the button is pressed, nothing is requested from Google.
 * Markup: <div data-ali-map="EMBED_URL" data-ali-map-title="TITLE"> ... <button data-ali-map-load> ... </div>
 */
( function () {
	document.addEventListener( 'click', function ( event ) {
		var button = event.target.closest ? event.target.closest( '[data-ali-map-load]' ) : null;
		if ( ! button ) {
			return;
		}
		var box = button.closest( '[data-ali-map]' );
		var url = box ? box.getAttribute( 'data-ali-map' ) : '';
		// Only an https Google Maps address is ever loaded.
		if ( ! /^https:\/\/www\.google\.com\/maps/.test( url ) ) {
			return;
		}
		var frame = document.createElement( 'iframe' );
		frame.src = url;
		frame.title = box.getAttribute( 'data-ali-map-title' ) || '';
		frame.setAttribute( 'loading', 'lazy' );
		frame.setAttribute( 'referrerpolicy', 'no-referrer-when-downgrade' );
		frame.setAttribute( 'allowfullscreen', '' );
		box.textContent = '';
		box.appendChild( frame );
	} );
}() );
