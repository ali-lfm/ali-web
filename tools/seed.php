<?php
/**
 * ALI sample data. Development only.
 *
 * Usage (from the WordPress root, with the LocalWP site shell):
 *   wp eval-file wp-content/themes/ali/tools/seed.php
 *
 * Only runs when wp_get_environment_type() is local, development or staging.
 * Can be run again: items that already exist (same slug) are not duplicated.
 * Creates: the 5 categories, the "projet" tag, the menu pages, sample posts
 * (one pinned) with generated cover images, pretty permalinks and the
 * home / news page settings.
 *
 * @package ali
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit; // Never runs from the browser.
}

/*
 * Never run on production: this script changes options (home page, permalinks)
 * and creates sample posts. WordPress reports "production" unless
 * WP_ENVIRONMENT_TYPE is defined, so staging needs it in wp-config.php.
 */
$ali_env = wp_get_environment_type();
if ( ! in_array( $ali_env, array( 'local', 'development', 'staging' ), true ) ) {
	WP_CLI::error( "Seed refusé : l'environnement est « {$ali_env} ». Autorisé seulement en local, development ou staging (voir README, WP_ENVIRONMENT_TYPE)." );
}

require_once ABSPATH . 'wp-admin/includes/image.php';

/* ---------- Permalinks: the menus use /category/…/ and /slug/ URLs ---------- */

if ( '' === get_option( 'permalink_structure' ) ) {
	global $wp_rewrite;
	$wp_rewrite->set_permalink_structure( '/%postname%/' );
	flush_rewrite_rules();
	WP_CLI::log( 'Permaliens : /%postname%/' );
}

/* ---------- Categories and tag ---------- */

$ali_categories = array(
	'infos-pratiques' => array( 'Informations', 'Guides, calendrier, démarches et vie de l’association.', '#F6DE95' ),
	'education'       => array( 'Éducation', 'Pédagogie, soutien scolaire et échanges culturels.', '#DCD3F2' ),
	'solidarite'      => array( 'Solidarité', 'Projets solidaires portés par les familles et les élèves.', '#CFDECB' ),
	'accompagnement'  => array( 'Accompagnement des familles', 'Harcèlement, besoins éducatifs particuliers, écoute.', '#F3C9D7' ),
	'evenements'      => array( 'Événements', 'Kermesse, concours ALI-Chef, café d’accueil…', '#F8D5C6' ),
);

$ali_term_ids = array();
foreach ( $ali_categories as $slug => $cat ) {
	$term = get_term_by( 'slug', $slug, 'category' );
	if ( ! $term ) {
		$res  = wp_insert_term( $cat[0], 'category', array( 'slug' => $slug, 'description' => $cat[1] ) );
		$term = get_term( $res['term_id'], 'category' );
		WP_CLI::log( "Catégorie créée : {$cat[0]}" );
	}
	$ali_term_ids[ $slug ] = (int) $term->term_id;
}

// "Infos pratiques" became "Informations" (the design's fifth category); same slug, so posts keep it.
$ali_info = get_term_by( 'slug', 'infos-pratiques', 'category' );
if ( $ali_info && 'Informations' !== $ali_info->name ) {
	wp_update_term( $ali_info->term_id, 'category', array( 'name' => 'Informations', 'description' => $ali_categories['infos-pratiques'][1] ) );
	WP_CLI::log( 'Catégorie renommée : Informations' );
}

if ( ! get_term_by( 'slug', 'projet', 'post_tag' ) ) {
	wp_insert_term( 'Projet', 'post_tag', array( 'slug' => 'projet', 'description' => 'Articles affichés dans « Projets en cours ».' ) );
	WP_CLI::log( 'Étiquette créée : projet' );
}

/* ---------- Home content: the 8 patterns, stored as the content of the "Accueil" page ---------- */

/**
 * Returns the markup of the 8 home patterns, in display order.
 *
 * @return string Block markup.
 */
function ali_seed_home_content() {
	$slugs    = array(
		'ali/home-featured',
		'ali/home-about',
		'ali/home-banner',
		'ali/home-projects',
		'ali/home-areas',
		'ali/home-team',
		'ali/home-news',
		'ali/home-downloads',
	);
	$registry = WP_Block_Patterns_Registry::get_instance();
	$parts    = array();
	foreach ( $slugs as $slug ) {
		$pattern = $registry->get_registered( $slug );
		if ( ! $pattern ) {
			WP_CLI::error( "Pattern introuvable : {$slug}. Le thème « ali » est-il activé ?" );
		}
		$content = isset( $pattern['content'] ) ? $pattern['content'] : '';
		if ( '' === $content && ! empty( $pattern['filePath'] ) ) {
			ob_start();
			include $pattern['filePath'];
			$content = ob_get_clean();
		}
		$parts[] = trim( $content );
	}
	return implode( "\n\n", $parts );
}

