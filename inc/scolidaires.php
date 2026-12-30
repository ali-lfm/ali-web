<?php
/**
 * Scolidaires pages: the project page, the two area pages (Éducation, Culture) and one "fiche"
 * per activity. All of them reuse the pieces in sections.php, and the fiches share one layout:
 * the texts live in the array below, so adding an activity means adding one entry.
 *
 * An empty fact ('') is not shown. [Square brackets] only remain in the blank layout for new activities.
 *
 * @package ali
 */

defined( 'ABSPATH' ) || exit;

/**
 * The two areas of Scolidaires.
 *
 * @return array<string,array{0:string,1:string,2:string}> Slug => title, page URL, section kicker.
 */
function ali_scolidaires_areas() {
	return array(
		'education' => array( __( 'Éducation', 'ali' ), '/scolidaires-education/', __( 'Pour apprendre', 'ali' ) ),
		'culture'   => array( __( 'Culture', 'ali' ), '/scolidaires-culture/', __( 'Pour profiter', 'ali' ) ),
	);
}

/**
 * The activities (fiches). Page slug => data.
 *
 * Keys: area, title, accent (second line of the heading), card (one line shown on the tiles),
 * intro, facts (who, price, when, where), about (paragraphs), links (label, URL), steps
 * (null = the three standard steps, array() = no steps) and cta (label, URL).
 *
 * @return array<string,array<string,mixed>>
 */
