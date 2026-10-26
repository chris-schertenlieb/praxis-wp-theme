<?php
/**
 * Example block overrides in PHP.
 *
 * Each function below is one self-contained example. The child's functions.php
 * loads this file once it's copied to inc/overrides.php. Keep the examples
 * you want and delete the rest. README.md explains every mechanism.
 *
 * @package Praxis_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Adds a "Polaroid" style to the Image block.
 *
 * Its CSS is assets/css/blocks/core-image.css. Praxis loads any
 * core-<block>.css or praxis-<block>.css in the child's assets/css/blocks/
 * only on pages that use that block. For a stylesheet somewhere else, load it
 * the same way with core's wp_enqueue_block_style():
 *
 *     wp_enqueue_block_style(
 *         'core/image',
 *         array(
 *             'handle' => 'praxis-child-image',
 *             'src'    => get_stylesheet_directory_uri() . '/css/image.css',
 *             'path'   => get_stylesheet_directory() . '/css/image.css',
 *         )
 *     );
 *
 * Block styles that theme.json can express are simpler as a JSON file in
 * styles/blocks/ (see styles/blocks/button-soft.json).
 */
function praxis_child_register_block_styles() {
	register_block_style(
		'core/image',
		array(
			'name'  => 'praxis-child-polaroid',
			'label' => __( 'Polaroid', 'praxis-child' ),
		)
	);
}
add_action( 'init', 'praxis_child_register_block_styles' );

/**
 * Changes the Callout's block.json before it's registered.
 *
 * Here: only wide alignment (no full width), and an extra search keyword.
 * The editor picks this up too. Changing an attribute's default also changes
 * existing callouts that never set it, so prefer adding attributes over
 * changing them.
 *
 * @param array  $metadata Block metadata.
 * @param string $name     Block name.
 * @return array
 */
function praxis_child_callout_metadata( $metadata, $name ) {
	if ( 'praxis/callout' !== $name ) {
		return $metadata;
	}

	$metadata['supports']['align'] = array( 'wide' );
	$metadata['keywords'][]        = 'info';

	return $metadata;
}
add_filter( 'praxis_block_metadata', 'praxis_child_callout_metadata', 10, 2 );

/**
 * Tweaks the Callout's rendered HTML.
 *
 * For small changes this is lighter than copying render.php. Here: a
 * data-callout-type attribute for scripts or analytics to hook into.
 *
 * @param string $html  Rendered block.
 * @param array  $block Parsed block.
 * @return string
 */
function praxis_child_callout_markup( $html, $block ) {
	$tags = new WP_HTML_Tag_Processor( $html );

	if ( $tags->next_tag() ) {
		$type = isset( $block['attrs']['type'] ) ? $block['attrs']['type'] : 'note';
		$tags->set_attribute( 'data-callout-type', $type );
	}

	return $tags->get_updated_html();
}
add_filter( 'render_block_praxis/callout', 'praxis_child_callout_markup', 10, 2 );

/**
 * Loads assets/js/editor.js in the block editor.
 *
 * It changes how blocks look in the inserter with the JS
 * blocks.registerBlockType filter. Plain JavaScript, so there's no build step.
 */
function praxis_child_enqueue_editor_script() {
	$file = get_stylesheet_directory() . '/assets/js/editor.js';

	wp_enqueue_script(
		'praxis-child-editor',
		get_stylesheet_directory_uri() . '/assets/js/editor.js',
		array( 'wp-blocks', 'wp-hooks', 'wp-i18n' ),
		(string) filemtime( $file ),
		true
	);
	wp_set_script_translations( 'praxis-child-editor', 'praxis-child', get_stylesheet_directory() . '/languages' );
}
add_action( 'enqueue_block_editor_assets', 'praxis_child_enqueue_editor_script' );
