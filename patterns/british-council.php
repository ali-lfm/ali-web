<?php
/**
 * Title: Page · British Council
 * Slug: ali/british-council
 * Categories: ali
 * Description: Les cours d’anglais du British Council pour le primaire et le secondaire, avec le lien vers les horaires et les prix.
 * Keywords: british council, anglais
 * Viewport Width: 1280
 *
 * @package ali
 */

$ali_bc_url = 'https://www.britishcouncil.es/ingles/centros/madrid/liceo-frances/precios-horarios';

echo ali_page_header_markup( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	array(
		'style'   => 'petrol',
		'crumbs'  => __( 'Accueil › Projets › British Council', 'ali' ),
		'eyebrow' => __( 'British Council', 'ali' ),
		'title'   => __( 'L’anglais', 'ali' ),
		'accent'  => __( 'après les cours', 'ali' ),
		'intro'   => __( 'Des cours d’anglais avec le British Council pour les élèves du primaire et du secondaire.', 'ali' ),
		'label'   => __( 'Horaires, prix et inscriptions', 'ali' ),
		'href'    => $ali_bc_url,
	)
);

$ali_tiles = array(
	ali_tile(
		array(
			'kicker' => __( 'Primaire · du CP au CM2', 'ali' ),
			'title'  => __( 'Au Lycée', 'ali' ),
			'text'   => __( 'Les cours ont lieu au Lycée français, à Conde de Orgaz.', 'ali' ),
			'bg'     => 'education',
		)
	),
	ali_tile(
		array(
			'kicker' => __( 'Secondaire', 'ali' ),
			'title'  => __( 'Hors du Lycée', 'ali' ),
			'text'   => __( 'Les cours ont lieu avenida de los Madroños 38, à Madrid.', 'ali' ),
			'bg'     => 'education',
		)
	),
);
echo ali_section( __( 'Où ont lieu les cours', 'ali' ), 'cream', ali_title( __( 'Où ont lieu les cours', 'ali' ) ) . ali_grid( $ali_tiles, 2, '18rem' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

echo ali_join_band(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
