<?php
/**
 * Overlay header: on posts that open with a hero, the header floats over it.
 *
 * Off until it's switched on under Appearance → Praxis → Header, where post
 * types can also be left out. Each post then has an "Overlay header" toggle
 * (post meta, on by default) in the editor's sidebar.
 *
 * There's nothing to configure per header or template: Praxis looks at what
 * the page opens with. A hero is a full-width Cover, or a full-width Group
 * with a background (color, gradient, image or the Inverse section style),
 * found either at the top of the template or, when the template starts with
 * the post content, at the top of the post. No hero, no overlay.
 *
 * The result is a body class (`has-overlay-header` plus `--light` or `--dark`
 * for the header text) that assets/css/theme.css styles. The block editor
 * gets the same detection in src/js/overlay-header.js for its hint.
 *
 * @package Praxis
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const PRAXIS_OVERLAY_META = 'praxis_header_overlay';

/**
 * Returns the post types the overlay can be used on, for the settings page:
 * every public post type except attachments.
 *
 * @return WP_Post_Type[] Keyed by slug.
 */
function praxis_overlay_public_post_types() {
	$types = get_post_types( array( 'public' => true ), 'objects' );
	unset( $types['attachment'] );

	return $types;
}

/**
 * Returns the post types the overlay is switched on for: none when the
 * setting is off, otherwise every public post type not left out on the
 * settings page.
 *
 * @return string[] Post type slugs.
 */
function praxis_overlay_post_types() {
	if ( ! praxis_get_setting( 'headerOverlay' ) ) {
		return array();
	}

	$excluded = (array) praxis_get_setting( 'headerOverlayExcluded' );

	return array_values( array_diff( array_keys( praxis_overlay_public_post_types() ), $excluded ) );
}

/**
 * Registers the per-post toggle for the post types that use the overlay.
 * Runs late on init so post types registered by plugins are included.
 */
function praxis_register_overlay_meta() {
	foreach ( praxis_overlay_post_types() as $post_type ) {
		// The block editor only saves meta through REST for post types that
		// support custom fields.
		add_post_type_support( $post_type, 'custom-fields' );

		register_post_meta(
			$post_type,
			PRAXIS_OVERLAY_META,
			array(
				'type'          => 'boolean',
				'description'   => __( 'Whether the header overlays the hero this post opens with.', 'praxis' ),
				'single'        => true,
				'default'       => true,
				'show_in_rest'  => true,
				'auth_callback' => function ( $allowed, $meta_key, $post_id ) {
					return current_user_can( 'edit_post', $post_id );
				},
			)
		);
	}
}
add_action( 'init', 'praxis_register_overlay_meta', 20 );

/**
 * Converts a palette slug, `var:preset|color|slug` reference or hex value to
 * a hex color.
 *
 * @param string $value Color value from block attributes.
 * @return string|null Hex color, or null when it can't be resolved.
 */
function praxis_overlay_resolve_color( $value ) {
	if ( ! is_string( $value ) || '' === $value ) {
		return null;
	}

	if ( preg_match( '/^#[0-9a-f]{3,8}$/i', $value ) ) {
		return $value;
	}

	if ( 0 === strpos( $value, 'var:preset|color|' ) ) {
		$value = substr( $value, strlen( 'var:preset|color|' ) );
	}

	$palette = wp_get_global_settings( array( 'color', 'palette' ) );
	foreach ( array( 'custom', 'theme', 'default' ) as $origin ) {
		foreach ( isset( $palette[ $origin ] ) ? (array) $palette[ $origin ] : array() as $color ) {
			if ( isset( $color['slug'], $color['color'] ) && $color['slug'] === $value ) {
				return praxis_overlay_resolve_color( $color['color'] );
			}
		}
	}

	return null;
}

/**
 * Whether a hex color is dark enough that white text reads better on it
 * than black (relative luminance below 0.179, where the two contrast ratios
 * cross).
 *
 * @param string $hex Hex color.
 * @return bool
 */
