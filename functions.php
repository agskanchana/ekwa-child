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
 * Enqueue the child stylesheet.
 *
 * The parent theme already enqueues its own style.css under the 'ekwa-style'
 * handle (see ekwa_enqueue_styles()), so we only need to load the child's
 * style.css here and declare 'ekwa-style' as a dependency to keep load order.
 *
 * Note: the parent theme can inline this stylesheet instead (Performance →
 * "Inline child theme CSS"); when that option is on it dequeues this handle and
 * prints the CSS inline (see inc/ekwa-inline-child.php). No change is needed here.
 */
/**
 * Enqueue parent and child styles.
 */
function ekwa_child_enqueue_styles() {
	wp_enqueue_style(
		'ekwa-child-style',
		get_stylesheet_uri(),
		array( 'ekwa-style' ),
		'1.5.7' // bump this whenever style.css changes to bust the cache
	);
}
add_action( 'wp_enqueue_scripts', 'ekwa_child_enqueue_styles' ); 

/**
 * Enqueue child theme frontend JS. (May be inlined by the parent theme — see
 * the note on ekwa_child_enqueue_styles().)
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
 * Strip the outer wrapper <div class="entry-content wp-block-post-content ..."> that
 * the core Post Content block renders around the_content().
 */
add_filter( 'render_block', function ( $block_content, $block ) {
	if ( isset( $block['blockName'] ) && 'core/post-content' === $block['blockName'] ) {
		$block_content = preg_replace(
			'#^\s*<div\b[^>]*\bclass="[^"]*\bwp-block-post-content\b[^"]*"[^>]*>(.*)</div>\s*$#s',
			'$1',
			$block_content
		);
	}
	return $block_content;
}, 10, 2 );

/**
 * Load the media importer class.
 */
require_once get_stylesheet_directory() . '/inc/class-ekwa-media-importer.php';

/**
 * Load the child theme settings page (Media Importer).
 */
require_once get_stylesheet_directory() . '/inc/ekwa-child-settings.php';