/* ---------- Pages (menu targets) ---------- */

$ali_pages = array(
	'accueil'                  => 'Accueil',
	'actualites'               => 'Actualités',
	'qui-sommes-nous'          => 'Qui sommes-nous ?',
	'equipe'                   => 'L’équipe de l’ALI',
	'adherer'                  => 'Rejoindre l’ALI',
	'documents'                => 'Documents à télécharger',
	'activites-extrascolaires' => 'Activités extrascolaires',
	'contact'                  => 'Contact',
	'ce-que-nous-faisons'      => 'Ce que nous faisons',
	'mission-et-vision'        => 'Mission et vision',
	'objectifs-et-bilan'       => 'Objectifs et bilan',
	'scolidaires'              => 'Scolidaires : le projet',
	'scolidaires-education'    => 'Scolidaires : éducation',
	'scolidaires-culture'      => 'Scolidaires : culture',
	'scolidaires-echanges'           => 'Scolidaires : échanges entre familles',
	'scolidaires-soutien'            => 'Scolidaires : soutien scolaire',
	'scolidaires-clubs-conversation' => 'Scolidaires : clubs de conversation',
	'scolidaires-lumni'              => 'Scolidaires : Lumni',
	'scolidaires-centres-culturels'  => 'Scolidaires : centres culturels',
	'scolidaires-clubs-lecture'      => 'Scolidaires : clubs de lecture',
	'scolidaires-tv-radio'           => 'Scolidaires : TV et radio en français',
	'scolidaires-en-famille'         => 'Scolidaires : plans en famille',
	'projets'                  => 'Projets de l’ALI',
	'projet-senegal'           => 'Projet Sénégal',
	'british-council'          => 'British Council',
	'urgences-humanitaires'    => 'Urgences humanitaires',
	'projets-precedents'       => 'Projets précédents',
	'accompagnement'           => 'Accompagnement des familles',
	'fete-des-enfants'         => 'Fête des enfants',
	'bons-plans'               => 'Bons plans',
	'fete-des-terminales'      => 'Fête des Terminales',
	'bourse-aux-livres'        => 'Bourse aux livres',
	'cafe-daccueil'            => 'Café d’accueil',
	'mentions-legales'         => 'Mentions légales',
	'confidentialite'          => 'Politique de confidentialité',
	'cookies'                  => 'Cookies',
);

$ali_page_ids = array();
foreach ( $ali_pages as $slug => $title ) {
	$page = get_page_by_path( $slug );
	if ( ! $page ) {
		$id = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => $title,
				'post_name'    => $slug,
				'post_content' => "<!-- wp:paragraph -->\n<p>Contenu provisoire. Cette page sera rédigée par l’équipe de l’ALI.</p>\n<!-- /wp:paragraph -->",
			)
		);
		WP_CLI::log( "Page créée : {$title}" );
	} else {
		$id = $page->ID;
	}
	$ali_page_ids[ $slug ] = (int) $id;
}

// The home page content = the 8 patterns. Only replace it while it is still the placeholder,
// so that text edited by the volunteers is never overwritten when the seed runs again.
$ali_home      = get_post( $ali_page_ids['accueil'] );
$ali_home_text = trim( wp_strip_all_tags( $ali_home->post_content ) );
if ( '' === $ali_home_text || 0 === strpos( $ali_home_text, 'Contenu provisoire' ) ) {
	wp_update_post(
		array(
			'ID'           => $ali_home->ID,
			'post_content' => ali_seed_home_content(),
		)
	);
	WP_CLI::log( 'Accueil : contenu rempli avec les 8 sections.' );
} else {
	WP_CLI::log( 'Accueil : contenu déjà modifié, conservé tel quel.' );
}

