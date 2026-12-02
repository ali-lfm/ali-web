<?php
/**
 * Title: Page · Documents à télécharger
 * Slug: ali/documents
 * Categories: ali
 * Description: Page « Documents » : en-tête de couleur, accès rapide et six blocs de documents avec ancre (institutionnels, guide, pratique, protocoles, menus, EBEP). Chaque document a un bouton FR et un bouton ES.
 * Keywords: documents, téléchargements, PDF, guide, menus
 * Viewport Width: 1280
 *
 * @package ali
 */

$ali_note = __( 'Actualisé le [date]', 'ali' );
$ali_year = __( 'Année 2026-2027', 'ali' );

$ali_sets = array(
	array(
		'institutionnels',
		__( 'Documents institutionnels', 'ali' ),
		array(
			array( __( 'Statuts de l’ALI', 'ali' ), $ali_note ),
			array( __( 'Déclaration d’intentions 2026-2027', 'ali' ), $ali_note ),
			array( __( '[Procès-verbal ou autre document]', 'ali' ), $ali_note ),
		),
	),
	array(
		'guide',
		__( 'Guide des familles', 'ali' ),
		array(
			array( __( 'Guide des familles du LFM', 'ali' ), $ali_year ),
		),
	),
	array(
		'pratique',
		__( 'Informations pratiques', 'ali' ),
		array(
			array( __( 'Entrées et sorties', 'ali' ), $ali_year ),
			array( __( 'Autorisations', 'ali' ), $ali_year ),
			array( __( 'Règlement intérieur', 'ali' ), $ali_note ),
		),
	),
	array(
		'protocoles',
		__( 'Protocoles contre le harcèlement', 'ali' ),
		array(
			array( __( 'Protocole du LFM', 'ali' ), $ali_note ),
			array( __( 'Protocole de la Communauté de Madrid', 'ali' ), $ali_note ),
		),
	),
	array(
		'menus',
		__( 'Menus de la cantine', 'ali' ),
		array(
			array( __( 'Menu de [mois]', 'ali' ), __( 'Mis à jour chaque mois', 'ali' ) ),
			array( __( 'Menu de [mois précédent]', 'ali' ), __( 'Archive', 'ali' ) ),
		),
	),
	array(
		'ebep',
		__( 'Guide EBEP', 'ali' ),
		array(
			array( __( 'Guide pour les familles d’élèves EBEP', 'ali' ), $ali_note ),
		),
	),
);

echo ali_page_header_markup( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	array(
		'style'   => 'petrol',
		'crumbs'  => __( 'Accueil › Documents', 'ali' ),
		'eyebrow' => __( 'Documents à télécharger', 'ali' ),
		'title'   => __( 'Tout à', 'ali' ),
		'accent'  => __( 'portée de clic', 'ali' ),
		'intro'   => __( 'Les documents du Lycée et de l’ALI, en français et en espagnol, toujours dans leur dernière version.', 'ali' ),
	)
);

$ali_links = array();
foreach ( $ali_sets as $ali_set ) {
	$ali_links[] = array( $ali_set[0], $ali_set[1] );
}
echo ali_anchor_nav( $ali_links ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

foreach ( $ali_sets as $ali_i => $ali_set ) {
	echo ali_doc_section( $ali_set[0], $ali_set[1], $ali_set[2], 0 === $ali_i % 2 ? 'cream' : 'base' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

echo ali_join_band( __( 'Documents', 'ali' ), __( 'Il vous manque un document ?', 'ali' ), __( 'Écrivez-nous', 'ali' ), '/contact/' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
