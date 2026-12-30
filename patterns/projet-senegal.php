<?php
/**
 * Title: Page · Projet Sénégal
 * Slug: ali/projet-senegal
 * Categories: ali
 * Description: Le projet ALI Sénégal : de quoi il s’agit, comment on le vit et pourquoi il compte.
 * Keywords: sénégal, voyage solidaire
 * Viewport Width: 1280
 *
 * @package ali
 */

echo ali_page_header_markup( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	array(
		'style'   => 'orange',
		'crumbs'  => __( 'Accueil › Projets › Sénégal', 'ali' ),
		'eyebrow' => __( 'Solidarité', 'ali' ),
		'title'   => __( 'Apprendre', 'ali' ),
		'accent'  => __( 'en aidant', 'ali' ),
		'intro'   => __( 'Le projet ALI Sénégal : des voyages solidaires pour les élèves du Lycée, avec Cooperating NGO.', 'ali' ),
		'label'   => __( 'Écrivez-nous', 'ali' ),
		'href'    => '/contact/',
	)
);

echo ali_section( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	__( 'Le voyage', 'ali' ),
	'base',
	ali_title( __( 'De quoi s’agit-il ?', 'ali' ) )
	. ali_text( __( 'Avec Cooperating NGO, nous proposons à nos élèves, à partir de 14 ans, des voyages solidaires : une expérience unique de volontariat et d’apprentissage interculturel.', 'ali' ) )
	. ali_title( __( 'Comment on le vit', 'ali' ) )
	. ali_text( __( 'Les élèves participent à des actions de coopération dans des orphelinats, des écoles et des centres d’accueil, et partagent leur temps libre avec les enfants. Ils découvrent aussi le pays, ses paysages et l’hospitalité de ses habitants.', 'ali' ) )
	. ali_title( __( 'Pourquoi c’est important', 'ali' ) )
	. ali_text( __( 'Un voyage solidaire ne profite pas seulement à ceux qui le reçoivent : il transforme aussi ceux qui y prennent part. C’est l’occasion de grandir, de sortir de sa zone de confort et de regarder le monde autrement.', 'ali' ) )
	. ali_text( __( 'Le voyage de février 2026 a eu lieu. D’autres suivront l’année prochaine.', 'ali' ) )
);

echo ali_join_band(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