function ali_scolidaires_fiches() {
	return array(
		'scolidaires-echanges'           => array(
			'area'  => 'education',
			'title' => __( 'Échanges', 'ali' ),
			'accent' => __( 'entre familles', 'ali' ),
			'card'  => __( 'Séjours linguistiques et culturels entre familles', 'ali' ),
			'intro' => __( 'Des familles du Lycée organisent un séjour culturel et linguistique en France en échange de l’accueil d’un jeune Français pendant les vacances.', 'ali' ),
			'facts' => array(
				__( 'Familles du Lycée et de France', 'ali' ),
				'',
				__( 'Vacances scolaires', 'ali' ),
				__( 'France et Madrid', 'ali' ),
			),
			'about' => array(
				__( 'Une famille du Lycée peut organiser un séjour en France pour son enfant, en échange de l’accueil d’un jeune Français chez elle pendant les vacances. Les familles qui vivent en France peuvent aussi chercher une famille espagnole pour un échange.', 'ali' ),
				__( 'Vous nous écrivez, nous cherchons une famille intéressée et vous convenez ensemble des dates. L’immersion est une bonne façon de s’imprégner d’une langue et d’une culture.', 'ali' ),
			),
		),
		'scolidaires-soutien'            => array(
			'area'  => 'education',
			'title' => __( 'Soutien scolaire', 'ali' ),
			'accent' => __( 'volontaire', 'ali' ),
			'card'  => __( 'Aide aux devoirs par des bénévoles', 'ali' ),
			'intro' => __( 'Des élèves cherchent de l’aide pour leurs devoirs ; des bénévoles proposent la leur.', 'ali' ),
			'facts' => array(
				__( 'Élèves du Lycée', 'ali' ),
				'',
				'',
				'',
			),
			'about' => array(
				__( 'Les bénévoles peuvent être des familles nouvellement arrivées, des enseignants en activité ou des enseignants retraités. Chacun donne le temps qu’il peut.', 'ali' ),
				__( 'Écrivez-nous en précisant si vous cherchez de l’aide ou si vous voulez en proposer, et pour quelle classe.', 'ali' ),
			),
		),
		'scolidaires-clubs-conversation' => array(
			'area'  => 'education',
			'title' => __( 'Clubs de', 'ali' ),
			'accent' => __( 'conversation', 'ali' ),
			'card'  => __( 'Pratiquer une langue en petits groupes', 'ali' ),
			'intro' => __( 'Pratiquer le français ou l’espagnol en parlant avec d’autres familles, en petits groupes.', 'ali' ),
			'facts' => array(
				__( 'Enfants et adultes', 'ali' ),
				'',
				'',
				'',
			),
			'about' => array(
				__( 'Un club réunit de 2 à 4 personnes qui pratiquent une langue étrangère et échangent sur une culture. Les membres choisissent la fréquence, le lieu et les sujets, sans modérateur. La langue change une fois sur deux.', 'ali' ),
				__( 'On progresse dans une langue, on découvre une culture et on crée des liens d’amitié.', 'ali' ),
			),
			'steps' => array(
				array( __( 'Écrivez-nous', 'ali' ), __( 'Cliquez sur « Je veux participer » : le formulaire de contact s’ouvre.', 'ali' ) ),
				array( __( 'On vous met en relation', 'ali' ), __( 'Les groupes se forment selon la langue et l’âge.', 'ali' ) ),
				array( __( 'Première séance', 'ali' ), __( 'La première séance s’organise entre les membres.', 'ali' ) ),
			),
		),
		'scolidaires-lumni'              => array(
			'area'  => 'education',
			'title' => __( 'Lumni', 'ali' ),
			'accent' => __( 'pour réviser', 'ali' ),
			'card'  => __( 'Contenus audiovisuels certifiés, de la maternelle à la terminale', 'ali' ),
			'intro' => __( 'Une plateforme éducative de contenus audiovisuels certifiés, de la maternelle à la terminale.', 'ali' ),
			'facts' => array(
				__( 'De la maternelle à la terminale', 'ali' ),
				__( 'Gratuit', 'ali' ),
				__( 'À tout moment', 'ali' ),
				__( 'En ligne', 'ali' ),
			),
			'about' => array(
				__( 'Lancée en mars 2020 par des acteurs de l’audiovisuel public français, Lumni propose des contenus certifiés pour consolider le programme scolaire.', 'ali' ),
				__( 'Les élèves y trouvent des vidéos et des contenus pour réviser, classés par niveau.', 'ali' ),
			),
			'links' => array(
				array( __( 'Visiter Lumni', 'ali' ), 'https://www.lumni.fr/' ),
			),
			'steps' => array(),
			'cta'   => array( __( 'Visiter Lumni', 'ali' ), 'https://www.lumni.fr/' ),
		),
		'scolidaires-centres-culturels'  => array(
			'area'  => 'culture',
			'title' => __( 'Centres', 'ali' ),
			'accent' => __( 'culturels', 'ali' ),
			'card'  => __( 'Instituts français, alliances et Casa de Velázquez', 'ali' ),
			'intro' => __( 'Où retrouver la culture française à Madrid et ailleurs en Espagne.', 'ali' ),
			'facts' => array(
				__( 'Toute la famille', 'ali' ),
				'',
				'',
				__( 'Madrid et Espagne', 'ali' ),
			),
			'about' => array(
				__( 'Il y a aujourd’hui 4 instituts français en Espagne : Madrid, Barcelone, Bilbao et Saragosse.', 'ali' ),
				__( 'La Casa de Velázquez, Académie de France à Madrid, accueille et accompagne chaque année une centaine de chercheurs et d’artistes.', 'ali' ),
			),
			'links' => array(
				array( __( 'Institut français de Madrid', 'ali' ), 'https://www.institutfrancais.es/madrid/' ),
				array( __( 'Alliance française de Madrid', 'ali' ), 'https://www.afmadrid.es/' ),
				array( __( 'Casa de Velázquez', 'ali' ), 'https://www.casadevelazquez.org/es/' ),
			),
			'steps' => array(),
			'cta'   => array( __( 'Nous contacter', 'ali' ), '/contact/' ),
		),
		'scolidaires-clubs-lecture'      => array(
			'area'  => 'culture',
			'title' => __( 'Clubs de', 'ali' ),
			'accent' => __( 'lecture', 'ali' ),
			'card'  => __( 'Lire à Madrid, en espagnol et en français', 'ali' ),
			'intro' => __( 'Des clubs de lecture à Madrid, en espagnol et en français.', 'ali' ),
			'facts' => array(
				__( 'Enfants et adultes', 'ali' ),
				'',
				'',
				__( 'Bibliothèques et Institut français', 'ali' ),
			),
			'about' => array(
				__( 'Les bibliothèques publiques de la Communauté de Madrid proposent des clubs de lecture en espagnol. L’Institut français en propose en français, pour les enfants comme pour les adultes.', 'ali' ),
				__( 'La Chiquiteca, à l’Institut français, pour les enfants ; les clubs des bibliothèques à partir de 14 ans.', 'ali' ),
			),
			'links' => array(
				array( __( 'Institut français de Madrid', 'ali' ), 'https://www.institutfrancais.es/madrid/' ),
			),
			'steps' => array(),
			'cta'   => array( __( 'Nous contacter', 'ali' ), '/contact/' ),
		),
		'scolidaires-tv-radio'           => array(
			'area'  => 'culture',
			'title' => __( 'TV et radio', 'ali' ),
			'accent' => __( 'en français', 'ali' ),
			'card'  => __( 'Médias francophones disponibles depuis l’Espagne', 'ali' ),
			'intro' => __( 'Des médias en français que l’on peut suivre depuis l’Espagne.', 'ali' ),
			'facts' => array(
				__( 'Toute la famille', 'ali' ),
				'',
				__( 'À tout moment', 'ali' ),
				__( 'En ligne et à la télévision', 'ali' ),
			),
			'about' => array(
				__( 'ARTE Journal Junior propose chaque jour 7 minutes d’informations pour les 10-14 ans. TV5 Monde diffuse en français, sous-titré en quatorze langues.', 'ali' ),
				__( 'France Médias Monde réunit France 24, RFI et Monte Carlo Doualiya.', 'ali' ),
			),
			'links' => array(
				array( __( 'TV5 Monde', 'ali' ), 'https://www.tv5monde.com/' ),
				array( __( 'France Médias Monde', 'ali' ), 'https://www.francemediasmonde.com/' ),
			),
			'steps' => array(),
			'cta'   => array( __( 'Nous contacter', 'ali' ), '/contact/' ),
		),
		'scolidaires-en-famille'         => array(
			'area'  => 'culture',
			'title' => __( 'Plans', 'ali' ),
			'accent' => __( 'en famille', 'ali' ),
			'card'  => __( 'Des idées de sorties et de centres de vacances', 'ali' ),
			'intro' => __( 'Des idées de sorties et de centres de vacances pour les familles.', 'ali' ),
			'facts' => array( __( 'Toute la famille', 'ali' ), '', '', '' ),
			'about' => array( __( 'Des propositions à partager en famille, à Madrid et ailleurs.', 'ali' ) ),
			'steps' => array(),
			'cta'   => array( __( 'Nous contacter', 'ali' ), '/contact/' ),
		),
	);
}

