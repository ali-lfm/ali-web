<?php
/**
 * Building blocks shared by the "La ALI" page patterns (header, tiles, call to action, links to
 * the other pages). They return block markup, so each pattern file stays short and every page
 * looks the same. Nothing here is loaded on its own: patterns call these functions.
 *
 * @package ali
 */

defined( 'ABSPATH' ) || exit;

/**
 * Padding attributes (JSON and inline style) for a group, in theme spacing steps.
 *
 * @param string $step Spacing preset slug (e.g. 50).
 * @return array{0:string,1:string} JSON fragment and inline CSS.
 */
function ali_pad( $step ) {
	$v    = "var:preset|spacing|{$step}";
	$css  = "var(--wp--preset--spacing--{$step})";
	$json = '"spacing":{"padding":{"top":"' . $v . '","bottom":"' . $v . '","left":"' . $v . '","right":"' . $v . '"}}';
	$style = "padding-top:{$css};padding-right:{$css};padding-bottom:{$css};padding-left:{$css}";
	return array( $json, $style );
}

/**
 * Full-width section with a background token and the content-only lock.
 *
 * @param string $name   Name shown in the list view.
 * @param string $bg     Palette slug.
 * @param string $inner  Block markup inside.
 * @param string $anchor Optional anchor id.
 * @param string $extra  Optional extra class.
 * @return string Block markup.
 */
function ali_section( $name, $bg, $inner, $anchor = '', $extra = '' ) {
	$a_json = '' !== $anchor ? '"anchor":"' . esc_attr( $anchor ) . '",' : '';
	$a_html = '' !== $anchor ? ' id="' . esc_attr( $anchor ) . '"' : '';
	$class  = trim( 'ali-la-ali ' . $extra );
	$text   = in_array( $bg, array( 'petrol' ), true ) ? ',"textColor":"base"' : '';
	$text_c = '' !== $text ? ' has-base-color has-text-color' : '';
	return '<!-- wp:group {"tagName":"section",' . $a_json . '"align":"full","metadata":{"name":"' . esc_attr( $name ) . '"},"className":"' . esc_attr( $class ) . '","templateLock":"contentOnly","backgroundColor":"' . esc_attr( $bg ) . '"' . $text . ',"style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->' . "\n"
		. '<section' . $a_html . ' class="wp-block-group alignfull ' . esc_attr( $class ) . ' has-' . esc_attr( $bg ) . '-background-color' . $text_c . ' has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">' . "\n"
		. $inner . "\n"
		. '</section>' . "\n<!-- /wp:group -->\n\n";
}

/**
 * Wide heading (and optional lead paragraph) that opens a section.
 *
 * @param string $title Heading text.
 * @param string $lead  Optional paragraph.
 * @param string $kicker Optional small label above.
 * @return string Block markup.
 */
function ali_title( $title, $lead = '', $kicker = '' ) {
	$out = '';
	if ( '' !== $kicker ) {
		$out .= '<!-- wp:paragraph {"align":"wide","className":"ali-eyebrow"} -->' . "\n" . '<p class="alignwide ali-eyebrow">' . esc_html( $kicker ) . "</p>\n<!-- /wp:paragraph -->\n\n";
	}
	$out .= '<!-- wp:heading {"level":2,"align":"wide"} -->' . "\n" . '<h2 class="wp-block-heading alignwide">' . esc_html( $title ) . "</h2>\n<!-- /wp:heading -->\n\n";
	if ( '' !== $lead ) {
		$out .= '<!-- wp:paragraph {"align":"wide"} -->' . "\n" . '<p class="alignwide">' . esc_html( $lead ) . "</p>\n<!-- /wp:paragraph -->\n\n";
	}
	return $out;
}

/**
 * One tile: optional kicker, title, text and optional link, on a background token.
 *
 * @param array $t { kicker, title, text, label, href, bg, level }.
 * @return string Block markup.
 */
