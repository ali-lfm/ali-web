<?php
/**
 * Title: Accueil · 5. Ce que nous faisons + pourquoi nous rejoindre
 * Slug: ali/home-areas
 * Categories: ali
 * Description: Les six domaines d'action de l'ALI (un par catégorie, avec sa couleur) puis les avantages pour les familles et l'appel à adhérer.
 *
 * @package ali
 */

$ali_areas = array(
	array( 'ali-communaute', __( 'ALI et communauté', 'ali' ), __( 'La vie de l’association, ses représentants et ses rendez-vous.', 'ali' ) ),
	array( 'infos-pratiques', __( 'Infos pratiques', 'ali' ), __( 'Guides, calendrier et démarches de la vie scolaire.', 'ali' ) ),
	array( 'education', __( 'Éducation', 'ali' ), __( 'Pédagogie, soutien scolaire et échanges culturels.', 'ali' ) ),
	array( 'solidarite', __( 'Solidarité', 'ali' ), __( 'Projets solidaires portés par les familles et les élèves.', 'ali' ) ),
	array( 'accompagnement', __( 'Accompagnement des familles', 'ali' ), __( 'Harcèlement, besoins éducatifs particuliers, écoute.', 'ali' ) ),
	array( 'evenements', __( 'Événements', 'ali' ), __( 'Kermesse, concours ALI-Chef, café d’accueil…', 'ali' ) ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","metadata":{"name":"5. Ce que nous faisons"},"templateLock":"contentOnly","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:heading {"align":"wide"} -->
<h2 class="wp-block-heading alignwide"><?php esc_html_e( 'Ce que nous faisons', 'ali' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"align":"wide","className":"ali-areas","layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"15rem"}} -->
<div class="wp-block-group alignwide ali-areas"><?php foreach ( $ali_areas as $ali_area ) : ?><!-- wp:group {"className":"ali-area","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}},"border":{"radius":"16px"}},"backgroundColor":"<?php echo esc_attr( $ali_area[0] ); ?>","layout":{"type":"default"}} -->
<div class="wp-block-group ali-area has-<?php echo esc_attr( $ali_area[0] ); ?>-background-color has-background" style="border-radius:16px;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><a href="/category/<?php echo esc_attr( $ali_area[0] ); ?>/"><?php echo esc_html( $ali_area[1] ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php echo esc_html( $ali_area[2] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<?php endforeach; ?></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","className":"ali-benefits","style":{"spacing":{"margin":{"top":"var:preset|spacing|50"},"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}},"border":{"radius":"16px","width":"2px","color":"var:preset|color|petrol"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide ali-benefits has-border-color" style="border-color:var(--wp--preset--color--petrol);border-width:2px;border-radius:16px;margin-top:var(--wp--preset--spacing--50);padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50)"><!-- wp:heading {"level":3,"fontSize":"x-large"} -->
<h3 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'Pourquoi rejoindre l’ALI ?', 'ali' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:list {"className":"ali-benefits__list"} -->
<ul class="wp-block-list ali-benefits__list"><!-- wp:list-item -->
<li><?php esc_html_e( 'Une information claire sur la vie scolaire.', 'ali' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'La voix des familles auprès du Lycée.', 'ali' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Un soutien sur les sujets sensibles.', 'ali' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Une communauté, des projets et des événements.', 'ali' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/adherer/"><?php esc_html_e( 'Rejoindre l’ALI →', 'ali' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