function praxis_overlay_is_dark( $hex ) {
	$hex = ltrim( $hex, '#' );
	if ( 3 === strlen( $hex ) || 4 === strlen( $hex ) ) {
		$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
	}

	$channels = array_map(
		function ( $pair ) {
			$c = hexdec( $pair ) / 255;
			return $c <= 0.03928 ? $c / 12.92 : pow( ( $c + 0.055 ) / 1.055, 2.4 );
		},
		str_split( substr( $hex, 0, 6 ), 2 )
	);

	return ( 0.2126 * $channels[0] + 0.7152 * $channels[1] + 0.0722 * $channels[2] ) < 0.179;
}

/**
 * Returns the section styles (besides Inverse) and the palette color each
 * uses as its background. Kept in step with src/js/overlay-header.js.
 *
 * @return array<string, string> Section style slug => palette slug.
 */
function praxis_overlay_section_backgrounds() {
	return array(
		'section-primary' => 'primary',
		'section-surface' => 'surface',
		'section-tint'    => 'secondary',
	);
}

/**
 * Checks whether a block is a hero the header can overlay, and which text
 * color the header needs on it.
 *
 * @param array $block Parsed block.
 * @return string|null 'dark' (light header text), 'light' (dark header
 *                     text), or null when it isn't a hero.
 */
function praxis_overlay_hero_tone( $block ) {
	$attrs = isset( $block['attrs'] ) ? $block['attrs'] : array();

	if ( ! isset( $attrs['align'] ) || 'full' !== $attrs['align'] ) {
		return null;
	}

	if ( 'core/cover' === $block['blockName'] ) {
		return isset( $attrs['isDark'] ) && false === $attrs['isDark'] ? 'light' : 'dark';
	}

	if ( 'core/group' !== $block['blockName'] ) {
		return null;
	}

	$classes = isset( $attrs['className'] ) ? ' ' . $attrs['className'] . ' ' : '';
	if ( false !== strpos( $classes, ' is-style-section-inverse ' ) ) {
		return 'dark';
	}

	$style      = isset( $attrs['style'] ) ? $attrs['style'] : array();
	$background = null;
	if ( ! empty( $attrs['backgroundColor'] ) ) {
		$background = $attrs['backgroundColor'];
	} elseif ( ! empty( $style['color']['background'] ) ) {
		$background = $style['color']['background'];
	} else {
		// The other section styles, by the palette color they use as background.
		foreach ( praxis_overlay_section_backgrounds() as $section => $color ) {
			if ( false !== strpos( $classes, ' is-style-' . $section . ' ' ) ) {
				$background = $color;
				break;
			}
		}
	}

	$has_image_or_gradient = ! empty( $style['background']['backgroundImage'] ) || ! empty( $attrs['gradient'] ) || ! empty( $style['color']['gradient'] );

	if ( null === $background && ! $has_image_or_gradient ) {
		return null;
	}

	$hex = praxis_overlay_resolve_color( $background );
	if ( $hex ) {
		return praxis_overlay_is_dark( $hex ) ? 'dark' : 'light';
	}

	// An image or gradient: go by the text color the section uses, assuming
	// light text (a dark background) when it doesn't set one.
	$text = ! empty( $attrs['textColor'] ) ? $attrs['textColor'] : ( isset( $style['color']['text'] ) ? $style['color']['text'] : null );
	$hex  = praxis_overlay_resolve_color( $text );

	return $hex && praxis_overlay_is_dark( $hex ) ? 'light' : 'dark';
}

/**
 * Finds what a list of blocks opens with, skipping the header and empty
 * blocks, and looking inside plain groups and pattern references.
 *
 * @param array $blocks Parsed blocks.
 * @param int   $depth  Nesting guard.
 * @return array With 'type': 'hero' (and 'tone'), 'content' (the post
 *               content comes first) or 'none'.
 */