function ali_tile( $t ) {
	$t = wp_parse_args(
		$t,
		array(
			'kicker' => '',
			'title'  => '',
			'text'   => '',
			'label'  => '',
			'href'   => '',
			'bg'     => 'surface',
			'level'  => 3,
		)
	);
	list( $pad_json, $pad_css ) = ali_pad( 50 );
	$bg  = esc_attr( $t['bg'] );
	$out = '<!-- wp:group {"className":"ali-tile","backgroundColor":"' . $bg . '","style":{"border":{"radius":"24px"},' . $pad_json . '},"layout":{"type":"constrained"}} -->' . "\n"
		. '<div class="wp-block-group ali-tile has-' . $bg . '-background-color has-background" style="border-radius:24px;' . $pad_css . '">';
	if ( '' !== $t['kicker'] ) {
		$out .= '<!-- wp:paragraph {"className":"ali-eyebrow"} -->' . "\n" . '<p class="ali-eyebrow">' . esc_html( $t['kicker'] ) . "</p>\n<!-- /wp:paragraph -->\n\n";
	}
	$lvl = (int) $t['level'];
	if ( '' !== $t['title'] ) {
		$out .= '<!-- wp:heading {"level":' . $lvl . '} -->' . "\n" . '<h' . $lvl . ' class="wp-block-heading">' . esc_html( $t['title'] ) . '</h' . $lvl . ">\n<!-- /wp:heading -->\n\n";
	}
	if ( '' !== $t['text'] ) {
		$out .= '<!-- wp:paragraph -->' . "\n" . '<p>' . esc_html( $t['text'] ) . "</p>\n<!-- /wp:paragraph -->\n\n";
	}
	if ( '' !== $t['label'] ) {
		$out .= '<!-- wp:paragraph {"className":"ali-tile__link"} -->' . "\n" . '<p class="ali-tile__link"><a href="' . esc_attr( $t['href'] ) . '">' . esc_html( $t['label'] ) . "</a></p>\n<!-- /wp:paragraph -->\n\n";
	}
	return $out . "</div>\n<!-- /wp:group -->\n\n";
}

/**
 * Grid of tiles.
 *
 * @param string[] $tiles   Tile markup.
 * @param int      $columns Column count.
 * @param string   $min     Minimum column width.
 * @return string Block markup.
 */
function ali_grid( $tiles, $columns = 3, $min = '15rem' ) {
	return '<!-- wp:group {"align":"wide","className":"ali-tiles","layout":{"type":"grid","columnCount":' . (int) $columns . ',"minimumColumnWidth":"' . esc_attr( $min ) . '"}} -->' . "\n"
		. '<div class="wp-block-group alignwide ali-tiles">' . implode( '', $tiles ) . "</div>\n<!-- /wp:group -->\n\n";
}

/**
 * Coloured page header (same markup as the ali/page-header pattern).
 *
 * @param array $h { style, crumbs, eyebrow, title, accent, intro, label, href, photo_alt }.
 * @return string Block markup.
 */
