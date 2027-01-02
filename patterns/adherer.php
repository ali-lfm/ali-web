<?php
/**
 * Title: Page · Rejoindre l’ALI
 * Slug: ali/adherer
 * Categories: ali
 * Description: Les façons d’aider l’ALI : bénévolat et participation.
 * Keywords: adhérer, rejoindre, bénévole
 * Viewport Width: 1280
 *
 * @package ali
 */

echo ali_page_header_markup( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	array(
		'style'   => 'raspberry',
		'crumbs'  => __( 'Accueil › Nous rejoindre', 'ali' ),
		'eyebrow' => __( 'Chaque famille compte', 'ali' ),
		'title'   => __( 'Rejoignez', 'ali' ),
		'accent'  => __( 'l’ALI', 'ali' ),
		'intro'   => __( 'Sans cotisation. Vous pouvez nous aider comme bénévole ou, tout simplement, en participant.', 'ali' ),
		'label'   => __( 'Écrivez-nous', 'ali' ),
		'href'    => '/contact/',
	)
);

echo ali_section( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	__( 'Comment nous rejoindre', 'ali' ),
	'cream',
	ali_title( __( 'Comment nous rejoindre', 'ali' ) )
	. ali_grid(
		array(
			ali_tile(
				array(
					'title' => __( 'Devenez bénévole', 'ali' ),
					'text' => __( 'Donnez un coup de main toute l’année, ou seulement pour un projet ou un événement.', 'ali' ),
					'label' => __( 'Écrivez-nous →', 'ali' ),
					'href' => '/contact/',
					'bg' => 'ali-communaute',
				)
			),
			ali_tile(
				array(
					'title' => __( 'Participez', 'ali' ),
					'text' => __( 'Venez à nos activités, à nos fêtes et à nos rencontres.', 'ali' ),
					'label' => __( 'Voir les actualités →', 'ali' ),
					'href' => '/actualites/',
					'bg' => 'evenements',
				)
			),
		),
		2,
		'18rem'
	)
);

echo ali_more_pages( 'adherer' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
