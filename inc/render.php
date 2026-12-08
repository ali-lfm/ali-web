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
