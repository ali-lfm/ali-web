<?php
/**
 * Title: Page · Contact
 * Slug: ali/contact
 * Categories: ali
 * Description: Page « Contact » : en-tête de couleur, adresses par thème, emplacement du formulaire Google, groupes WhatsApp (QR) et accès au Lycée.
 * Keywords: contact, formulaire, WhatsApp, adresse
 * Viewport Width: 1280
 *
 * @package ali
 */

// Topic and e-mail ('' = to be confirmed).
$ali_mails = array(
	array( __( 'Général', 'ali' ), 'parents.lfmmadrid@gmail.com' ),
	array( __( 'Harcèlement scolaire', 'ali' ), 'parents.lfmmadrid.acoso@gmail.com' ),
	array( __( 'Besoins éducatifs particuliers · EBEP', 'ali' ), 'parents.lfmmadrid.ebep@gmail.com' ),
	array( __( 'Scolidaires', 'ali' ), 'scolidaires@alilfmadrid.com' ),
);

// WhatsApp groups (one QR image each, replaced by the volunteers).
$ali_groups = array(
	__( 'Familles LFM', 'ali' ),
	__( 'Maternelle · Élémentaire', 'ali' ),
	__( 'Collège · Lycée', 'ali' ),
	__( 'Cantine', 'ali' ),
);
?>
<!-- wp:group {"tagName":"header","align":"full","metadata":{"name":"En-tête de page"},"className":"ali-page-header is-style-ali-hc-petrol","layout":{"type":"constrained"}} -->
<header class="wp-block-group alignfull ali-page-header is-style-ali-hc-petrol"><!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50","top":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"58%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:58%"><!-- wp:paragraph {"className":"ali-page-header__crumbs"} -->
<p class="ali-page-header__crumbs"><?php esc_html_e( 'Accueil › Contact', 'ali' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"ali-eyebrow"} -->
<p class="ali-eyebrow"><?php esc_html_e( 'Contact', 'ali' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php esc_html_e( 'Écrivez-nous,', 'ali' ); ?> <strong><?php esc_html_e( 'on vous lit', 'ali' ); ?></strong></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"ali-page-header__intro"} -->
<p class="ali-page-header__intro"><?php esc_html_e( '[Une ligne : qui répond, sous quel délai, et qu’on peut écrire en français ou en espagnol.]', 'ali' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"42%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:42%"><!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"ali-photo-header"} -->
<figure class="wp-block-image size-large ali-photo-header"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder.svg' ) ); ?>" alt="<?php esc_attr_e( 'Photo de l’équipe ou du Lycée (à remplacer)', 'ali' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></header>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","anchor":"ecrire","align":"full","metadata":{"name":"Écrire à l’ALI"},"className":"ali-contact","backgroundColor":"cream","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<section id="ecrire" class="wp-block-group alignfull ali-contact has-cream-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"45%","templateLock":"contentOnly"} -->
<div class="wp-block-column" style="flex-basis:45%"><!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Courriels par thème', 'ali' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Chaque thème arrive chez la personne qui s’en occupe.', 'ali' ); ?></p>
<!-- /wp:paragraph -->
<?php foreach ( $ali_mails as $ali_m ) : ?>