function ali_page_header_markup( $h ) {
	$h = wp_parse_args(
		$h,
		array(
			'style'     => 'petrol',
			'crumbs'    => '',
			'eyebrow'   => '',
			'title'     => '',
			'accent'    => '',
			'intro'     => '',
			'label'     => '',
			'href'      => '',
			'photo_alt' => __( 'Photo de la page (à remplacer)', 'ali' ),
		)
	);
	$cls = 'ali-page-header is-style-ali-hc-' . esc_attr( $h['style'] );
	// A word of 11 letters or more would overflow the heading column: use the smaller heading size.
	foreach ( preg_split( '/[\s’\'-]+/u', $h['title'] . ' ' . $h['accent'] ) as $ali_word ) {
		if ( mb_strlen( $ali_word ) >= 11 ) {
			$cls .= ' ali-page-header--long';
			break;
		}
	}
	$out = '<!-- wp:group {"tagName":"header","align":"full","metadata":{"name":"En-tête de page"},"className":"' . $cls . '","layout":{"type":"constrained"}} -->' . "\n"
		. '<header class="wp-block-group alignfull ' . $cls . '"><!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50","top":"var:preset|spacing|40"}}}} -->' . "\n"
		. '<div class="wp-block-columns alignwide are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"58%"} -->' . "\n"
		. '<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:58%"><!-- wp:paragraph {"className":"ali-page-header__crumbs"} -->' . "\n"
		. '<p class="ali-page-header__crumbs">' . esc_html( $h['crumbs'] ) . "</p>\n<!-- /wp:paragraph -->\n\n"
		. '<!-- wp:paragraph {"className":"ali-eyebrow"} -->' . "\n" . '<p class="ali-eyebrow">' . esc_html( $h['eyebrow'] ) . "</p>\n<!-- /wp:paragraph -->\n\n"
		. '<!-- wp:heading {"level":1} -->' . "\n" . '<h1 class="wp-block-heading">' . esc_html( $h['title'] ) . ( '' !== $h['accent'] ? ' <strong>' . esc_html( $h['accent'] ) . '</strong>' : '' ) . "</h1>\n<!-- /wp:heading -->\n\n"
		. '<!-- wp:paragraph {"className":"ali-page-header__intro"} -->' . "\n" . '<p class="ali-page-header__intro">' . esc_html( $h['intro'] ) . "</p>\n<!-- /wp:paragraph -->\n";
	if ( '' !== $h['label'] ) {
		$out .= "\n" . '<!-- wp:buttons -->' . "\n" . '<div class="wp-block-buttons"><!-- wp:button -->' . "\n"
			. '<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="' . esc_attr( $h['href'] ) . '">' . esc_html( $h['label'] ) . "</a></div>\n<!-- /wp:button --></div>\n<!-- /wp:buttons -->";
	}
	$out .= '</div>' . "\n<!-- /wp:column -->\n\n"
		. '<!-- wp:column {"verticalAlignment":"center","width":"42%"} -->' . "\n"
		. '<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:42%"><!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"ali-photo-header"} -->' . "\n"
		. '<figure class="wp-block-image size-large ali-photo-header"><img src="' . esc_url( get_theme_file_uri( 'assets/images/placeholder.svg' ) ) . '" alt="' . esc_attr( $h['photo_alt'] ) . '"/></figure>' . "\n<!-- /wp:image --></div>\n<!-- /wp:column --></div>\n<!-- /wp:columns --></header>\n<!-- /wp:group -->\n\n";
	return $out;
}

/**
 * Closing band with a single button ("Ensemble pour les familles" by default).
 *
 * @param string $kicker Small label.
 * @param string $title  Heading.
 * @param string $label  Button label.
 * @param string $href   Button target.
 * @return string Block markup.
 */
function ali_join_band( $kicker = '', $title = '', $label = '', $href = '/adherer/' ) {
	$kicker = '' !== $kicker ? $kicker : __( 'Chaque famille compte', 'ali' );
	$title  = '' !== $title ? $title : __( 'Ensemble pour les familles', 'ali' );
	$label  = '' !== $label ? $label : __( 'Nous rejoindre', 'ali' );
	$inner  = '<!-- wp:paragraph {"align":"wide","className":"ali-eyebrow"} -->' . "\n" . '<p class="alignwide ali-eyebrow">' . esc_html( $kicker ) . "</p>\n<!-- /wp:paragraph -->\n\n"
		. '<!-- wp:heading {"level":2,"align":"wide"} -->' . "\n" . '<h2 class="wp-block-heading alignwide">' . esc_html( $title ) . "</h2>\n<!-- /wp:heading -->\n\n"
		. '<!-- wp:buttons {"align":"wide"} -->' . "\n" . '<div class="wp-block-buttons alignwide"><!-- wp:button -->' . "\n"
		. '<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="' . esc_attr( $href ) . '">' . esc_html( $label ) . "</a></div>\n<!-- /wp:button --></div>\n<!-- /wp:buttons -->";
	return ali_section( $title, 'petrol', $inner, '', 'ali-join-band' );
}

