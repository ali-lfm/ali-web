<?php
/**
 * Legal pages: mentions légales, politique de confidentialité and cookies.
 *
 * Draft texts. The association data that is still unknown stays as "[à compléter]". The texts need a
 * read-through by someone at the ALI (or an adviser who knows GDPR / LSSI) before going live.
 *
 * @package ali
 */

/**
 * Association data shown in the legal pages. One place to complete.
 *
 * @return array<string,string>
 */
function ali_legal_data() {
	return array(
		'name'     => __( 'Association des parents de la Liste Indépendante du Lycée Madrid', 'ali' ),
		'short'    => __( 'ALI', 'ali' ),
		'nif'      => 'G86044658',
		'address'  => __( 'Plaza Liceo 1, 28043 Madrid (Madrid), Espagne', 'ali' ),
		'email'    => 'parents@alilfmadrid.com',
		'domain'   => 'alilfmadrid.com',
		'register' => __( '[À compléter : numéro d’inscription au Registre des associations]', 'ali' ),
		'director' => __( '[À compléter : nom de la personne responsable de la publication]', 'ali' ),
		'host'     => __( '[À compléter : IONOS, raison sociale et adresse de l’hébergeur]', 'ali' ),
		'keep'     => __( '[À compléter : durée de conservation]', 'ali' ),
	);
}

/**
 * Block markup of a level-2 heading.
 *
 * @param string $text Heading text.
 * @return string
 */
function ali_legal_heading( $text ) {
	return '<!-- wp:heading {"level":2,"align":"wide","fontSize":"x-large"} -->' . "\n" . '<h2 class="wp-block-heading alignwide has-x-large-font-size">' . esc_html( $text ) . "</h2>\n<!-- /wp:heading -->\n\n";
}

/**
 * Block markup of a bullet list.
 *
 * @param string[] $items List items (plain text).
 * @return string
 */
function ali_legal_list( $items ) {
	$out = '<!-- wp:list {"align":"wide"} -->' . "\n" . '<ul class="wp-block-list alignwide">';
	foreach ( $items as $item ) {
		$out .= "<!-- wp:list-item -->\n<li>" . esc_html( $item ) . "</li>\n<!-- /wp:list-item -->";
	}
	return $out . "</ul>\n<!-- /wp:list -->\n\n";
}

/**
 * Turns a list of blocks into markup. A string is a paragraph; ['h' => …] a heading; ['ul' => […]] a list.
 *
 * @param array $blocks Content description.
 * @return string
 */
function ali_legal_blocks( $blocks ) {
	$out = '';
	foreach ( $blocks as $block ) {
		if ( is_array( $block ) && isset( $block['h'] ) ) {
			$out .= ali_legal_heading( $block['h'] );
		} elseif ( is_array( $block ) && isset( $block['ul'] ) ) {
			$out .= ali_legal_list( $block['ul'] );
		} else {
			$out .= ali_text( $block );
		}
	}
	return $out;
}

/**
 * Whole page: coloured header + the text.
 *
 * @param string $kind One of 'mentions', 'privacy', 'cookies'.
 * @return string Block markup.
 */
