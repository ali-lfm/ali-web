<?php
/**
 * Small touch-ups applied when a block is displayed (nothing is stored in the database).
 *
 * @package ali
 */

/**
 * Turns the breadcrumb of a page header ("Accueil › L’ALI › Équipe") into links.
 * Home and the known sections are linked; the last item (the current page) is not.
 *
 * @param string $content Rendered block.
 * @return string
 */
function ali_link_crumbs( $content ) {
	if ( false === strpos( $content, 'ali-page-header__crumbs' ) ) {
		return $content;
	}
	$map = array(
		'L’ALI'       => '/qui-sommes-nous/',
		'Scolidaires' => '/scolidaires/',
	);
	foreach ( ali_scolidaires_areas() as $area ) {
		$map[ $area[0] ] = $area[1];
	}
	return preg_replace_callback(
		'#(<p class="[^"]*ali-page-header__crumbs[^"]*">)(.*?)(</p>)#s',
		function ( $m ) use ( $map ) {
			$parts = preg_split( '/\s*›\s*/u', $m[2] );
			$last  = count( $parts ) - 1;
			foreach ( $parts as $i => $label ) {
				if ( $i === $last ) {
					break;
				}
				$url = 0 === $i ? home_url( '/' ) : null;
				foreach ( $map as $name => $path ) {
					if ( esc_html( $name ) === $label ) {
						$url = home_url( $path );
					}
				}
				if ( $url ) {
					$parts[ $i ] = '<a href="' . esc_url( $url ) . '">' . $label . '</a>';
				}
			}
			return $m[1] . implode( ' › ', $parts ) . $m[3];
		},
		$content
	);
}

/**
 * French typography: a non-breaking space before « ? ! : ; » and inside « guillemets »,
 * so a question mark never ends up alone on the next line. Only text between tags is touched.
 *
 * @param string $content Rendered block.
 * @return string
 */
function ali_french_spaces( $content ) {
	if ( false !== stripos( $content, '<script' ) || false !== stripos( $content, '<style' ) || false !== stripos( $content, '<pre' ) || false !== stripos( $content, '<code' ) ) {
		return $content;
	}
	return preg_replace_callback(
		'/>([^<]+)</',
		function ( $m ) {
			$text = preg_replace( '/ +(?=[?!:;»])/u', "\u{00A0}", $m[1] );
			$text = preg_replace( '/(?<=«) +/u', "\u{00A0}", $text );
			return '>' . $text . '<';
		},
		$content
	);
}

/**
 * Placeholder photos: serve them over https when the site is on https (pages seeded while the
 * site address was http keep an absolute http URL in the database) and give them their real
 * size so the page does not jump while they load. Only touches the theme's placeholder image.
 *
 * @param string $content Rendered image block.
 * @return string
 */
function ali_fix_placeholder_images( $content ) {
	if ( false === strpos( $content, 'assets/images/placeholder.svg' ) ) {
		return $content;
	}
	return preg_replace_callback(
		'#<img\b[^>]*assets/images/placeholder\.svg[^>]*>#i',
		function ( $m ) {
			$img = $m[0];
			if ( is_ssl() ) {
				$img = preg_replace( '#\bsrc="http://#i', 'src="https://', $img );
			}
			if ( false === stripos( $img, ' width=' ) ) {
				$img = preg_replace( '#\s*/?>$#', ' width="1200" height="800" />', $img );
			}
			return $img;
		},
		$content
	);
}

/**
 * Short description for search engines (no SEO plugin): the page's manual excerpt if it has one,
 * otherwise the site description.
 */
function ali_meta_description() {
	$text = '';
	if ( is_singular() && has_excerpt() ) {
		$text = get_the_excerpt();
	}
	if ( '' === $text ) {
		$text = __( 'ALI : l’association des parents d’élèves du Lycée français de Madrid. Scolidaires, événements, accompagnement et actualités.', 'ali' );
	}
	echo '<meta name="description" content="' . esc_attr( wp_strip_all_tags( $text ) ) . '" />' . "\n";
}

/**
 * Hides menu and footer links to pages that are not published yet. An empty page is kept as a draft:
 * its link comes back by itself the day someone publishes it, with no change to the theme.
 *
 * @param string $content Rendered block.
 * @param array  $block   Parsed block.
 * @return string
 */
function ali_hide_draft_links( $content, $block ) {
	if ( 'core/navigation-link' === $block['blockName'] ) {
		$url = isset( $block['attrs']['url'] ) ? $block['attrs']['url'] : '';
	} elseif ( preg_match( '#^\s*<li[^>]*><a href="([^"]+)"[^>]*>[^<]*</a></li>\s*$#', $content, $m ) ) {
		$url = $m[1];
	} else {
		return $content;
	}
	// Only the theme's own relative page links (/slug/); anchors and external links are left alone.
	if ( ! preg_match( '#^/([a-z0-9-]+)/$#', $url, $m ) ) {
		return $content;
	}
	$page = get_page_by_path( $m[1] );
	return ( $page && 'publish' !== $page->post_status ) ? '' : $content;
}
add_filter( 'render_block_core/navigation-link', 'ali_hide_draft_links', 10, 2 );
add_filter( 'render_block_core/list-item', 'ali_hide_draft_links', 10, 2 );