/**
 * Blank values for anything a fiche leaves out, so every fiche has the same layout.
 *
 * @return array<string,mixed>
 */
function ali_scolidaires_fiche_defaults() {
	return array(
		'area'   => 'education',
		'title'  => __( '[Nom de l’activité]', 'ali' ),
		'accent' => '',
		'card'   => __( '[Une ligne : ce que c’est et pour qui.]', 'ali' ),
		'intro'  => __( '[Deux lignes : ce que c’est, pour qui et ce que l’on y fait.]', 'ali' ),
		'facts'  => array(
			__( '[Âges ou familles]', 'ali' ),
			__( '[Gratuit ou prix]', 'ali' ),
			__( '[Jour et heure]', 'ali' ),
			__( '[Lieu]', 'ali' ),
		),
		'about'  => array(
			__( '[Paragraphe : comment ça marche, combien de personnes, ce que l’on fait.]', 'ali' ),
			__( '[Paragraphe : ce que gagne quiconque participe.]', 'ali' ),
		),
		'links'  => array(),
		'steps'  => null,
		'cta'    => array( __( 'Je veux participer', 'ali' ), '/contact/' ),
	);
}

/**
 * Standard "how to take part" steps.
 *
 * @return array<int,array{0:string,1:string}>
 */
function ali_scolidaires_default_steps() {
	return array(
		array( __( 'Écrivez-nous', 'ali' ), __( 'Cliquez sur « Je veux participer » : le formulaire de contact s’ouvre.', 'ali' ) ),
		array( __( 'On vous répond', 'ali' ), __( 'Nous vous répondons par e-mail et nous vous mettons en contact avec la bonne personne.', 'ali' ) ),
	);
}

/**
 * List of links, one per line.
 *
 * @param array<int,array{0:string,1:string}> $links Label and URL.
 * @return string Block markup.
 */
function ali_links_list( $links ) {
	$items = '';
	foreach ( $links as $link ) {
		$items .= '<!-- wp:list-item -->' . "\n" . '<li><a href="' . esc_url( $link[1] ) . '">' . esc_html( $link[0] ) . "</a></li>\n<!-- /wp:list-item -->\n";
	}
	return '<!-- wp:list {"align":"wide"} -->' . "\n" . '<ul class="wp-block-list alignwide">' . "\n" . $items . "</ul>\n<!-- /wp:list -->\n\n";
}

