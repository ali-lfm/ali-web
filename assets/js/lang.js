/*
 * FR | ES switch of the header and footer. Translation itself is done by the GTranslate plugin (free
 * version 5.x), which keeps the chosen language in localStorage ("__GT_TRANSLATE_LANGS") and translates
 * the page on load; this script only drives it from our own links and shows the active language.
 */
( function () {
	var boxes = document.querySelectorAll( '.ali-lang' );
	if ( ! boxes.length ) {
		return;
	}

	var storeKey = '__GT_TRANSLATE_LANGS';

	function readLang() {
		try {
			var saved = JSON.parse( localStorage.getItem( storeKey ) );
			if ( saved && 'string' === typeof saved.tgtLang && saved.tgtLang ) {
				return saved.tgtLang;
			}
		} catch ( error ) {
			// Storage blocked or unreadable: the page stays in French.
		}
		return 'fr';
	}

	function writeLang( lang ) {
		try {
			if ( 'fr' === lang ) {
				localStorage.removeItem( storeKey );
			} else {
				localStorage.setItem( storeKey, JSON.stringify( { srcLang: 'fr', tgtLang: lang } ) );
			}
		} catch ( error ) {
			// Nothing to do: without storage the choice is not kept.
		}
	}

	var current = readLang();

	// Google would turn the project name "Scolidaires" into "escolares" and "Cookies" into "Galletas". Editors cannot mark words inside
	// menus or titles, so a name that opens a text is wrapped here before any translation. Names in the
	// middle of a sentence are left alone: Google drops the spaces around a wrapped word there
	// ("l'ALI est" became "l'ALIest"), which is worse than the mistranslation.
	var opening = /^(\s*)(Scolidaires|Newsletter|Cookies)(?![\p{L}\p{N}])/u;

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

	// Things that must stay as written: e-mail addresses ("scolidaires@…" became "escolidaires@…") and school-level
	// labels such as "Collège · Lycée", which Google turns into "Escuela secundaria · Preparatoria". Only elements
	// that contain nothing but the label are marked, so no text is split.
	var levels = /^(Maternelle|Élémentaire|Primaire|Collège|Lycée)( · (Maternelle|Élémentaire|Primaire|Collège|Lycée))*$/;

	function keep( root ) {
		root.querySelectorAll( 'a[href^="mailto:"]' ).forEach( function ( link ) {
			link.classList.add( 'notranslate' );
			link.setAttribute( 'translate', 'no' );
		} );
		root.querySelectorAll( 'p, h2, h3, h4, h5, li, figcaption, strong, span' ).forEach( function ( element ) {
			if ( ! element.children.length && levels.test( element.textContent.trim() ) ) {
				element.classList.add( 'notranslate' );
				element.setAttribute( 'translate', 'no' );
			}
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
		writeLang( lang );
		location.reload();
	} );

	protect( document.body );
	keep( document.body );
	mark();
}() );