function praxis_overlay_scan( $blocks, $depth = 0 ) {
	$none = array( 'type' => 'none' );

	if ( $depth > 10 ) {
		return $none;
	}

	foreach ( $blocks as $block ) {
		$name = isset( $block['blockName'] ) ? $block['blockName'] : null;
		$html = isset( $block['innerHTML'] ) ? $block['innerHTML'] : '';

		// Whitespace between blocks, and empty paragraphs.
		if ( ( null === $name || 'core/paragraph' === $name ) && '' === trim( wp_strip_all_tags( $html ) ) ) {
			continue;
		}

		if ( null === $name ) {
			return $none;
		}

		if ( 'core/template-part' === $name ) {
			$area = isset( $block['attrs']['area'] ) ? $block['attrs']['area'] : '';
			$slug = isset( $block['attrs']['slug'] ) ? $block['attrs']['slug'] : '';
			if ( 'header' === $area || 0 === strpos( $slug, 'header' ) ) {
				continue;
			}
			return $none;
		}

		if ( 'core/post-content' === $name ) {
			return array( 'type' => 'content' );
		}

		$tone = praxis_overlay_hero_tone( $block );
		if ( $tone ) {
			return array(
				'type' => 'hero',
				'tone' => $tone,
			);
		}

		if ( 'core/pattern' === $name && ! empty( $block['attrs']['slug'] ) ) {
			$pattern = WP_Block_Patterns_Registry::get_instance()->get_registered( $block['attrs']['slug'] );
			return $pattern ? praxis_overlay_scan( parse_blocks( $pattern['content'] ), $depth + 1 ) : $none;
		}

		if ( 'core/block' === $name && ! empty( $block['attrs']['ref'] ) ) {
			$synced = get_post( $block['attrs']['ref'] );
			return $synced ? praxis_overlay_scan( parse_blocks( $synced->post_content ), $depth + 1 ) : $none;
		}

		// A plain wrapper, like the template's <main> group.
		if ( 'core/group' === $name && ! empty( $block['innerBlocks'] ) ) {
			return praxis_overlay_scan( $block['innerBlocks'], $depth + 1 );
		}

		return $none;
	}

	return $none;
}

/**
 * Works out whether the header overlays the current page.
 *
 * @return string|null 'dark' or 'light' (the hero's tone), or null.
 */
function praxis_overlay_current_tone() {
	global $_wp_current_template_content;

	static $tone = false;
	if ( false !== $tone ) {
		return $tone;
	}

	$tone = null;
	$post = is_singular() ? get_queried_object() : null;

	if (
		$post instanceof WP_Post
		&& in_array( $post->post_type, praxis_overlay_post_types(), true )
		&& rest_sanitize_boolean( get_post_meta( $post->ID, PRAXIS_OVERLAY_META, true ) )
		&& is_string( $_wp_current_template_content )
	) {
		$found = praxis_overlay_scan( parse_blocks( $_wp_current_template_content ) );
		if ( 'content' === $found['type'] ) {
			$found = praxis_overlay_scan( parse_blocks( $post->post_content ) );
		}
		$tone = 'hero' === $found['type'] ? $found['tone'] : null;
	}

	/**
	 * Filters whether the header overlays the current page.
	 *
	 * @param string|null  $tone 'dark' (light header text), 'light' (dark
	 *                           header text), or null for a normal header.
	 * @param WP_Post|null $post The post being viewed, if any.
	 */
	$tone = apply_filters( 'praxis_header_overlay', $tone, $post instanceof WP_Post ? $post : null );
	$tone = in_array( $tone, array( 'dark', 'light' ), true ) ? $tone : null;

	return $tone;
}

/**
 * Adds the overlay body classes. Block themes render the template before
 * printing <body>, so the template content is known by now.
 *
 * @param string[] $classes Body classes.
 * @return string[]
 */
function praxis_overlay_body_class( $classes ) {
	$tone = praxis_overlay_current_tone();

	if ( $tone ) {
		$classes[] = 'has-overlay-header';
		$classes[] = 'has-overlay-header--' . $tone;
	}

	return $classes;
}
add_filter( 'body_class', 'praxis_overlay_body_class' );

/**
 * Returns the Scrim setting's choices and how strongly each shades the hero
 * behind the overlay header (1 is the theme's normal scrim).
 *
 * @return array<string, string> Choice => CSS multiplier.
 */
function praxis_overlay_scrim_strengths() {
	return array(
		'none'   => '0',
		'light'  => '0.5',
		'normal' => '1',
		'strong' => '1.6',
	);
}

