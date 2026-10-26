<?php
/**
 * Renders the Callout block (child theme copy).
 *
 * Praxis uses this file instead of its own render.php because it sits at
 * blocks/callout/render.php in the active child theme. It started as a copy
 * of praxis/src/blocks/callout/render.php; the only change is that the type
 * label ("Warning") is shown as a heading line instead of being read out by
 * screen readers only. assets/css/blocks/praxis-callout.css styles it.
 *
 * When updating Praxis, compare the parent's render.php with this one and
 * carry over any fixes.
 *
 * @package Praxis_Child
 *
 * @var array    $attributes Block attributes.
 * @var string   $content    Rendered inner blocks.
 * @var WP_Block $block      Block instance.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// These strings are the parent's, so they reuse its translations.
$praxis_child_callout_labels = array(
	'note'    => __( 'Note', 'praxis' ),
	'tip'     => __( 'Tip', 'praxis' ),
	'warning' => __( 'Warning', 'praxis' ),
	'success' => __( 'Success', 'praxis' ),
);

$praxis_child_callout_type = isset( $attributes['type'], $praxis_child_callout_labels[ $attributes['type'] ] ) ? $attributes['type'] : 'note';

// Callouts saved by Praxis 0.1 hold their own wrapper and a paragraph until
// they're opened in the editor and migrated. Unwrap them so they aren't
// boxed twice.
$praxis_child_callout_content = $content;
if ( empty( $block->inner_blocks ) && preg_match( '#^\s*<div class="wp-block-praxis-callout[^"]*"[^>]*>(.*)</div>\s*$#s', $content, $praxis_child_callout_legacy ) ) {
	$praxis_child_callout_content = $praxis_child_callout_legacy[1];
}

printf(
	'<div %1$s><div class="wp-block-praxis-callout__content"><p class="wp-block-praxis-callout__label">%2$s</p>%3$s</div></div>',
	get_block_wrapper_attributes( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by core.
		array(
			'class' => 'is-type-' . $praxis_child_callout_type,
			'role'  => 'note',
		)
	),
	esc_html( $praxis_child_callout_labels[ $praxis_child_callout_type ] ),
	$praxis_child_callout_content // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Rendered inner blocks.
);
