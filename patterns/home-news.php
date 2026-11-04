<?php
/**
 * Title: Accueil · 7. Dernières actualités
 * Slug: ali/home-news
 * Categories: ali
 * Description: Les trois derniers articles publiés (hors projets et hors projet à la une), avec leur catégorie. Se met à jour tout seul.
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
	$ali_query['taxQuery'] = array( 'exclude' => array( 'post_tag' => array( (int) $ali_projet->term_id ) ) );
}
$ali_query_attrs = wp_json_encode(
	array(
		'queryId'   => 7,
		'query'     => $ali_query,
		'align'     => 'wide',
		'className' => 'ali-cards',
	),
	JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
);
?>
<!-- wp:group {"tagName":"section","align":"full","metadata":{"name":"7. Dernières actualités"},"templateLock":"contentOnly","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:group {"align":"wide","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|40"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group alignwide" style="margin-bottom:var(--wp--preset--spacing--40)"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Dernières actualités', 'ali' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><a href="/actualites/"><?php esc_html_e( 'Toutes les actualités →', 'ali' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:query <?php echo $ali_query_attrs; // phpcs:ignore WordPress.Security.EscapeOutput -- JSON block attributes. ?> -->
<div class="wp-block-query alignwide ali-cards"><!-- wp:post-template {"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"16rem"}} -->
<!-- wp:group {"className":"ali-card","layout":{"type":"default"}} -->
<div class="wp-block-group ali-card"><!-- wp:group {"className":"ali-card__body","layout":{"type":"default"}} -->
<div class="wp-block-group ali-card__body"><!-- wp:post-terms {"term":"category","className":"ali-label"} /-->

<!-- wp:post-title {"level":3,"isLink":true} /-->

<!-- wp:post-date /-->

<!-- wp:post-excerpt {"excerptLength":20} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Aucune actualité pour le moment.', 'ali' ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></section>
<!-- /wp:group -->