/**
 * Tiles that link to the fiches of one area.
 *
 * @param string $area    Area slug.
 * @param string $skip    Slug to leave out (the page being built).
 * @param int    $max     Maximum number of tiles (0 = all).
 * @param string $bg      Tile background token.
 * @return string Block markup.
 */
function ali_scolidaires_tiles( $area, $skip = '', $max = 0, $bg = 'education' ) {
	$tiles = array();
	foreach ( ali_scolidaires_fiches() as $slug => $f ) {
		if ( $f['area'] !== $area || $slug === $skip ) {
			continue;
		}
		$tiles[] = ali_tile(
			array(
				'title' => trim( $f['title'] . ' ' . ( isset( $f['accent'] ) ? $f['accent'] : '' ) ),
				'text'  => $f['card'],
				'label' => __( 'Voir →', 'ali' ),
				'href'  => '/' . $slug . '/',
				'bg'    => $bg,
			)
		);
		if ( $max && count( $tiles ) >= $max ) {
			break;
		}
	}
	return ali_grid( $tiles, 3, '15rem' );
}

/**
 * One activity page. An unknown or empty slug gives the blank layout used by the pattern.
 *
 * @param string $slug Page slug.
 * @return string Block markup.
 */
function ali_scolidaires_fiche_markup( $slug = '' ) {
	$fiches = ali_scolidaires_fiches();
	$f      = wp_parse_args( isset( $fiches[ $slug ] ) ? $fiches[ $slug ] : array(), ali_scolidaires_fiche_defaults() );
	$areas  = ali_scolidaires_areas();
	$area   = isset( $areas[ $f['area'] ] ) ? $areas[ $f['area'] ] : $areas['education'];
	$name   = trim( $f['title'] . ' ' . $f['accent'] );

	$out = ali_page_header_markup(
		array(
			'style'   => 'lavender',
			/* translators: 1: area name, 2: activity name. */
			'crumbs'  => sprintf( __( 'Accueil › Scolidaires › %1$s › %2$s', 'ali' ), $area[0], $name ),
			/* translators: %s: area name. */
			'eyebrow' => sprintf( __( 'Scolidaires · %s', 'ali' ), $area[0] ),
			'title'   => $f['title'],
			'accent'  => $f['accent'],
			'intro'   => $f['intro'],
			'label'   => $f['cta'][0],
			'href'    => $f['cta'][1],
		)
	);

	// Key facts.
	$labels = array( __( 'Pour qui', 'ali' ), __( 'Prix', 'ali' ), __( 'Quand', 'ali' ), __( 'Où', 'ali' ) );
	$tiles  = array();
	foreach ( $labels as $i => $label ) {
		if ( '' === $f['facts'][ $i ] ) {
			continue;
		}
		$tiles[] = ali_tile(
			array(
				'kicker' => $label,
				'title'  => $f['facts'][ $i ],
				'bg'     => 'education',
			)
		);
	}
	if ( $tiles ) {
		$out .= ali_section( __( 'En bref', 'ali' ), 'cream', ali_grid( $tiles, 4, '12rem' ) );
	}

	// What it is.
	$inner = ali_title( __( 'De quoi s’agit-il ?', 'ali' ), '', $name );
	foreach ( $f['about'] as $paragraph ) {
		$inner .= ali_text( $paragraph );
	}
	if ( $f['links'] ) {
		$inner .= ali_links_list( $f['links'] );
	}
	$out .= ali_section( __( 'De quoi s’agit-il ?', 'ali' ), 'base', $inner );

	// How to take part.
	$steps = null === $f['steps'] ? ali_scolidaires_default_steps() : $f['steps'];
	if ( $steps ) {
		$tiles = array();
		foreach ( $steps as $i => $step ) {
			$tiles[] = ali_tile(
				array(
					/* translators: %d: step number. */
					'kicker' => sprintf( __( 'Étape %d', 'ali' ), $i + 1 ),
					'title'  => $step[0],
					'text'   => $step[1],
					'bg'     => 'surface',
				)
			);
		}
		$out .= ali_section( __( 'Comment participer', 'ali' ), 'cream', ali_title( __( 'Comment participer', 'ali' ) ) . ali_grid( $tiles, 3, '15rem' ) );
	}

	// More in the same area.
	/* translators: %s: area name. */
	$more = sprintf( __( 'Plus en %s', 'ali' ), $area[0] );
	$out .= ali_section(
		$more,
		'base',
		ali_title( $more ) . ali_scolidaires_tiles( $f['area'], $slug, 3, 'education' )
	);

	$out .= ali_join_band( __( 'Scolidaires', 'ali' ), __( 'Participez', 'ali' ), __( 'Je veux participer', 'ali' ), '/contact/' );
	return $out;
}

