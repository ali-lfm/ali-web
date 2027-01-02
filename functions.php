<?php
/**
 * ALI theme setup.
 *
 * Kept deliberately small: the design lives in theme.json, templates and patterns.
 *
 * @package ali
 */

defined( 'ABSPATH' ) || exit;

require_once get_theme_file_path( 'inc/sections.php' );
require_once get_theme_file_path( 'inc/scolidaires.php' );
require_once get_theme_file_path( 'inc/legal.php' );
require_once get_theme_file_path( 'inc/render.php' );

/**
 * Load style.css in the editor so volunteers see the same thing as visitors.
 */
function ali_setup() {
	add_theme_support( 'editor-styles' );
	add_editor_style( 'style.css' );
}
add_action( 'after_setup_theme', 'ali_setup' );

/**
 * Block themes do not load style.css on the front end by themselves.
 */
function ali_enqueue_styles() {
	wp_enqueue_style(
		'ali-style',
		get_stylesheet_uri(),
		array(),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'ali_enqueue_styles' );

/**
 * Tiny scripts (no library): the map loads only when the visitor presses the button, and the
 * FR | ES switch in the header drives the GTranslate plugin.
 */
function ali_enqueue_scripts() {
	wp_enqueue_script(
		'ali-map',
		get_theme_file_uri( 'assets/js/map.js' ),
		array(),
		wp_get_theme()->get( 'Version' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
	wp_enqueue_script(
		'ali-lang',
		get_theme_file_uri( 'assets/js/lang.js' ),
		array(),
		wp_get_theme()->get( 'Version' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'ali_enqueue_scripts' );

/**
 * Pattern category so the ALI sections are easy to find in the inserter.
 */
function ali_register_pattern_category() {
	register_block_pattern_category(
		'ali',
		array( 'label' => __( 'ALI', 'ali' ) )
	);
}
add_action( 'init', 'ali_register_pattern_category' );

/**
 * Colour combinations of the page header (design kit, cabeceras.css).
 * The block style "En-tête · …" on the header group picks one; the colours live in style.css.
 */
function ali_register_header_styles() {
	$styles = array(
		'ali-hc-petrol'    => __( 'En-tête · Pétrole', 'ali' ),
		'ali-hc-violet'    => __( 'En-tête · Violet', 'ali' ),
		'ali-hc-green'     => __( 'En-tête · Vert', 'ali' ),
		'ali-hc-raspberry' => __( 'En-tête · Framboise', 'ali' ),
		'ali-hc-orange'    => __( 'En-tête · Orange', 'ali' ),
		'ali-hc-mustard'   => __( 'En-tête · Moutarde', 'ali' ),
		'ali-hc-lavender'  => __( 'En-tête · Lavande', 'ali' ),
		'ali-hc-yellow'    => __( 'En-tête · Jaune clair', 'ali' ),
	);
	foreach ( $styles as $name => $label ) {
		register_block_style(
			'core/group',
			array(
				'name'  => $name,
				'label' => $label,
			)
		);
	}
}
add_action( 'init', 'ali_register_header_styles' );

/**
 * On the home page, people who cannot edit the theme (editors, volunteers) can change
 * text, images and links but cannot add, move or delete the sections.
 * Administrators are not restricted.
 *
 * @param array                   $settings Block editor settings.
 * @param WP_Block_Editor_Context $context  Editor context.
 * @return array
 */
function ali_lock_home_sections( $settings, $context ) {
	if (
		! empty( $context->post )
		&& 'page' === $context->post->post_type
		&& (int) get_option( 'page_on_front' ) === (int) $context->post->ID
		&& ! current_user_can( 'edit_theme_options' )
	) {
		$settings['templateLock'] = 'contentOnly';
	}
	return $settings;
}
add_filter( 'block_editor_settings_all', 'ali_lock_home_sections', 10, 2 );

// Retoques al mostrar el contenido (ver inc/render.php).
add_filter( 'render_block_core/paragraph', 'ali_link_crumbs' );
add_filter( 'render_block', 'ali_french_spaces' );
add_filter( 'render_block_core/image', 'ali_fix_placeholder_images' );
add_action( 'wp_head', 'ali_meta_description', 1 );

// WordPress loads a script and styles for old-browser emojis; modern browsers do not need them.
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
remove_action( 'admin_print_styles', 'print_emoji_styles' );

/**
 * Remitente del correo de WordPress. IONOS rechaza la dirección por defecto
 * (wordpress@ + dominio del sitio) y sin esto no llega «Mot de passe oublié».
 */
function ali_mail_from( $from ) {
	return 0 === strpos( $from, 'wordpress@' ) ? 'no-reply@scolidaires.org' : $from;
}
add_filter( 'wp_mail_from', 'ali_mail_from' );

function ali_mail_from_name( $name ) {
	return 'WordPress' === $name ? 'ALI' : $name;
}
add_filter( 'wp_mail_from_name', 'ali_mail_from_name' );

// Menu and footer links to draft pages are not shown (inc/render.php).
add_filter( 'render_block_core/navigation-link', 'ali_hide_draft_links', 10, 2 );
add_filter( 'render_block_core/list-item', 'ali_hide_draft_links', 10, 2 );
