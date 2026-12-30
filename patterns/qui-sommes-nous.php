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
		'title'   => __( 'Les familles,', 'ali' ),
		'accent'  => __( 'notre raison d’être', 'ali' ),
		'intro'   => __( 'Depuis 2009, des parents bénévoles consacrent leur temps à représenter, écouter et accompagner les familles du Lycée.', 'ali' ),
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
	. ali_grid(
		array(
			ali_tile(
				array(
					'title' => __( 'Indépendants, sans cotisation', 'ali' ),
					'text'  => __( 'Notre indépendance nous permet de représenter les familles en toute liberté.', 'ali' ),
					'bg'    => 'ali-communaute',
				)
			),
		),
		1
	)
);

$ali_milestones = array(
	array( '2009', __( 'Naissance de l’ALI', 'ali' ) ),
	array( '2026', __( 'Voyage solidaire au Sénégal', 'ali' ) ),
	array( '2027', __( 'Un nouveau site pour l’ALI', 'ali' ) ),
);
$ali_steps      = array();
foreach ( $ali_milestones as $ali_milestone ) {
	$ali_steps[] = ali_tile(
		array(
			'kicker' => $ali_milestone[0],
			'title'  => $ali_milestone[1],
			'bg'     => 'surface',
		)
	);
}
echo ali_section( __( 'Notre parcours', 'ali' ), 'cream', ali_title( __( 'Notre parcours', 'ali' ) ) . ali_grid( $ali_steps, 3, '12rem' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

echo ali_join_band(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
echo ali_more_pages( 'qui-sommes-nous' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
