<?php
/**
 * Title: Accueil · 8. Documents à télécharger
 * Slug: ali/home-downloads
 * Categories: ali
 * Description: Documents utiles en PDF (ES / FR). Pour chaque carte, remplacez le lien du bouton par le PDF de la médiathèque.
 *
 * @package ali
 */

$ali_docs = array(
	array( __( 'Guide des familles du LFM', 'ali' ), 'PDF · ES / FR' ),
	array( __( 'Protocole contre le harcèlement scolaire', 'ali' ), 'PDF · ES / FR' ),
	array( __( 'Guide des besoins éducatifs particuliers (EBEP)', 'ali' ), 'PDF · ES / FR' ),
	array( __( '[Nouveau document : calendrier, dépliant de l’ALI…]', 'ali' ), 'PDF · ES / FR' ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","metadata":{"name":"8. Documents à télécharger"},"templateLock":"contentOnly","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull has-surface-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:group {"align":"wide","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|40"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group alignwide" style="margin-bottom:var(--wp--preset--spacing--40)"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"ali-eyebrow"} -->
<p class="ali-eyebrow"><?php esc_html_e( 'Infos pratiques', 'ali' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Documents à télécharger', 'ali' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Les documents utiles pour les familles, en espagnol et en français.', 'ali' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph -->
<p><a href="/documents/"><?php esc_html_e( 'Tous les documents →', 'ali' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"14rem"}} -->
<div class="wp-block-group alignwide"><?php foreach ( $ali_docs as $ali_doc ) : ?><!-- wp:group {"className":"ali-doc","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}},"border":{"radius":"16px"}},"backgroundColor":"infos-pratiques","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group ali-doc has-infos-pratiques-background-color has-background" style="border-radius:16px;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)"><!-- wp:heading {"level":3,"fontSize":"medium"} -->
<h3 class="wp-block-heading has-medium-font-size"><?php echo esc_html( $ali_doc[0] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php echo esc_html( $ali_doc[1] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"ali-doc__actions"} -->
<div class="wp-block-buttons ali-doc__actions"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="/documents/"><?php esc_html_e( 'Télécharger ↓', 'ali' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<?php endforeach; ?></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
