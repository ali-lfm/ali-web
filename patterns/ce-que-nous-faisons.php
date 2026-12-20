<?php
/**
 * Title: Page · Ce que nous faisons
 * Slug: ali/ce-que-nous-faisons
 * Categories: ali
 * Description: Les six domaines d’action de l’ALI, chacun avec un lien vers la page où on les voit à l’œuvre.
 * Keywords: ce que nous faisons, domaines, actions
 * Viewport Width: 1280
 *
 * @package ali
 */

echo ali_page_header_markup( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	array(
		'style'   => 'violet',
		'crumbs'  => __( 'Accueil › L’ALI › Ce que nous faisons', 'ali' ),
		'eyebrow' => __( 'Ce que nous faisons', 'ali' ),
		'title'   => __( 'Plus que des messages,', 'ali' ),
		'accent'  => __( 'des actions', 'ali' ),
		'intro'   => __( 'Nous représentons les familles dans les instances officielles, pour les bourses et la caisse de solidarité. Nous portons des projets éducatifs et solidaires, accompagnons les familles et organisons des rencontres toute l’année.', 'ali' ),
		'label'   => __( 'Nous rejoindre', 'ali' ),
		'href'    => '/adherer/',
	)
);

// Title, where to see it, link, colour (same tokens as the categories).
$ali_areas = array(
	array( __( 'Nous représentons les familles', 'ali' ), __( 'L’équipe', 'ali' ), '/equipe/', 'ali-communaute' ),
	array( __( 'Nous veillons à la qualité éducative', 'ali' ), __( 'Scolidaires', 'ali' ), '/scolidaires/', 'education' ),
	array( __( 'Nous portons des projets solidaires', 'ali' ), __( 'Projets', 'ali' ), '/projets/', 'solidarite' ),
	array( __( 'Nous accompagnons sur les sujets sensibles', 'ali' ), __( 'Accompagnement', 'ali' ), '/accompagnement/', 'accompagnement' ),
	array( __( 'Nous organisons rencontres et fêtes', 'ali' ), __( 'Événements', 'ali' ), '/category/evenements/', 'evenements' ),
	array( __( 'Nous informons sur la vie du Lycée', 'ali' ), __( 'Documents', 'ali' ), '/documents/', 'infos-pratiques' ),
);
$ali_tiles = array();
foreach ( $ali_areas as $ali_area ) {
	$ali_tiles[] = ali_tile(
		array(
			'title' => $ali_area[0],
			'text'  => __( '[Deux lignes : ce que nous faisons dans ce domaine, avec un exemple concret.]', 'ali' ),
			/* translators: %s: name of the page where the area can be seen. */
			'label' => sprintf( __( 'Où le voir : %s →', 'ali' ), $ali_area[1] ),
			'href'  => $ali_area[2],
			'bg'    => $ali_area[3],
		)
	);
}
echo ali_section( __( 'Nos six domaines', 'ali' ), 'cream', ali_grid( $ali_tiles, 3, '17rem' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

echo ali_join_band(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
echo ali_more_pages( 'ce-que-nous-faisons' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
