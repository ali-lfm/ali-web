<?php
/**
 * Title: Page · L’équipe
 * Slug: ali/equipe
 * Categories: ali
 * Description: L’équipe de l’ALI : bureau, représentants et bénévoles, avec photo, fonction et une phrase chacun.
 * Keywords: équipe, bureau, bénévoles, représentants
 * Viewport Width: 1280
 *
 * @package ali
 */

echo ali_page_header_markup( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	array(
		'style'   => 'raspberry',
		'crumbs'  => __( 'Accueil › L’ALI › L’équipe', 'ali' ),
		'eyebrow' => __( 'L’équipe', 'ali' ),
		'title'   => __( 'Qui est', 'ali' ),
		'accent'  => __( 'qui', 'ali' ),
		'intro'   => __( '[Une ligne : des parents bénévoles, avec des enfants à tous les niveaux, qui représentent les familles dans les conseils du Lycée.]', 'ali' ),
		'label'   => __( 'Écrivez-nous', 'ali' ),
		'href'    => '/contact/',
	)
);

$ali_board = array();
for ( $ali_i = 0; $ali_i < 5; $ali_i++ ) {
	$ali_board[] = ali_person();
}
echo ali_section( __( 'Bureau', 'ali' ), 'cream', ali_title( __( 'Bureau', 'ali' ) ) . ali_grid( $ali_board, 5, '10rem' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

$ali_team = array();
for ( $ali_i = 0; $ali_i < 12; $ali_i++ ) {
	$ali_team[] = ali_person();
}
echo ali_section( __( 'Représentants et bénévoles', 'ali' ), 'base', ali_title( __( 'Représentants et bénévoles', 'ali' ) ) . ali_grid( $ali_team, 4, '12rem' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

echo ali_join_band( __( 'Rejoins l’équipe', 'ali' ), __( 'Rejoignez l’équipe', 'ali' ), __( 'Je veux être bénévole', 'ali' ), '/adherer/' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
echo ali_more_pages( 'equipe' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
