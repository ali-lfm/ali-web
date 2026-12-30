<?php
/**
 * Title: Page · Activités extrascolaires
 * Slug: ali/activites-extrascolaires
 * Categories: ali
 * Description: Les activités après les cours proposées cette année, avec horaires, prix et liens.
 * Keywords: extrascolaires, activités, après les cours
 * Viewport Width: 1280
 *
 * @package ali
 */

echo ali_page_header_markup( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	array(
		'style'   => 'violet',
		'crumbs'  => __( 'Accueil › Projets › Activités extrascolaires', 'ali' ),
		'eyebrow' => __( 'Année scolaire 2026-2027', 'ali' ),
		'title'   => __( 'Activités', 'ali' ),
		'accent'  => __( 'extrascolaires', 'ali' ),
		'intro'   => __( 'Les inscriptions sont closes pour cette année scolaire. Elles rouvriront pour la suivante.', 'ali' ),
		'label'   => __( 'Écrivez-nous', 'ali' ),
		'href'    => '/contact/',
	)
);

// Level, name, facts, link label and link.
$ali_activities = array(
	array(
		__( 'Élémentaire', 'ali' ),
		__( 'Lecture et contes avec des chiens', 'ali' ),
		__( 'Atelier de lecture avec des chiens d’assistance. Lundi de 16 h à 17 h. 350 € par an.', 'ali' ),
		__( 'En savoir plus →', 'ali' ),
		'https://drive.google.com/file/d/1fPvC8ZteDVB3v6uDM6zHMYhZ5htNWene/view',
	),
	array(
		__( 'Collège et lycée · dès 13 ans', 'ali' ),
		__( 'Intelligence artificielle avec EducAI', 'ali' ),
		__( 'Cours en petits groupes, en espagnol ou en anglais. Lundi de 16 h 15 à 17 h 15. 295 € par trimestre.', 'ali' ),
		__( 'EducAI →', 'ali' ),
		'https://www.educaihub.com/',
	),
	array(
		__( 'Collège et lycée', 'ali' ),
		__( 'Technovation Girls', 'ali' ),
		__( 'Programme technologique pour les filles. Des parents peuvent être mentors, sans savoir programmer.', 'ali' ),
		__( 'Technovation →', 'ali' ),
		'https://technovationchallenge.org/es/',
	),
	array(
		__( 'Primaire et secondaire', 'ali' ),
		__( 'Anglais avec le British Council', 'ali' ),
		__( 'Du CP au CM2 au Lycée, à Conde de Orgaz. Pour le secondaire, hors du Lycée.', 'ali' ),
		__( 'Voir la page British Council →', 'ali' ),
		'/british-council/',
	),
);
$ali_tiles = array();
foreach ( $ali_activities as $ali_activity ) {
	$ali_tiles[] = ali_tile(
		array(
			'kicker' => $ali_activity[0],
			'title'  => $ali_activity[1],
			'text'   => $ali_activity[2],
			'label'  => $ali_activity[3],
			'href'   => $ali_activity[4],
			'bg'     => 'education',
		)
	);
}
echo ali_section( __( 'Les activités', 'ali' ), 'cream', ali_title( __( 'Les activités de l’année', 'ali' ) ) . ali_grid( $ali_tiles, 2, '18rem' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

echo ali_join_band(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