// Pages built from a pattern with the coloured page header. Each one is filled only while it is still
// the placeholder, so anything edited by hand is kept. They use the title-less template.
$ali_pattern_pages = array(
	'qui-sommes-nous'     => array( 'qui-sommes-nous', 'Qui sommes-nous ?' ),
	'ce-que-nous-faisons' => array( 'ce-que-nous-faisons', 'Ce que nous faisons' ),
	'mission-et-vision'   => array( 'mission-et-vision', 'Mission et vision' ),
	'objectifs-et-bilan'  => array( 'objectifs-et-bilan', 'Objectifs et bilan' ),
	'equipe'              => array( 'equipe', 'L’équipe' ),
	'accompagnement'  => array( 'accompagnement', 'Accompagnement' ),
	'contact'         => array( 'contact', 'Contact' ),
	'activites-extrascolaires'  => array( 'activites-extrascolaires', 'Activités extrascolaires' ),
	'british-council'           => array( 'british-council', 'British Council' ),
	'adherer'                   => array( 'adherer', 'Rejoindre l’ALI' ),
	'projets'                   => array( 'projets', 'Projets de l’ALI' ),
	'projet-senegal'            => array( 'projet-senegal', 'Projet Sénégal' ),
	'cafe-daccueil'             => array( 'cafe-daccueil', 'Café d’accueil' ),
	'documents'                 => array( 'documents', 'Documents à télécharger' ),
	'mentions-legales'          => array( 'legal-mentions-legales', 'Mentions légales' ),
	'confidentialite'           => array( 'legal-confidentialite', 'Politique de confidentialité' ),
	'cookies'                   => array( 'legal-cookies', 'Cookies' ),
	'scolidaires'               => array( 'scolidaires-projet', 'Scolidaires : le projet' ),
	'scolidaires-education'     => array( 'scolidaires-education', 'Scolidaires : éducation' ),
	'scolidaires-culture'       => array( 'scolidaires-culture', 'Scolidaires : culture' ),
);
// Activity pages share one layout; their texts come from ali_scolidaires_fiches() (inc/scolidaires.php).
foreach ( array_keys( ali_scolidaires_fiches() ) as $ali_fiche_slug ) {
	$ali_pattern_pages[ $ali_fiche_slug ] = array( 'scolidaires-fiche', $ali_pages[ $ali_fiche_slug ], $ali_fiche_slug );
}
foreach ( $ali_pattern_pages as $ali_slug => $ali_def ) {
	$ali_post = get_post( $ali_page_ids[ $ali_slug ] );
	$ali_text = trim( wp_strip_all_tags( $ali_post->post_content ) );
	if ( '' !== $ali_text && 0 !== strpos( $ali_text, 'Contenu provisoire' ) ) {
		WP_CLI::log( "{$ali_def[1]} : contenu déjà modifié, conservé tel quel." );
		continue;
	}
	// Read the pattern file directly: WordPress caches the pattern list per theme version, so a pattern
	// uploaded after the last cache would not be found in the registry.
	if ( isset( $ali_def[2] ) ) {
		$markup = ali_scolidaires_fiche_markup( $ali_def[2] );
		wp_update_post(
			array(
				'ID'           => $ali_post->ID,
				'post_content' => trim( $markup ),
			)
		);
		update_post_meta( $ali_post->ID, '_wp_page_template', 'page-header' );
		WP_CLI::log( "{$ali_def[1]} : contenu du modèle ajouté (modèle « Page avec en-tête de couleur »)." );
		continue;
	}
	$file = get_theme_file_path( "patterns/{$ali_def[0]}.php" );
	if ( ! is_readable( $file ) ) {
		WP_CLI::warning( "Fichier {$file} introuvable : {$ali_def[1]} n’a pas été modifiée." );
		continue;
	}
	ob_start();
	include $file;
	$markup = ob_get_clean();
	wp_update_post(
		array(
			'ID'           => $ali_post->ID,
			'post_content' => trim( $markup ),
		)
	);
	update_post_meta( $ali_post->ID, '_wp_page_template', 'page-header' );
	WP_CLI::log( "{$ali_def[1]} : contenu du modèle ajouté (modèle « Page avec en-tête de couleur »)." );
}

// Static home page + news page. The home is rendered by templates/front-page.html (header, page content, footer).
update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $ali_page_ids['accueil'] );
update_option( 'page_for_posts', $ali_page_ids['actualites'] );

/* ---------- Cover images (generated, no external files) ---------- */

/**
 * Creates a simple 1200x800 PNG in the category colour and returns its attachment ID.
 *
 * @param string $slug  Post slug, used for the file name.
 * @param string $hex   Background colour.
 * @param string $alt   Alternative text.
 * @return int Attachment ID, or 0 if GD is missing.
 */
function ali_seed_image( $slug, $hex, $alt ) {
	if ( ! function_exists( 'imagecreatetruecolor' ) ) {
		return 0;
	}
	$img = imagecreatetruecolor( 1200, 800 );
	list( $r, $g, $b ) = sscanf( $hex, '#%02x%02x%02x' );
	imagefill( $img, 0, 0, imagecolorallocate( $img, $r, $g, $b ) );
	$petrol  = imagecolorallocatealpha( $img, 31, 42, 68, 100 );
	$white = imagecolorallocatealpha( $img, 255, 255, 255, 60 );
	imagefilledellipse( $img, 900, 260, 520, 520, $white );
	imagefilledellipse( $img, 260, 640, 420, 420, $petrol );
	imagefilledrectangle( $img, 520, 470, 1080, 700, $white );

	ob_start();
	imagepng( $img );
	$data = ob_get_clean();
	imagedestroy( $img );

	$upload = wp_upload_bits( "ali-{$slug}.png", null, $data );
	if ( ! empty( $upload['error'] ) ) {
		WP_CLI::warning( $upload['error'] );
		return 0;
	}
	$att_id = wp_insert_attachment(
		array(
			'post_mime_type' => 'image/png',
			'post_title'     => $alt,
			'post_status'    => 'inherit',
		),
		$upload['file']
	);
	wp_update_attachment_metadata( $att_id, wp_generate_attachment_metadata( $att_id, $upload['file'] ) );
	update_post_meta( $att_id, '_wp_attachment_image_alt', $alt );
	return (int) $att_id;
}

