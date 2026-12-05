/*
 * FR | ES switch of the header. Translation itself is done by the GTranslate plugin (free version,
 * Google Translate through the "googtrans" cookie); this script only drives it from our own links.
 */
( function () {
	var boxes = document.querySelectorAll( '.ali-lang' );
	if ( ! boxes.length ) {
		return;
	}

	var match = document.cookie.match( /(?:^|; )googtrans=\/[^/]*\/([a-zA-Z-]+)/ );
	var current = match ? match[ 1 ] : 'fr';

	// Google would turn the project name "Scolidaires" into "escolares". Editors cannot mark words inside
	// menus or titles, so a name that opens a text is wrapped here before any translation. Names in the
	// middle of a sentence are left alone: Google drops the spaces around a wrapped word there
	// ("l'ALI est" became "l'ALIest"), which is worse than the mistranslation.
	var opening = /^(\s*)(Scolidaires|Newsletter)(?![\p{L}\p{N}])/u;

	function protect( root ) {
		var walker = document.createTreeWalker( root, NodeFilter.SHOW_TEXT, {
			acceptNode: function ( node ) {
				var parent = node.parentElement;
				if ( ! parent || parent.closest( 'script, style, textarea, .notranslate, [translate="no"]' ) ) {
					return NodeFilter.FILTER_REJECT;
				}
				return opening.test( node.nodeValue ) ? NodeFilter.FILTER_ACCEPT : NodeFilter.FILTER_REJECT;
			}
		} );
		var nodes = [];
		while ( walker.nextNode() ) {
			nodes.push( walker.currentNode );
		}
		nodes.forEach( function ( node ) {
			var found = node.nodeValue.match( opening );
			var span = document.createElement( 'span' );
			span.className = 'notranslate';
			span.setAttribute( 'translate', 'no' );
			span.textContent = found[ 2 ];
			var parent = node.parentNode;
			parent.insertBefore( document.createTextNode( found[ 1 ] ), node );
			parent.insertBefore( span, node );
			node.nodeValue = node.nodeValue.slice( found[ 0 ].length );
		} );
	}

	function mark() {
		document.querySelectorAll( '.ali-lang [data-lang]' ).forEach( function ( link ) {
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

	document.addEventListener( 'click', function ( event ) {
		var link = event.target.closest( '.ali-lang [data-lang]' );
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