/**
 * Team member tile: photo, name, role and a quote.
 *
 * @return string Block markup.
 */
function ali_person() {
	list( $pad_json, $pad_css ) = ali_pad( 40 );
	return '<!-- wp:group {"className":"ali-person","backgroundColor":"surface","style":{"border":{"radius":"24px"},' . $pad_json . '},"layout":{"type":"constrained"}} -->' . "\n"
		. '<div class="wp-block-group ali-person has-surface-background-color has-background" style="border-radius:24px;' . $pad_css . '"><!-- wp:image {"sizeSlug":"medium","linkDestination":"none","className":"ali-person__photo"} -->' . "\n"
		. '<figure class="wp-block-image size-medium ali-person__photo"><img src="' . esc_url( get_theme_file_uri( 'assets/images/placeholder.svg' ) ) . '" alt="' . esc_attr__( 'Photo de la personne (à remplacer)', 'ali' ) . '"/></figure>' . "\n<!-- /wp:image -->\n\n"
		. '<!-- wp:paragraph {"style":{"typography":{"fontWeight":"800"}}} -->' . "\n" . '<p style="font-weight:800">' . esc_html__( '[Prénom et nom]', 'ali' ) . "</p>\n<!-- /wp:paragraph -->\n\n"
		. '<!-- wp:paragraph {"className":"ali-eyebrow"} -->' . "\n" . '<p class="ali-eyebrow">' . esc_html__( '[Fonction ou domaine]', 'ali' ) . "</p>\n<!-- /wp:paragraph -->\n\n"
		. '<!-- wp:paragraph {"fontSize":"small"} -->' . "\n" . '<p class="has-small-font-size">' . esc_html__( '« [Une phrase : pourquoi cette personne est à l’ALI] »', 'ali' ) . "</p>\n<!-- /wp:paragraph --></div>\n<!-- /wp:group -->\n\n";
}

/**
 * Plain wide paragraph.
 *
 * @param string $text Paragraph text.
 * @return string Block markup.
 */
function ali_text( $text ) {
	return '<!-- wp:paragraph {"align":"wide"} -->' . "\n" . '<p class="alignwide">' . esc_html( $text ) . "</p>\n<!-- /wp:paragraph -->\n\n";
}

/**
 * Links to the other "La ALI" pages (the current one is left out).
 *
 * @param string $current Slug of the page being built.
 * @return string Block markup.
 */
function ali_more_pages( $current ) {
	$pages = array(
		'qui-sommes-nous'     => array( __( 'Qui sommes-nous ?', 'ali' ), __( 'Des parents bénévoles', 'ali' ) ),
		'ce-que-nous-faisons' => array( __( 'Ce que nous faisons', 'ali' ), __( 'Nos six domaines d’action', 'ali' ) ),
		'mission-et-vision'   => array( __( 'Mission et vision', 'ali' ), __( 'Pourquoi nous existons', 'ali' ) ),
		'objectifs-et-bilan'  => array( __( 'Objectifs et bilan', 'ali' ), __( 'Cette année scolaire', 'ali' ) ),
		'equipe'              => array( __( 'L’équipe', 'ali' ), __( 'Qui est qui', 'ali' ) ),
	);
	$tiles = array();
	foreach ( $pages as $slug => $p ) {
		if ( $slug === $current ) {
			continue;
		}
		$tiles[] = ali_tile(
			array(
				'title' => $p[0],
				'text'  => $p[1],
				'label' => __( 'Voir →', 'ali' ),
				'href'  => '/' . $slug . '/',
				'bg'    => 'surface',
			)
		);
	}
	$inner = ali_title( __( 'Pour mieux nous connaître', 'ali' ) ) . ali_grid( $tiles, 4, '12rem' );
	return ali_section( __( 'Pour mieux nous connaître', 'ali' ), 'cream', $inner );
}

