<?php
/**
 * Ekwa Child Theme functions.
 *
 * @package ekwa-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enqueue parent and child styles.
 */
function ekwa_child_enqueue_styles() {
	wp_enqueue_style(
		'ekwa-parent-style',
		get_template_directory_uri() . '/style.css',
		array(),
		wp_get_theme()->parent()->get( 'Version' )
	);
	wp_enqueue_style(
		'ekwa-child-style',
		get_stylesheet_uri(),
		array( 'ekwa-parent-style' ),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'ekwa_child_enqueue_styles' );

/**
 * Enqueue child theme frontend JS.
 */
function ekwa_child_enqueue_scripts() {
	wp_enqueue_script(
		'ekwa-child-js',
		get_stylesheet_directory_uri() . '/assets/js/ekwa-child.js',
		array(),
		filemtime( get_stylesheet_directory() . '/assets/js/ekwa-child.js' ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'ekwa_child_enqueue_scripts' );

/**
 * Load child theme CSS in the block editor (FSE iframe canvas).
 *
 * This makes mockup classes render with their actual styles inside the editor,
 * so converted blocks display their styled output while editing.
 */
function ekwa_child_editor_styles() {
	add_editor_style( 'style.css' );
}
add_action( 'after_setup_theme', 'ekwa_child_editor_styles' );

/**
 * Load the media importer class.
 */
require_once get_stylesheet_directory() . '/inc/class-ekwa-media-importer.php';

/**
 * Load the child theme settings page (Media Importer).
 */
require_once get_stylesheet_directory() . '/inc/ekwa-child-settings.php';
