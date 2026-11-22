<?php
/**
 * Title: En-tête de page colorée
 * Slug: ali/page-header
 * Categories: ali
 * Description: En-tête des pages intérieures : fil d’Ariane, sur-titre, titre (le mot en gras prend la couleur d’accent), introduction, bouton et photo. La couleur se choisit dans « Styles » du bloc (en-tête · pétrole, violet, vert…).
 * Keywords: en-tête, page, couleur, titre
 * Viewport Width: 1280
 *
 * @package ali
 */

?>
<!-- wp:group {"tagName":"header","align":"full","metadata":{"name":"En-tête de page"},"className":"ali-page-header is-style-ali-hc-petrol","layout":{"type":"constrained"}} -->
<header class="wp-block-group alignfull ali-page-header is-style-ali-hc-petrol"><!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50","top":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"58%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:58%"><!-- wp:paragraph {"className":"ali-page-header__crumbs"} -->
<p class="ali-page-header__crumbs"><?php esc_html_e( 'Accueil › Section › Page', 'ali' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"ali-eyebrow"} -->
<p class="ali-eyebrow"><?php esc_html_e( 'Sur-titre', 'ali' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php esc_html_e( 'Titre de la page', 'ali' ); ?> <strong><?php esc_html_e( 'mot en couleur', 'ali' ); ?></strong></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"ali-page-header__intro"} -->
<p class="ali-page-header__intro"><?php esc_html_e( 'Deux lignes d’introduction : de quoi parle cette page et à qui elle s’adresse.', 'ali' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/adherer/"><?php esc_html_e( 'Nous rejoindre', 'ali' ); ?></a></div>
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