/* ---------- Posts ---------- */

$ali_posts = array(
	array( 'senegal-projet-et-voyage-solidaire', 'Sénégal : projet et voyage solidaire', 'solidarite', true, true, 'Des familles et des élèves du Lycée préparent un voyage solidaire au Sénégal, avec une école partenaire.' ),
	array( 'scolidaires-soutien-scolaire', 'Scolidaires : soutien scolaire et clubs de conversation', 'education', true, false, 'Des parents bénévoles proposent du soutien scolaire et des clubs de conversation en français et en espagnol.' ),
	array( 'british-council-anglais-a-l-ecole', 'British Council : l’anglais à l’école', 'education', true, false, 'Un partenariat pour renforcer l’anglais en primaire et au collège, avec des examens reconnus.' ),
	array( 'actu-groupe-parents-ebep', 'Accompagner les élèves à besoins éducatifs particuliers', 'accompagnement', true, false, 'Un groupe de parents pour informer et accompagner les familles d’élèves à besoins éducatifs particuliers.' ),
	array( 'kermesse-appel-benevoles', 'Kermesse : appel aux bénévoles', 'evenements', false, false, 'La kermesse de fin d’année a besoin de vous : stands, jeux, buvette. Inscrivez-vous auprès de l’équipe.' ),
	array( 'concours-ali-chef', 'Concours ALI-Chef : les inscriptions sont ouvertes', 'evenements', false, false, 'Le concours gastronomique de l’ALI revient. Présentez votre recette en famille.' ),
	array( 'actu-cafe-nouvelles-familles', 'Café d’accueil des nouvelles familles', 'evenements', false, false, 'Un moment convivial pour rencontrer d’autres parents et poser toutes vos questions sur le Lycée.' ),
	array( 'guide-des-familles', 'Le guide des familles du LFM est disponible', 'infos-pratiques', false, false, 'Calendrier, interlocuteurs, démarches : le guide pratique de l’année, en espagnol et en français.' ),
	array( 'harcelement-protocole', 'Harcèlement scolaire : le protocole expliqué', 'accompagnement', false, false, 'Qui contacter, comment signaler, quelles étapes : le protocole du Lycée résumé pour les familles.' ),
	array( 'conseil-etablissement-compte-rendu', 'Conseil d’établissement : compte rendu', 'infos-pratiques', false, false, 'Les points abordés par vos représentants au dernier conseil d’établissement.' ),
);

$ali_sticky = array();
foreach ( $ali_posts as $i => $p ) {
	list( $slug, $title, $cat, $is_project, $is_sticky, $excerpt ) = $p;

	$existing = get_page_by_path( $slug, OBJECT, 'post' );
	if ( $existing ) {
		$id = $existing->ID;
	} else {
		$id = wp_insert_post(
			array(
				'post_type'     => 'post',
				'post_status'   => 'publish',
				'post_title'    => $title,
				'post_name'     => $slug,
				'post_excerpt'  => $excerpt,
				'post_date'     => gmdate( 'Y-m-d H:i:s', time() - DAY_IN_SECONDS * ( 2 * $i + 1 ) ),
				'post_category' => array( $ali_term_ids[ $cat ] ),
				'tags_input'    => $is_project ? array( 'projet' ) : array(),
				'post_content'  => "<!-- wp:paragraph -->\n<p>" . esc_html( $excerpt ) . "</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>Texte provisoire : l’équipe de l’ALI complétera cet article.</p>\n<!-- /wp:paragraph -->",
			)
		);
		WP_CLI::log( "Article créé : {$title}" );

		if ( $is_project ) {
			$att = ali_seed_image( $slug, $ali_categories[ $cat ][2], "Illustration : {$title}" );
			if ( $att ) {
				set_post_thumbnail( $id, $att );
			}
		}
	}
	if ( $is_sticky ) {
		$ali_sticky[] = (int) $id;
	}
}

foreach ( $ali_sticky as $id ) {
	stick_post( $id );
}

WP_CLI::success( 'Données d’exemple prêtes. Accueil : ' . home_url( '/' ) );
