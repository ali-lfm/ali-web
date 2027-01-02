<?php
/**
 * Title: Page · Projets de l’ALI
 * Slug: ali/projets
 * Categories: ali
 * Description: Les projets en cours, avec un lien vers la page de chacun.
 * Keywords: projets
 * Viewport Width: 1280
 *
 * @package ali
 */

echo ali_page_header_markup( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	array(
		'style'   => 'green',
		'crumbs'  => __( 'Accueil › Projets', 'ali' ),
		'eyebrow' => __( 'Nos projets', 'ali' ),
		'title'   => __( 'Des projets', 'ali' ),
		'accent'  => __( 'pour les élèves', 'ali' ),
		'intro'   => __( 'Solidarité, langues et activités après les cours.', 'ali' ),
		'label'   => __( 'Écrivez-nous', 'ali' ),
		'href'    => '/contact/',
	)
);

echo ali_section( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	__( 'Les projets en cours', 'ali' ),
	'cream',
	ali_title( __( 'Les projets en cours', 'ali' ) )
	. ali_grid(
		array(
			ali_tile(
				array(
					'kicker' => __( 'Solidarité', 'ali' ),
					'title' => __( 'ALI Sénégal', 'ali' ),
					'text' => __( 'Des voyages solidaires pour les élèves du Lycée.', 'ali' ),
					'label' => __( 'Voir →', 'ali' ),
					'href' => '/projet-senegal/',
					'bg' => 'solidarite',
				)
			),
			ali_tile(
				array(
					'kicker' => __( 'Langues', 'ali' ),
					'title' => __( 'British Council', 'ali' ),
					'text' => __( 'Des cours d’anglais au primaire et au secondaire.', 'ali' ),
					'label' => __( 'Voir →', 'ali' ),
					'href' => '/british-council/',
					'bg' => 'education',
				)
			),
			ali_tile(
				array(
					'kicker' => __( 'Après les cours', 'ali' ),
					'title' => __( 'Activités', 'ali' ),
					'text' => __( 'Lecture avec des chiens, intelligence artificielle, Technovation Girls.', 'ali' ),
					'label' => __( 'Voir →', 'ali' ),
					'href' => '/activites-extrascolaires/',
					'bg' => 'infos-pratiques',
				)
			),
		),
		3,
		'15rem'
	)
);

echo ali_join_band(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
