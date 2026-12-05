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

	// Brand and untranslatable words stay as they are: Google would turn "Scolidaires" into "escolares".
	// Editors cannot mark words inside menus or titles, so they are wrapped here before any translation.
	var protectedWords = /\b(?:Scolidaires|Newsletter|[Kk]ermesse|ALI)\b/g;

	function protect( root ) {
		var walker = document.createTreeWalker( root, NodeFilter.SHOW_TEXT, {
			acceptNode: function ( node ) {
				var parent = node.parentElement;
				if ( ! parent || parent.closest( 'script, style, textarea, .notranslate, [translate="no"]' ) ) {
					return NodeFilter.FILTER_REJECT;
				}
				protectedWords.lastIndex = 0;
				return protectedWords.test( node.nodeValue ) ? NodeFilter.FILTER_ACCEPT : NodeFilter.FILTER_REJECT;
			}
		} );
		var nodes = [];
		while ( walker.nextNode() ) {
			nodes.push( walker.currentNode );
		}
		nodes.forEach( function ( node ) {
			var fragment = document.createDocumentFragment();
			var text = node.nodeValue;
			var last = 0;
			text.replace( protectedWords, function ( word, index ) {
				fragment.appendChild( document.createTextNode( text.slice( last, index ) ) );
				var span = document.createElement( 'span' );
				span.className = 'notranslate';
				span.setAttribute( 'translate', 'no' );
				span.textContent = word;
				fragment.appendChild( span );
				last = index + word.length;
			} );
			fragment.appendChild( document.createTextNode( text.slice( last ) ) );
			node.parentNode.replaceChild( fragment, node );
		} );
	}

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

	protect( document.body );
	mark();
}() );
