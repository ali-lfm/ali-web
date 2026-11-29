<?php
/**
 * Title: Page · Objectifs et bilan
 * Slug: ali/objectifs-et-bilan
 * Categories: ali
 * Description: Six objectifs de l’année avec leur état d’avancement, et le bilan de l’année précédente.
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
		'intro'   => __( '[Une ligne : les objectifs viennent de la Déclaration d’intentions 2026-2027, votée par [qui].]', 'ali' ),
		'label'   => __( 'Déclaration d’intentions (PDF)', 'ali' ),
		'href'    => '/documents/#institutionnels',
	)
);

// State of each objective (written by hand, edited by the volunteers).
$ali_states = array(
	__( 'En cours', 'ali' ),
	__( 'En cours', 'ali' ),
	__( 'En attente', 'ali' ),
	__( 'Atteint', 'ali' ),
	__( 'En cours', 'ali' ),
	__( 'En attente', 'ali' ),
);
$ali_goals = array();
foreach ( $ali_states as $ali_n => $ali_state ) {
	$ali_goals[] = ali_tile(
		array(
			/* translators: 1: objective number, 2: state of progress. */
			'kicker' => sprintf( __( '%1$02d · %2$s', 'ali' ), $ali_n + 1, $ali_state ),
			/* translators: %d: objective number. */
			'title'  => sprintf( __( '[Objectif %d]', 'ali' ), $ali_n + 1 ),
			'text'   => __( '[Ce que nous voulons obtenir et comment nous le mesurerons.]', 'ali' ),
			'bg'     => 'surface',
		)
	);
}
echo ali_section( __( 'Objectifs de l’année', 'ali' ), 'cream', ali_title( __( 'Objectifs de l’année', 'ali' ) ) . ali_grid( $ali_goals, 3, '16rem' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

$ali_wins = array();
for ( $ali_i = 0; $ali_i < 4; $ali_i++ ) {
	$ali_wins[] = ali_tile(
		array(
			'title' => __( '[Nº]', 'ali' ),
			'text'  => __( '[Ce qui a été obtenu]', 'ali' ),
			'bg'    => 'infos-pratiques',
		)
	);
}
echo ali_section( __( 'Bilan de l’année dernière', 'ali' ), 'base', ali_title( __( 'Bilan de l’année dernière', 'ali' ) ) . ali_grid( $ali_wins, 4, '12rem' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

echo ali_more_pages( 'objectifs-et-bilan' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