/**
 * "Sur cette page" bar: one pill per anchor.
 *
 * @param array<int,array{0:string,1:string}> $links Anchor id and label.
 * @return string Block markup.
 */
function ali_anchor_nav( $links ) {
	$pills = '';
	foreach ( $links as $link ) {
		$pills .= "\n\n" . '<!-- wp:paragraph {"className":"ali-anchors__link"} -->' . "\n" . '<p class="ali-anchors__link"><a href="#' . esc_attr( $link[0] ) . '">' . esc_html( $link[1] ) . "</a></p>\n<!-- /wp:paragraph -->";
	}
	$label = esc_attr__( 'Sur cette page', 'ali' );
	return '<!-- wp:group {"tagName":"nav","align":"full","metadata":{"name":"Sur cette page"},"className":"ali-anchors","templateLock":"contentOnly","layout":{"type":"constrained"}} -->' . "\n"
		. '<nav class="wp-block-group alignfull ali-anchors" aria-label="' . $label . '"><!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"wrap"}} -->' . "\n"
		. '<div class="wp-block-group alignwide"><!-- wp:paragraph {"className":"ali-eyebrow"} -->' . "\n"
		. '<p class="ali-eyebrow">' . esc_html__( 'Sur cette page', 'ali' ) . "</p>\n<!-- /wp:paragraph -->" . $pills . "</div>\n<!-- /wp:group --></nav>\n<!-- /wp:group -->\n\n";
}

/**
 * One downloadable document: title, small note and the FR / ES buttons.
 * The buttons point to "#" until someone links the PDF from the media library.
 *
 * @param string $title Document title.
 * @param string $note  Small note (update date, school year…).
 * @return string Block markup.
 */
function ali_doc_row( $title, $note ) {
	list( $pad_json, $pad_css ) = ali_pad( 40 );
	$button = static function ( $label ) {
		return '<!-- wp:button {"className":"is-style-outline"} -->' . "\n" . '<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#">' . esc_html( $label ) . "</a></div>\n<!-- /wp:button -->";
	};
	return '<!-- wp:group {"className":"ali-doc-row","backgroundColor":"surface","style":{"border":{"radius":"16px"},' . $pad_json . '},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->' . "\n"
		. '<div class="wp-block-group ali-doc-row has-surface-background-color has-background" style="border-radius:16px;' . $pad_css . '"><!-- wp:group {"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"fontWeight":"800"}}} -->' . "\n" . '<p style="font-weight:800">' . esc_html( $title ) . "</p>\n<!-- /wp:paragraph -->\n\n"
		. '<!-- wp:paragraph {"fontSize":"small"} -->' . "\n" . '<p class="has-small-font-size">' . esc_html( $note ) . "</p>\n<!-- /wp:paragraph --></div>\n<!-- /wp:group -->\n\n"
		. '<!-- wp:buttons -->' . "\n" . '<div class="wp-block-buttons">' . $button( __( 'FR · PDF ↓', 'ali' ) ) . "\n\n" . $button( __( 'ES · PDF ↓', 'ali' ) ) . "</div>\n<!-- /wp:buttons --></div>\n<!-- /wp:group -->\n\n";
}

/**
 * A block of documents with an anchor.
 *
 * @param string                              $anchor Anchor id.
 * @param string                              $title  Section title.
 * @param array<int,array{0:string,1:string}> $docs   Title and note of each document.
 * @param string                              $bg     Background token.
 * @return string Block markup.
 */
function ali_doc_section( $anchor, $title, $docs, $bg ) {
	$rows = '';
	foreach ( $docs as $doc ) {
		$rows .= ali_doc_row( $doc[0], $doc[1] );
	}
	$list = '<!-- wp:group {"align":"wide","className":"ali-doc-list","layout":{"type":"default"}} -->' . "\n" . '<div class="wp-block-group alignwide ali-doc-list">' . $rows . "</div>\n<!-- /wp:group -->\n\n";
	return ali_section( $title, $bg, ali_title( $title ) . $list, $anchor, 'ali-docs' );
}