/**
 * One area page (Éducation or Culture): header, the tiles of its fiches and the closing band.
 *
 * @param string $area Area slug.
 * @return string Block markup.
 */
function ali_scolidaires_area_markup( $area ) {
	$areas = ali_scolidaires_areas();
	$a     = $areas[ $area ];
	$head  = array(
		'education' => array( __( 'Apprendre', 'ali' ), __( 'ensemble', 'ali' ), __( 'Du soutien, des échanges et de la conversation pour accompagner la scolarité des enfants, dans les deux langues.', 'ali' ) ),
		'culture'   => array( __( 'Profiter de', 'ali' ), __( 'la culture', 'ali' ), __( 'Centres culturels, clubs de lecture et médias : la culture française et francophone à portée de main depuis Madrid.', 'ali' ) ),
	);
	$out   = ali_page_header_markup(
		array(
			'style'   => 'lavender',
			/* translators: %s: area name. */
			'crumbs'  => sprintf( __( 'Accueil › Scolidaires › %s', 'ali' ), $a[0] ),
			/* translators: %s: area name. */
			'eyebrow' => sprintf( __( 'Scolidaires · %s', 'ali' ), $a[0] ),
			'title'   => $head[ $area ][0],
			'accent'  => $head[ $area ][1],
			'intro'   => $head[ $area ][2],
			'label'   => __( 'Je veux participer', 'ali' ),
			'href'    => '/contact/',
		)
	);
	$out  .= ali_section( $a[0], 'cream', ali_title( $a[0], '', $a[2] ) . ali_scolidaires_tiles( $area, '', 0, 'education' ) );
	$out  .= ali_join_band( __( 'Scolidaires', 'ali' ), __( 'Apprendre ensemble', 'ali' ), __( 'Je veux participer', 'ali' ), '/contact/' );
	return $out;
}

/**
 * The project page: header, the mandatory subsidy text, both areas and the closing band.
 *
 * @return string Block markup.
 */
function ali_scolidaires_project_markup() {
	$areas = ali_scolidaires_areas();
	$out   = ali_page_header_markup(
		array(
			'style'   => 'violet',
			'crumbs'  => __( 'Accueil › Scolidaires', 'ali' ),
			'eyebrow' => __( 'Scolidaires · Éducation et culture', 'ali' ),
			'title'   => __( 'Apprendre ensemble,', 'ali' ),
			'accent'  => __( 'en deux langues', 'ali' ),
			'intro'   => __( 'Un projet culturel et éducatif franco-espagnol, ouvert à toutes les familles du Lycée.', 'ali' ),
			'label'   => __( 'Je veux participer', 'ali' ),
			'href'    => '/contact/',
		)
	);

	// Mandatory text: word for word, as on the current site.
	$subsidy = ali_tile(
		array(
			'kicker' => __( 'Scolidaires', 'ali' ),
			'text'   => __( 'Cette initiative de l’association de parents d’élèves du Lycée Français de Madrid («l’ALI») est subventionnée par le Ministère de l’Europe et des Affaires Étrangères (MEAE) à travers le dispositif de Soutien au tissu associatif des Français à l’étranger (STAFE). Nous remercions le MEAE de nous avoir accompagnés dans le lancement de ce projet qui nous tient tant à cœur', 'ali' ),
			'bg'     => 'infos-pratiques',
		)
	);
	$out .= ali_section( __( 'Le projet', 'ali' ), 'cream', $subsidy );

	foreach ( $areas as $slug => $a ) {
		$out .= ali_section(
			$a[0],
			'education' === $slug ? 'base' : 'cream',
			ali_title( $a[0], '', $a[2] ) . ali_scolidaires_tiles( $slug, '', 0, 'education' ),
			$slug
		);
	}

	$out .= ali_join_band( __( 'Scolidaires', 'ali' ), __( 'Apprendre ensemble', 'ali' ), __( 'Je veux participer', 'ali' ), '/contact/' );
	return $out;
}
