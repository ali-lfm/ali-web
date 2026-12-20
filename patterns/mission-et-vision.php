<?php
/**
 * Title: Page · Mission et vision
 * Slug: ali/mission-et-vision
 * Categories: ali
 * Description: Mission, vision et quatre valeurs de l’ALI.
 * Keywords: mission, vision, valeurs
 * Viewport Width: 1280
 *
 * @package ali
 */

echo ali_page_header_markup( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	array(
		'style'   => 'green',
		'crumbs'  => __( 'Accueil › L’ALI › Mission et vision', 'ali' ),
		'eyebrow' => __( 'Mission et vision', 'ali' ),
		'title'   => __( 'Pourquoi', 'ali' ),
		'accent'  => __( 'nous existons', 'ali' ),
		'intro'   => __( 'Un lieu où chaque famille se sent accueillie et participe à un projet commun.', 'ali' ),
	)
);

$ali_mv = array(
	ali_tile(
		array(
			'kicker' => __( 'Mission', 'ali' ),
			'title'  => __( '« Un lycée pour tous. »', 'ali' ),
			'bg'     => 'solidarite',
			'level'  => 2,
		)
	),
	ali_tile(
		array(
			'kicker' => __( 'Vision', 'ali' ),
			'title'  => __( '« Un Lycée où chaque famille, qu’elle parle français ou espagnol, trouve sa place, se sente écoutée, informée et partie prenante de la communauté. »', 'ali' ),
			'bg'     => 'education',
			'level'  => 2,
		)
	),
);
echo ali_section( __( 'Mission et vision', 'ali' ), 'cream', ali_grid( $ali_mv, 2, '20rem' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

// Title and one line for each value.
$ali_value_list = array(
	array( __( 'Proximité', 'ali' ), __( 'Nous sommes à vos côtés : à la sortie de l’école, sur WhatsApp et à chaque réunion.', 'ali' ) ),
	array( __( 'Engagement', 'ali' ), __( 'Des bénévoles qui donnent de leur temps, année après année.', 'ali' ) ),
	array( __( 'Indépendance', 'ali' ), __( 'Nous ne répondons qu’aux familles.', 'ali' ) ),
);
$ali_values = array();
foreach ( $ali_value_list as $ali_value ) {
	$ali_values[] = ali_tile(
		array(
			'title' => $ali_value[0],
			'text'  => $ali_value[1],
			'bg'    => 'surface',
		)
	);
}
echo ali_section( __( 'Nos valeurs', 'ali' ), 'base', ali_title( __( 'Nos valeurs', 'ali' ) ) . ali_grid( $ali_values, 3, '14rem' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

echo ali_join_band(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
echo ali_more_pages( 'mission-et-vision' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