function ali_legal_page_markup( $kind ) {
	$d = ali_legal_data();

	if ( 'mentions' === $kind ) {
		$head   = array(
			'crumbs'  => __( 'Accueil › Mentions légales', 'ali' ),
			'eyebrow' => __( 'Informations légales', 'ali' ),
			'title'   => __( 'Mentions', 'ali' ),
			'accent'  => __( 'légales', 'ali' ),
			'intro'   => __( 'Qui édite ce site et à quelles conditions vous pouvez l’utiliser.', 'ali' ),
		);
		$blocks = array(
			array( 'h' => __( 'Éditeur du site', 'ali' ) ),
			array(
				'ul' => array(
					/* translators: %s: legal name. */
					sprintf( __( 'Raison sociale : %s', 'ali' ), $d['name'] ),
					/* translators: %s: tax id. */
					sprintf( __( 'NIF : %s', 'ali' ), $d['nif'] ),
					/* translators: %s: address. */
					sprintf( __( 'Siège social : %s', 'ali' ), $d['address'] ),
					/* translators: %s: register data. */
					sprintf( __( 'Registre des associations : %s', 'ali' ), $d['register'] ),
					/* translators: %s: email. */
					sprintf( __( 'Contact : %s', 'ali' ), $d['email'] ),
					/* translators: %s: domain. */
					sprintf( __( 'Nom de domaine : %s', 'ali' ), $d['domain'] ),
					/* translators: %s: name. */
					sprintf( __( 'Responsable de la publication : %s', 'ali' ), $d['director'] ),
				),
			),
			array( 'h' => __( 'Hébergement', 'ali' ) ),
			/* translators: %s: host data. */
			sprintf( __( 'Le site est hébergé par : %s', 'ali' ), $d['host'] ),
			array( 'h' => __( 'Propriété intellectuelle', 'ali' ) ),
			__( 'Les textes, images et documents publiés sur ce site appartiennent à l’ALI ou à leurs auteurs, qui ont autorisé leur publication. Toute reproduction en dehors d’un usage personnel ou associatif nécessite l’accord de l’ALI. Les marques et logos du Lycée Français de Madrid et des organismes cités appartiennent à leurs titulaires.', 'ali' ),
			array( 'h' => __( 'Traduction automatique', 'ali' ) ),
			__( 'Le site est rédigé en français. La version en espagnol est une traduction automatique fournie à titre indicatif : en cas de doute, la version française fait foi.', 'ali' ),
			array( 'h' => __( 'Responsabilité et liens externes', 'ali' ) ),
			__( 'L’ALI s’efforce de publier des informations exactes et à jour, mais ne garantit pas l’absence d’erreurs. Le site contient des liens vers des sites tiers (Lycée, Google, réseaux sociaux…) dont l’ALI n’est pas responsable.', 'ali' ),
			array( 'h' => __( 'Droit applicable', 'ali' ) ),
			__( 'Ce site est soumis au droit espagnol, notamment à la loi 34/2002 sur les services de la société de l’information (LSSI-CE).', 'ali' ),
		);
	} elseif ( 'privacy' === $kind ) {
		$head   = array(
			'crumbs'  => __( 'Accueil › Politique de confidentialité', 'ali' ),
			'eyebrow' => __( 'Vos données', 'ali' ),
			'title'   => __( 'Politique de', 'ali' ),
			'accent'  => __( 'confidentialité', 'ali' ),
			'intro'   => __( 'Quelles données nous recueillons, pourquoi, et comment exercer vos droits.', 'ali' ),
		);
		$blocks = array(
			array( 'h' => __( 'Responsable du traitement', 'ali' ) ),
			/* translators: 1: legal name, 2: tax id, 3: address, 4: email. */
			sprintf( __( '%1$s (NIF %2$s), %3$s. Contact pour toute question sur vos données : %4$s.', 'ali' ), $d['name'], $d['nif'], $d['address'], $d['email'] ),
			array( 'h' => __( 'Données recueillies et finalités', 'ali' ) ),
			array(
				'ul' => array(
					__( 'Formulaire de contact : nom, adresse e-mail et message, pour répondre à votre demande.', 'ali' ),
					__( 'Formulaire d’adhésion ou d’inscription : les données demandées dans le formulaire, pour gérer votre adhésion ou votre participation à une activité.', 'ali' ),
					__( 'Lettre d’information : adresse e-mail, pour vous envoyer les nouvelles de l’ALI si vous vous y abonnez.', 'ali' ),
				),
			),
			__( 'Le site lui-même n’a pas de compte utilisateur, n’enregistre pas de commentaires et ne recueille pas de données à votre insu. Il ne s’adresse pas aux enfants : les formulaires sont destinés aux parents ou représentants légaux.', 'ali' ),
			array( 'h' => __( 'Base légale', 'ali' ) ),
			__( 'Votre consentement, que vous donnez en envoyant un formulaire ou en vous abonnant, et, pour les membres, l’exécution de la relation entre l’association et ses adhérents.', 'ali' ),
			array( 'h' => __( 'Destinataires', 'ali' ) ),
			__( 'Les données ne sont accessibles qu’aux personnes de l’ALI qui en ont besoin. Elles sont traitées pour notre compte par des prestataires : Google (formulaires et courrier de l’association) et Brevo (lettre d’information). Nous ne vendons ni ne cédons vos données.', 'ali' ),
			array( 'h' => __( 'Durée de conservation', 'ali' ) ),
			$d['keep'],
			array( 'h' => __( 'Vos droits', 'ali' ) ),
			__( 'Vous pouvez demander l’accès, la rectification, la suppression, la limitation ou la portabilité de vos données, et vous opposer à leur traitement, en écrivant à l’adresse de contact ci-dessus. Vous pouvez aussi retirer votre consentement à tout moment, et déposer une réclamation auprès de l’Agence espagnole de protection des données (www.aepd.es).', 'ali' ),
			array( 'h' => __( 'Cookies et services tiers', 'ali' ) ),
			__( 'Voir la page « Cookies » pour le détail de ce qui se charge, et quand.', 'ali' ),
		);
	} else {
		$head   = array(
			'crumbs'  => __( 'Accueil › Cookies', 'ali' ),
			'eyebrow' => __( 'Cookies', 'ali' ),
			'title'   => '',
			'accent'  => __( 'Cookies', 'ali' ),
			'intro'   => __( 'Par défaut, rien. Certaines fonctions font appel à Google, uniquement quand vous les demandez.', 'ali' ),
		);
		$blocks = array(
			array( 'h' => __( 'Au chargement d’une page', 'ali' ) ),
			__( 'Quand vous ouvrez une page en français, le site ne dépose aucun cookie, n’enregistre rien dans votre navigateur et ne se connecte à aucun service extérieur. Les polices sont hébergées sur le site lui-même.', 'ali' ),
			array( 'h' => __( 'Ce qui se charge quand vous le demandez', 'ali' ) ),
			array(
				'ul' => array(
					__( 'Traduction en espagnol (Google Translate, via l’extension GTranslate) : en cliquant sur « ES », le texte de la page est envoyé aux serveurs de Google pour être traduit. Votre choix de langue est mémorisé dans le stockage local de votre navigateur (pas de cookie), pour ne pas avoir à le refaire à chaque page. En cliquant sur « FR », vous revenez au français et ce choix est effacé.', 'ali' ),
					__( 'Carte (Google Maps) sur la page Contact : elle ne se charge que si vous cliquez sur « Afficher la carte ».', 'ali' ),
					__( 'Formulaires (Google Forms) : ils sont affichés par Google lorsque vous ouvrez la page qui les contient.', 'ali' ),
				),
			),
			array( 'h' => __( 'Réseaux sociaux et lettre d’information', 'ali' ) ),
			__( 'Les icônes du pied de page sont de simples liens vers Instagram, WhatsApp, YouTube et la lettre d’information : ils ne déposent rien tant que vous ne cliquez pas.', 'ali' ),
			array( 'h' => __( 'Gérer vos données de navigation', 'ali' ) ),
			__( 'Le site ne dépose aucun cookie. Vous pouvez à tout moment effacer les données du site depuis les réglages de votre navigateur : les fonctions ci-dessus continueront de fonctionner, mais la langue choisie ne sera pas conservée.', 'ali' ),
			array( 'h' => __( 'Contact', 'ali' ) ),
			/* translators: %s: email. */
			sprintf( __( 'Pour toute question : %s.', 'ali' ), $d['email'] ),
		);
	}

	$head['style'] = 'petrol';
	$page          = ali_page_header_markup( $head );
	$inner         = ali_legal_blocks( $blocks );
	return $page . ali_section( $head['eyebrow'], 'base', $inner, '', 'ali-legal' );
}
