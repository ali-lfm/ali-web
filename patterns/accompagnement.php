<?php
/**
 * Title: Page · Accompagnement des familles
 * Slug: ali/accompagnement
 * Categories: ali
 * Description: Page « Accompagnement » : en-tête de couleur, accès rapide et quatre sections avec ancre (harcèlement, EBEP, nouvelles familles, bourses). Chaque section indique à qui écrire.
 * Keywords: accompagnement, harcèlement, EBEP, bourses, familles
 * Viewport Width: 1280
 *
 * @package ali
 */

// Anchor, kicker, title, "who to write to" (e-mail; '' shows a placeholder). New families and bursaries use the general address until they get their own, button label, PDF label, its target and the paragraphs.
$ali_sections = array(
	array(
		'harcelement',
		__( 'Harcèlement scolaire', 'ali' ),
		__( 'Si vous pensez que votre enfant subit du harcèlement', 'ali' ),
		'parents.lfmmadrid.acoso@gmail.com',
		__( 'Protocole du LFM (PDF) ↓', 'ali' ),
		'/documents/#protocoles',
		array(
			__( 'Votre enfant traverse une période difficile ? Vous n’êtes pas seul. Nous vous expliquons le protocole du Lycée, à qui vous adresser et comment nous vous accompagnons.', 'ali' ),
			__( 'En France, 15 % des collégiens déclarent s’être sentis harcelés au cours d’une année scolaire.', 'ali' ),
		),
	),
	array(
		'ebep',
		__( 'Besoins éducatifs particuliers · EBEP', 'ali' ),
		__( 'Chaque élève apprend à sa manière', 'ali' ),
		'parents.lfmmadrid.ebep@gmail.com',
		__( 'Guide EBEP (PDF) ↓', 'ali' ),
		'/documents/#ebep',
		array(
			__( 'Nous accompagnons les familles d’élèves à besoins éducatifs particuliers : guide des associations de parents, ressources à Madrid et suivi au Lycée.', 'ali' ),
		),
	),
	array(
		'nouvelles-familles',
		__( 'Nouvelles familles', 'ali' ),
		__( 'Bienvenue au Lycée', 'ali' ),
		'parents.lfmmadrid@gmail.com',
		__( 'Guide des familles (PDF) ↓', 'ali' ),
		'/documents/#guide',
		array(
			__( 'Chaque année, de nouvelles familles rejoignent le Lycée, de la maternelle à la terminale. Nous les accueillons autour d’un café en septembre et, si elles le souhaitent, une famille marraine les accompagne.', 'ali' ),
		),
	),
	array(
		'bourses',
		__( 'Bourses et caisse de solidarité', 'ali' ),
		__( 'Que personne ne reste dehors', 'ali' ),
		'parents.lfmmadrid@gmail.com',
		__( 'Comment la demander (PDF) ↓', 'ali' ),
		'/documents/#pratique',
		array(
			__( 'Nous vous orientons pour demander les bourses du gouvernement français et l’aide de la caisse de solidarité du Lycée. Contact par e-mail, en toute confidentialité.', 'ali' ),
		),
	),
);
?>
<!-- wp:group {"tagName":"header","align":"full","metadata":{"name":"En-tête de page"},"className":"ali-page-header is-style-ali-hc-raspberry","layout":{"type":"constrained"}} -->
<header class="wp-block-group alignfull ali-page-header is-style-ali-hc-raspberry"><!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50","top":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"58%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:58%"><!-- wp:paragraph {"className":"ali-page-header__crumbs"} -->
<p class="ali-page-header__crumbs"><?php esc_html_e( 'Accueil › Accompagnement', 'ali' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"ali-eyebrow"} -->
<p class="ali-eyebrow"><?php esc_html_e( 'Accompagnement des familles', 'ali' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php esc_html_e( 'Nous sommes', 'ali' ); ?> <strong><?php esc_html_e( 'à vos côtés', 'ali' ); ?></strong></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"ali-page-header__intro"} -->
<p class="ali-page-header__intro"><?php esc_html_e( 'Harcèlement scolaire, besoins éducatifs particuliers, accueil des nouvelles familles et bourses. Nous vous écoutons et nous vous orientons.', 'ali' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/contact/"><?php esc_html_e( 'Écrivez-nous', 'ali' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"42%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:42%"><!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"ali-photo-header"} -->
<figure class="wp-block-image size-large ali-photo-header"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder.svg' ) ); ?>" alt="<?php esc_attr_e( 'Photo de la page (à remplacer)', 'ali' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></header>
<!-- /wp:group -->

<!-- wp:group {"tagName":"nav","align":"full","metadata":{"name":"Sur cette page"},"className":"ali-anchors","templateLock":"contentOnly","layout":{"type":"constrained"}} -->
<nav class="wp-block-group alignfull ali-anchors" aria-label="<?php esc_attr_e( 'Sur cette page', 'ali' ); ?>"><!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group alignwide"><!-- wp:paragraph {"className":"ali-eyebrow"} -->
<p class="ali-eyebrow"><?php esc_html_e( 'Sur cette page', 'ali' ); ?></p>
<!-- /wp:paragraph -->
<?php foreach ( $ali_sections as $ali_s ) : ?>

<!-- wp:paragraph {"className":"ali-anchors__link"} -->
<p class="ali-anchors__link"><a href="#<?php echo esc_attr( $ali_s[0] ); ?>"><?php echo esc_html( $ali_s[1] ); ?></a></p>
<!-- /wp:paragraph -->
<?php endforeach; ?></div>
<!-- /wp:group --></nav>
<!-- /wp:group -->
<?php foreach ( $ali_sections as $ali_i => $ali_s ) : ?>

<!-- wp:group {"tagName":"section","anchor":"<?php echo esc_attr( $ali_s[0] ); ?>","align":"full","metadata":{"name":"<?php echo esc_attr( $ali_s[1] ); ?>"},"className":"ali-support","templateLock":"contentOnly","backgroundColor":"<?php echo 0 === $ali_i % 2 ? 'cream' : 'base'; ?>","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<section id="<?php echo esc_attr( $ali_s[0] ); ?>" class="wp-block-group alignfull ali-support has-<?php echo 0 === $ali_i % 2 ? 'cream' : 'base'; ?>-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"60%"} -->
<div class="wp-block-column" style="flex-basis:60%"><!-- wp:paragraph {"className":"ali-eyebrow"} -->
<p class="ali-eyebrow"><?php echo esc_html( $ali_s[1] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading"><?php echo esc_html( $ali_s[2] ); ?></h2>
<!-- /wp:heading -->

<?php foreach ( $ali_s[6] as $ali_p ) : ?>
<!-- wp:paragraph -->
<p><?php echo esc_html( $ali_p ); ?></p>
<!-- /wp:paragraph -->

<?php endforeach; ?></div>
<!-- /wp:column -->

<!-- wp:column {"width":"40%"} -->
<div class="wp-block-column" style="flex-basis:40%"><!-- wp:group {"className":"ali-support__card","backgroundColor":"accompagnement","style":{"border":{"radius":"24px"},"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group ali-support__card has-accompagnement-background-color has-background" style="border-radius:24px;padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50)"><!-- wp:paragraph {"className":"ali-eyebrow"} -->
<p class="ali-eyebrow"><?php esc_html_e( 'À qui écrire', 'ali' ); ?></p>
<!-- /wp:paragraph -->
<?php if ( '' !== $ali_s[3] ) : ?>

<!-- wp:paragraph {"className":"ali-support__mail"} -->
<p class="ali-support__mail"><a href="mailto:<?php echo esc_attr( $ali_s[3] ); ?>"><?php echo esc_html( $ali_s[3] ); ?></a></p>
<!-- /wp:paragraph -->
<?php else : ?>

<!-- wp:paragraph {"className":"ali-support__mail"} -->
<p class="ali-support__mail"><?php esc_html_e( '[adresse e-mail à confirmer]', 'ali' ); ?></p>
<!-- /wp:paragraph -->
<?php endif; ?>

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_attr( $ali_s[5] ); ?>"><?php echo esc_html( $ali_s[4] ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
<?php endforeach; ?>