/**
 * Gives the overlay header its colors from the palette.
 *
 * Header text on a dark hero uses the lighter of Base and Contrast, and on a
 * light hero the darker, so the overlay follows the palette, style
 * variations (Dark swaps them) and colors edited in Styles. Also passes the
 * Scrim setting to assets/css/theme.css.
 *
 * Block themes render the template before wp_head(), so the tone is known
 * by the time styles are enqueued.
 */
function praxis_overlay_inline_style() {
	if ( ! praxis_overlay_current_tone() ) {
		return;
	}

	$base     = praxis_overlay_resolve_color( 'base' );
	$contrast = praxis_overlay_resolve_color( 'contrast' );
	$swap     = $base && $contrast && praxis_overlay_is_dark( $base ) && ! praxis_overlay_is_dark( $contrast );

	$strengths = praxis_overlay_scrim_strengths();
	$scrim     = praxis_get_setting( 'headerScrim' );
	$scrim     = isset( $strengths[ $scrim ] ) ? $strengths[ $scrim ] : $strengths['normal'];

	wp_add_inline_style(
		'praxis-style',
		sprintf(
			'.has-overlay-header{--praxis-header-light:var(--wp--preset--color--%1$s);--praxis-header-dark:var(--wp--preset--color--%2$s);--praxis-header-scrim-strength:%3$s;}',
			$swap ? 'contrast' : 'base',
			$swap ? 'base' : 'contrast',
			$scrim
		)
	);
}
add_action( 'wp_enqueue_scripts', 'praxis_overlay_inline_style', 20 );

/**
 * Returns what each template opens with, for the editor's hint.
 *
 * @return array Keyed by template slug, each a praxis_overlay_scan() result.
 */
function praxis_overlay_template_map() {
	$map = array();

	foreach ( get_block_templates( array(), 'wp_template' ) as $template ) {
		$map[ $template->slug ] = praxis_overlay_scan( parse_blocks( $template->content ) );
	}

	return $map;
}

/**
 * Returns the slug of the template a post uses when none is picked, from the
 * template hierarchy.
 *
 * @param WP_Post $post  The post.
 * @param array   $known Template slugs that exist.
 * @return string
 */
function praxis_overlay_default_template( $post, $known ) {
	if ( 'page' === $post->post_type ) {
		$candidates = array( 'page-' . $post->post_name, 'page-' . $post->ID, 'page' );
		if ( 'page' === get_option( 'show_on_front' ) && (int) get_option( 'page_on_front' ) === $post->ID ) {
			array_unshift( $candidates, 'front-page' );
		}
	} else {
		$candidates = array( 'single-' . $post->post_type . '-' . $post->post_name, 'single-' . $post->post_type, 'single' );
	}
	$candidates[] = 'singular';

	foreach ( $candidates as $slug ) {
		if ( in_array( $slug, $known, true ) ) {
			return $slug;
		}
	}

	return 'index';
}

/**
 * Loads the "Overlay header" panel in the post editor, only for post types
 * that use the overlay.
 */
function praxis_enqueue_overlay_header_panel() {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	$post   = get_post();

	if ( ! $screen || 'post' !== $screen->base || ! $post || ! in_array( $post->post_type, praxis_overlay_post_types(), true ) ) {
		return;
	}

	$asset_file = PRAXIS_DIR . '/build/js/overlay-header.asset.php';
	if ( ! file_exists( $asset_file ) ) {
		return;
	}

	$asset     = require $asset_file;
	$templates = praxis_overlay_template_map();

	wp_enqueue_script( 'praxis-overlay-header', PRAXIS_URI . '/build/js/overlay-header.js', $asset['dependencies'], $asset['version'], true );
	wp_set_script_translations( 'praxis-overlay-header', 'praxis', PRAXIS_DIR . '/languages' );
	wp_add_inline_script(
		'praxis-overlay-header',
		'window.praxisOverlayHeader = ' . wp_json_encode(
			array(
				'metaKey'         => PRAXIS_OVERLAY_META,
				'templates'       => $templates,
				'defaultTemplate' => praxis_overlay_default_template( $post, array_keys( $templates ) ),
			)
		) . ';',
		'before'
	);
}
add_action( 'enqueue_block_editor_assets', 'praxis_enqueue_overlay_header_panel' );
