/*
 * FR | ES switch of the header. Translation itself is done by the GTranslate plugin (free version,
 * Google Translate through the "googtrans" cookie); this script only drives it from our own links.
 */
( function () {
	var box = document.querySelector( '.ali-lang' );
	if ( ! box ) {
		return;
	}

	var match = document.cookie.match( /(?:^|; )googtrans=\/[^/]*\/([a-zA-Z-]+)/ );
	var current = match ? match[ 1 ] : 'fr';

	function mark() {
		box.querySelectorAll( '[data-lang]' ).forEach( function ( link ) {
			if ( link.getAttribute( 'data-lang' ) === current ) {
				link.setAttribute( 'aria-current', 'true' );
			} else {
				link.removeAttribute( 'aria-current' );
			}
		} );
	}

	function setCookie( value ) {
		var host = location.hostname;
		var expires = value ? '' : '; expires=Thu, 01 Jan 1970 00:00:00 GMT';
		document.cookie = 'googtrans=' + value + '; path=/' + expires;
		document.cookie = 'googtrans=' + value + '; path=/; domain=' + host + expires;
		document.cookie = 'googtrans=' + value + '; path=/; domain=.' + host + expires;
	}

	box.addEventListener( 'click', function ( event ) {
		var link = event.target.closest( '[data-lang]' );
		if ( ! link ) {
			return;
		}
		event.preventDefault();
		var lang = link.getAttribute( 'data-lang' );
		if ( lang === current ) {
			return;
		}
		current = lang;
		mark();
		if ( typeof window.doGTranslate === 'function' ) {
			window.doGTranslate( 'fr|' + lang );
			return;
		}
		setCookie( 'fr' === lang ? '' : '/fr/' + lang );
		location.reload();
	} );

	mark();
}() );