<!-- wp:group {"className":"ali-contact__mail","backgroundColor":"surface","style":{"border":{"radius":"16px"},"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"margin":{"top":"var:preset|spacing|30"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group ali-contact__mail has-surface-background-color has-background" style="border-radius:16px;margin-top:var(--wp--preset--spacing--30);padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)"><!-- wp:paragraph {"className":"ali-eyebrow"} -->
<p class="ali-eyebrow"><?php echo esc_html( $ali_m[0] ); ?></p>
<!-- /wp:paragraph -->
<?php if ( '' !== $ali_m[1] ) : ?>

<!-- wp:paragraph {"className":"ali-support__mail"} -->
<p class="ali-support__mail"><a href="mailto:<?php echo esc_attr( $ali_m[1] ); ?>"><?php echo esc_html( $ali_m[1] ); ?></a></p>
<!-- /wp:paragraph -->
<?php else : ?>

<!-- wp:paragraph {"className":"ali-support__mail"} -->
<p class="ali-support__mail"><?php esc_html_e( '[adresse e-mail à confirmer]', 'ali' ); ?></p>
<!-- /wp:paragraph -->
<?php endif; ?></div>
<!-- /wp:group -->
<?php endforeach; ?></div>
<!-- /wp:column -->

<!-- wp:column {"width":"55%"} -->
<div class="wp-block-column" style="flex-basis:55%"><!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Envoyez-nous un message', 'ali' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"ali-contact__form-placeholder"} -->
<p class="ali-contact__form-placeholder"><?php esc_html_e( '[Formulaire Google à intégrer ici : nom, courriel, sujet, message et acceptation de la politique de confidentialité.]', 'ali' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"ali-contact__join","templateLock":"contentOnly","style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group ali-contact__join" style="margin-top:var(--wp--preset--spacing--50)"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Vous voulez nous rejoindre ?', 'ali' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'L’ALI n’a ni adhérents ni cotisation : elle représente toutes les familles du Lycée. Vous pouvez nous aider comme bénévole, ou simplement en participant à nos activités.', 'ali' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/adherer/"><?php esc_html_e( 'Nous rejoindre', 'ali' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","anchor":"whatsapp","align":"full","metadata":{"name":"Groupes WhatsApp"},"className":"ali-contact","templateLock":"contentOnly","backgroundColor":"base","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<section id="whatsapp" class="wp-block-group alignfull ali-contact has-base-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:heading {"level":2,"align":"wide"} -->
<h2 class="wp-block-heading alignwide"><?php esc_html_e( 'Groupes WhatsApp', 'ali' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"wide"} -->
<p class="alignwide"><?php esc_html_e( 'Scannez le code de votre niveau, ou touchez-le depuis votre mobile.', 'ali' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"align":"wide","className":"ali-qr-grid","layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"9rem"}} -->
<div class="wp-block-group alignwide ali-qr-grid"><?php foreach ( $ali_groups as $ali_g ) : ?><!-- wp:group {"className":"ali-qr","layout":{"type":"constrained"}} -->
<div class="wp-block-group ali-qr"><!-- wp:image {"sizeSlug":"medium","linkDestination":"none"} -->
<figure class="wp-block-image size-medium"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder.svg' ) ); ?>" alt="<?php echo esc_attr( sprintf( /* translators: %s: group name. */ __( 'Code QR du groupe WhatsApp « %s » (à remplacer)', 'ali' ), $ali_g ) ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"align":"center","style":{"typography":{"fontWeight":"800"}}} -->
<p class="has-text-align-center" style="font-weight:800"><?php echo esc_html( $ali_g ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<?php endforeach; ?></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","anchor":"acces","align":"full","metadata":{"name":"Où nous trouver"},"className":"ali-contact","backgroundColor":"cream","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<section id="acces" class="wp-block-group alignfull ali-contact has-cream-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:paragraph {"align":"wide","className":"ali-eyebrow"} -->
<p class="alignwide ali-eyebrow"><?php esc_html_e( 'Où nous trouver', 'ali' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":2,"align":"wide"} -->
<h2 class="wp-block-heading alignwide"><?php esc_html_e( 'Au Lycée, avec les familles', 'ali' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"wide"} -->
<p class="alignwide"><?php esc_html_e( 'Plaza del Liceo 1, 28043 Madrid', 'ali' ); ?><br><?php esc_html_e( 'Conde de Orgaz et La Moraleja', 'ali' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"align":"wide"} -->
<p class="alignwide"><?php esc_html_e( '[Une ligne : où et quand on peut parler à l’ALI en personne.]', 'ali' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:html -->
<div class="alignwide ali-map" data-ali-map="https://www.google.com/maps?q=Lyc%C3%A9e+fran%C3%A7ais+de+Madrid&amp;output=embed" data-ali-map-title="<?php esc_attr_e( 'Plan : Lycée français de Madrid', 'ali' ); ?>"><div class="ali-map__ask"><p><?php esc_html_e( 'La carte est fournie par Google. Elle ne se charge que si vous le demandez.', 'ali' ); ?></p><button type="button" class="wp-element-button" data-ali-map-load><?php esc_html_e( 'Afficher la carte', 'ali' ); ?></button><p class="ali-map__note"><a href="/confidentialite/"><?php esc_html_e( 'Politique de confidentialité', 'ali' ); ?></a></p></div></div>
<!-- /wp:html -->

<!-- wp:buttons {"align":"wide"} -->
<div class="wp-block-buttons alignwide"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="https://www.google.com/maps/search/?api=1&amp;query=Lyc%C3%A9e+fran%C3%A7ais+de+Madrid"><?php esc_html_e( 'Ouvrir dans Google Maps', 'ali' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></section>
<!-- /wp:group -->
