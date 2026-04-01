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
 * Load the media importer class.
 */
require_once get_stylesheet_directory() . '/inc/class-ekwa-media-importer.php';

/**
 * Load the child theme settings page (Media Importer).
 */
require_once get_stylesheet_directory() . '/inc/ekwa-child-settings.php';
