<?php
/**
 * Title: Page · Café d’accueil
 * Slug: ali/cafe-daccueil
 * Categories: ali
 * Description: Le café d’accueil des nouvelles familles : de quoi il s’agit, comment on le vit et pourquoi il compte.
 * Keywords: café d’accueil, nouvelles familles
 * Viewport Width: 1280
 *
 * @package ali
 */

echo ali_page_header_markup( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	array(
		'style'   => 'orange',
		'crumbs'  => __( 'Accueil › Café d’accueil', 'ali' ),
		'eyebrow' => __( 'Nouvelles familles', 'ali' ),
		'title'   => __( 'Bienvenue', 'ali' ),
		'accent'  => __( 'au Lycée', 'ali' ),
		'intro'   => __( 'En septembre, un café gratuit pour les familles qui arrivent au Lycée. Sans inscription : venez directement.', 'ali' ),
		'label'   => __( 'Écrivez-nous', 'ali' ),
		'href'    => '/contact/',
	)
);

echo ali_section( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	__( 'Le café d’accueil', 'ali' ),
	'base',
	ali_title( __( 'De quoi s’agit-il ?', 'ali' ) )
	. ali_text( __( 'Un café pour rencontrer d’autres familles et poser vos premières questions sur la vie au Lycée : les horaires, la cantine, les activités extrascolaires, à qui s’adresser.', 'ali' ) )
	. ali_title( __( 'Comment ça se passe', 'ali' ) )
	. ali_text( __( 'Des familles de l’ALI vous attendent. Si vous le souhaitez, nous vous mettons en contact avec une famille marraine qui a des enfants d’âges proches des vôtres.', 'ali' ) )
	. ali_title( __( 'Pourquoi c’est important', 'ali' ) )
	. ali_text( __( 'Arriver dans une nouvelle école, et parfois dans un nouveau pays, est plus facile quand quelqu’un vous attend.', 'ali' ) )
);

echo ali_join_band(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
