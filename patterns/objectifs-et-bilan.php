<?php
/**
 * Title: Page · Objectifs et bilan
 * Slug: ali/objectifs-et-bilan
 * Categories: ali
 * Description: Les objectifs de l’année et les réussites de l’ALI.
 * Keywords: objectifs, bilan, résultats
 * Viewport Width: 1280
 *
 * @package ali
 */

echo ali_page_header_markup( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	array(
		'style'   => 'mustard',
		'crumbs'  => __( 'Accueil › L’ALI › Objectifs et bilan', 'ali' ),
		'eyebrow' => __( 'Année scolaire 2026-2027', 'ali' ),
		'title'   => __( 'Nos', 'ali' ),
		'accent'  => __( 'objectifs', 'ali' ),
		'intro'   => __( 'Ce que nous voulons obtenir, d’après notre Déclaration d’intentions 2026-2027.', 'ali' ),
		'label'   => __( 'Déclaration d’intentions (PDF)', 'ali' ),
		'href'    => '/documents/#institutionnels',
	)
);

$ali_goal_data = array(
	array(
		__( 'Gestion économique', 'ali' ),
		__( 'Limiter l’augmentation des frais de scolarité ; réduire l’impact de la baisse de la contribution de l’AEFE ; renforcer notre rôle dans la stratégie immobilière ; soutenir les familles en difficulté.', 'ali' ),
	),
	array(
		__( 'Qualité éducative', 'ali' ),
		__( 'Veiller au respect des heures de cours ; accroître les places dans les options et initiatives ; obtenir plus de transparence dans les critères de sélection.', 'ali' ),
	),
	array(
		__( 'Bien-être et inclusion', 'ali' ),
		__( 'Accompagner les familles face au harcèlement ; avancer vers une école inclusive avec un suivi des élèves EBEP ; limiter les effets de la chaleur en classe ; garantir des menus équilibrés et de qualité.', 'ali' ),
	),
	array(
		__( 'Échanges et communauté', 'ali' ),
		__( 'Promouvoir les échanges et projets communs entre Conde de Orgaz et La Moraleja.', 'ali' ),
	),
);
$ali_goals = array();
foreach ( $ali_goal_data as $ali_n => $ali_goal ) {
	$ali_goals[] = ali_tile(
		array(
			/* translators: %d: objective number. */
			'kicker' => sprintf( __( 'Objectif %d', 'ali' ), $ali_n + 1 ),
			'title'  => $ali_goal[0],
			'text'   => $ali_goal[1],
			'bg'     => 'surface',
		)
	);
}
echo ali_section( __( 'Objectifs de l’année', 'ali' ), 'cream', ali_title( __( 'Objectifs de l’année', 'ali' ) ) . ali_grid( $ali_goals, 2, '18rem' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

$ali_win_data = array(
	array(
		__( 'Participation institutionnelle', 'ali' ),
		__( 'Présence dans toutes les instances et commissions ; collaboration au nouveau règlement intérieur.', 'ali' ),
	),
	array(
		__( 'Accompagnement des familles', 'ali' ),
		__( 'Soutien face au harcèlement et aux besoins éducatifs particuliers ; accueil des nouvelles familles ; orientation vers l’université.', 'ali' ),
	),
	array(
		__( 'Projets éducatifs et solidaires', 'ali' ),
		__( 'Consolidation des voyages au Sénégal ; British Council pour le primaire et le secondaire ; nouvelles activités en français et en espagnol.', 'ali' ),
	),
	array(
		__( 'Communauté scolaire', 'ali' ),
		__( 'Rencontres entre familles, conférences et collaboration avec l’Association des anciens élèves.', 'ali' ),
	),
);
$ali_wins = array();
foreach ( $ali_win_data as $ali_win ) {
	$ali_wins[] = ali_tile(
		array(
			'title' => $ali_win[0],
			'text'  => $ali_win[1],
			'bg'    => 'infos-pratiques',
		)
	);
}
echo ali_section( __( 'Nos réussites', 'ali' ), 'base', ali_title( __( 'Nos réussites', 'ali' ) ) . ali_grid( $ali_wins, 2, '18rem' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

echo ali_more_pages( 'objectifs-et-bilan' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
