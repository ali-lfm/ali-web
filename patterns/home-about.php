<?php
/**
 * Title: Accueil · 2. Qu'est-ce que l'ALI ? + vidéo
 * Slug: ali/home-about
 * Categories: ali
 * Description: Présentation courte de l'ALI et vidéo explicative (2 min max., sous-titrée ES / FR).
 *
 * @package ali
 */

?>
<!-- wp:group {"tagName":"section","align":"full","metadata":{"name":"2. Qu’est-ce que l’ALI ?"},"templateLock":"contentOnly","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50","top":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Qu’est-ce que l’ALI ?', 'ali' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Nous sommes l’association indépendante des familles du Lycée. Nous répondons à vos questions, nous écoutons vos propositions, nous les portons là où les décisions se prennent et nous vous informons clairement. Nous ne répondons qu’aux familles.', 'ali' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/qui-sommes-nous/"><?php esc_html_e( 'Découvrir l’ALI →', 'ali' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:video {"className":"ali-video"} -->
<figure class="wp-block-video ali-video"><figcaption class="wp-element-caption"><?php esc_html_e( 'Vidéo de présentation de l’ALI, sous-titrée en espagnol et en français.', 'ali' ); ?></figcaption></figure>
<!-- /wp:video --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
