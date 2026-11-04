<?php
/**
 * Title: Accueil · 6. Qui sommes-nous ?
 * Slug: ali/home-team
 * Categories: ali
 * Description: Photo de l'équipe et lien vers la page Équipe.
 *
 * @package ali
 */

?>
<!-- wp:group {"tagName":"section","align":"full","metadata":{"name":"6. Qui sommes-nous ?"},"templateLock":"contentOnly","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"ali-communaute","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull has-ali-communaute-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50","top":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:image {"aspectRatio":"3/2","scale":"cover","style":{"border":{"radius":"16px"}}} -->
<figure class="wp-block-image has-custom-border"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder.svg' ) ); ?>" alt="<?php esc_attr_e( 'Photo de l’équipe de l’ALI (à remplacer)', 'ali' ); ?>" style="border-radius:16px;aspect-ratio:3/2;object-fit:cover"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Qui sommes-nous ?', 'ali' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Nous sommes des mères et des pères bénévoles. Chacun donne un peu de son temps pour que toutes les familles du Lycée soient informées, écoutées et accompagnées.', 'ali' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/equipe/"><?php esc_html_e( 'Rencontrer l’équipe →', 'ali' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
