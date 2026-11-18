<?php
/**
 * ALI theme setup.
 *
 * Kept deliberately small: the design lives in theme.json, templates and patterns.
 *
 * @package ali
 */

defined( 'ABSPATH' ) || exit;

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
 * Pattern category so the ALI sections are easy to find in the inserter.
 */
function ali_register_pattern_category() {
	register_block_pattern_category(
		'ali',
		array( 'label' => __( 'ALI', 'ali' ) )
	);
}
add_action( 'init', 'ali_register_pattern_category' );
