<?php
/**
 * Title: Page · Qui sommes-nous ?
 * Slug: ali/qui-sommes-nous
 * Categories: ali
 * Description: Présentation de l’ALI : en-tête de couleur, chiffres clés, histoire, parcours et liens vers les autres pages de « L’ALI ».
 * Keywords: qui sommes-nous, ALI, histoire, bénévoles
 * Viewport Width: 1280
 *
 * @package ali
 */

echo ali_page_header_markup( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped parts.
	array(
		'style'   => 'petrol',
		'crumbs'  => __( 'Accueil › L’ALI › Qui sommes-nous ?', 'ali' ),
		'eyebrow' => __( 'Qui sommes-nous ?', 'ali' ),
		'title'   => __( 'Des parents', 'ali' ),
		'accent'  => __( 'bénévoles', 'ali' ),
		'intro'   => __( 'Depuis 2009, des parents bénévoles font en sorte que toutes les familles du Lycée soient informées, écoutées et accompagnées. Nous sommes indépendants, sans cotisation.', 'ali' ),
		'label'   => __( 'Nous rejoindre', 'ali' ),
		'href'    => '/adherer/',
	)
);

$ali_stats = array(
	array( __( 'Depuis', 'ali' ), __( '2009', 'ali' ) ),
	array( __( 'Familles bénévoles', 'ali' ), __( 'Près de vingt', 'ali' ) ),
	array( __( 'Sites', 'ali' ), __( 'Conde de Orgaz et La Moraleja', 'ali' ) ),
	array( __( 'Conseil d’établissement', 'ali' ), __( '2 sièges sur 6', 'ali' ) ),
);
$ali_tiles = array();
foreach ( $ali_stats as $ali_stat ) {
	$ali_tiles[] = ali_tile(
		array(
			'kicker' => $ali_stat[0],
			'title'  => $ali_stat[1],
			'bg'     => 'ali-communaute',
		)
	);
}
echo ali_section( __( 'Chiffres clés', 'ali' ), 'cream', ali_grid( $ali_tiles, 4, '12rem' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

echo ali_section( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	__( 'Notre histoire', 'ali' ),
	'base',
	ali_title( __( 'Comment tout a commencé', 'ali' ), '', __( 'Notre histoire', 'ali' ) )
	. ali_text( __( 'L’ALI est née en 2009 de la volonté de porter un regard et un discours neufs sur notre Lycée. Depuis ses débuts, elle représente les parents de Conde de Orgaz et de La Moraleja, à Alcobendas.', 'ali' ) )
	. ali_text( __( 'Dix-sept ans plus tard, nous sommes près de vingt parents bénévoles, avec des enfants du primaire et du secondaire, présents dans toutes les instances du Lycée. L’association vit sans subvention ni cotisation. Seul le projet Scolidaires est subventionné, par le ministère de l’Europe et des Affaires étrangères.', 'ali' ) )
	. ali_text( __( '[Vidéo « Qu’est-ce que l’ALI ? » à intégrer ici.]', 'ali' ) )
);

$ali_steps = array();
for ( $ali_i = 0; $ali_i < 4; $ali_i++ ) {
	$ali_steps[] = ali_tile(
		array(
			'kicker' => __( '[Année]', 'ali' ),
			'title'  => __( '[Ce qui s’est passé]', 'ali' ),
			'bg'     => 'surface',
		)
	);
}
echo ali_section( __( 'Notre parcours', 'ali' ), 'cream', ali_title( __( 'Notre parcours', 'ali' ) ) . ali_grid( $ali_steps, 4, '12rem' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

echo ali_join_band(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
echo ali_more_pages( 'qui-sommes-nous' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
