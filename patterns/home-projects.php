<?php
/**
 * Title: Accueil · 4. Projets en cours
 * Slug: ali/home-projects
 * Categories: ali
 * Description: Trois projets portant l'étiquette « projet » (hors projet à la une). L'équipe choisit les projets en ajoutant ou retirant l'étiquette.
 *
 * @package ali
 */

$ali_projet = get_term_by( 'slug', 'projet', 'post_tag' );
$ali_query  = array(
	'perPage'  => 3,
	'pages'    => 0,
	'offset'   => 0,
	'postType' => 'post',
	'order'    => 'desc',
	'orderBy'  => 'date',
	'author'   => '',
	'search'   => '',
	'exclude'  => array(),
	'sticky'   => 'exclude',
	'inherit'  => false,
);
if ( $ali_projet ) {
	$ali_query['taxQuery'] = array( 'include' => array( 'post_tag' => array( (int) $ali_projet->term_id ) ) );
}
$ali_query_attrs = wp_json_encode(
	array(
		'queryId'   => 4,
		'query'     => $ali_query,
		'align'     => 'wide',
		'className' => 'ali-cards',
	),
	JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
);
?>
<!-- wp:group {"tagName":"section","align":"full","metadata":{"name":"4. Projets en cours"},"templateLock":"contentOnly","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull has-surface-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:group {"align":"wide","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|40"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group alignwide" style="margin-bottom:var(--wp--preset--spacing--40)"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Projets en cours', 'ali' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><a href="/tag/projet/"><?php esc_html_e( 'Voir tous les projets →', 'ali' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:query <?php echo $ali_query_attrs; // phpcs:ignore WordPress.Security.EscapeOutput -- JSON block attributes. ?> -->
<div class="wp-block-query alignwide ali-cards"><!-- wp:post-template {"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"16rem"}} -->
<!-- wp:group {"className":"ali-card","layout":{"type":"default"}} -->
<div class="wp-block-group ali-card"><!-- wp:post-featured-image {"aspectRatio":"3/2"} /-->

<!-- wp:group {"className":"ali-card__body","layout":{"type":"default"}} -->
<div class="wp-block-group ali-card__body"><!-- wp:post-terms {"term":"category","className":"ali-label"} /-->

<!-- wp:post-title {"level":3,"isLink":true} /-->

<!-- wp:post-excerpt {"excerptLength":18} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Aucun projet en cours pour le moment.', 'ali' ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></section>
<!-- /wp:group -->
