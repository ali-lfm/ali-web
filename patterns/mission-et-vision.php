<?php
/**
 * Title: Page · Mission et vision
 * Slug: ali/mission-et-vision
 * Categories: ali
 * Description: Mission, vision et quatre valeurs de l’ALI.
 * Keywords: mission, vision, valeurs
 * Viewport Width: 1280
 *
 * @package ali
 */

echo ali_page_header_markup( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	array(
		'style'   => 'green',
		'crumbs'  => __( 'Accueil › L’ALI › Mission et vision', 'ali' ),
		'eyebrow' => __( 'Mission et vision', 'ali' ),
		'title'   => __( 'Pourquoi', 'ali' ),
		'accent'  => __( 'nous existons', 'ali' ),
		'intro'   => __( '[Une ligne qui résume la raison d’être de l’ALI.]', 'ali' ),
	)
);

$ali_mv = array(
	ali_tile(
		array(
			'kicker' => __( 'Mission', 'ali' ),
			'title'  => __( '« [Phrase de mission : ce que nous faisons et pour qui] »', 'ali' ),
			'bg'     => 'solidarite',
			'level'  => 2,
		)
	),
	ali_tile(
		array(
			'kicker' => __( 'Vision', 'ali' ),
			'title'  => __( '« [Phrase de vision : le Lycée que nous voulons] »', 'ali' ),
			'bg'     => 'education',
			'level'  => 2,
		)
	),
);
echo ali_section( __( 'Mission et vision', 'ali' ), 'cream', ali_grid( $ali_mv, 2, '20rem' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

$ali_values = array();
for ( $ali_i = 1; $ali_i <= 4; $ali_i++ ) {
	$ali_values[] = ali_tile(
		array(
			/* translators: %d: value number. */
			'title' => sprintf( __( '[Valeur %d]', 'ali' ), $ali_i ),
			'text'  => __( '[Une ligne qui l’explique, avec un exemple.]', 'ali' ),
			'bg'    => 'surface',
		)
	);
}
echo ali_section( __( 'Nos valeurs', 'ali' ), 'base', ali_title( __( 'Nos valeurs', 'ali' ) ) . ali_grid( $ali_values, 4, '12rem' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

echo ali_join_band(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
echo ali_more_pages( 'mission-et-vision' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
