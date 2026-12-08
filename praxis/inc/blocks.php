<?php
/**
 * Custom block registration.
 *
 * Blocks are authored in src/blocks/ and compiled to build/blocks/ by
 * `npm run build`, which also generates build/blocks/blocks-manifest.php.
 *
 * @package Praxis
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers every block found in the compiled blocks manifest.
 */
function praxis_register_blocks() {
	$build_dir = PRAXIS_DIR . '/build/blocks';
	$manifest  = $build_dir . '/blocks-manifest.php';

	if ( ! file_exists( $manifest ) ) {
		return;
	}

	wp_register_block_types_from_metadata_collection( $build_dir, $manifest );

	// Core only looks for block script translations in wp-content/languages.
	// Also look in the theme's own languages/ folder (see `composer make-pot`).
	foreach ( WP_Block_Type_Registry::get_instance()->get_all_registered() as $name => $block_type ) {
		if ( 0 !== strpos( $name, 'praxis/' ) ) {
			continue;
		}
		foreach ( $block_type->editor_script_handles as $handle ) {
			wp_set_script_translations( $handle, 'praxis', PRAXIS_DIR . '/languages' );
		}
	}
}
add_action( 'init', 'praxis_register_blocks' );

/**
 * Lets themes and plugins change a Praxis block's block.json before it's
 * registered, e.g. to turn off a support or add an attribute.
 *
 * The editor reads supports and attributes from the server, so changes made
 * here show up there too.
 *
 * @param array $metadata Block metadata read from block.json.
 * @return array
 */
function praxis_filter_block_metadata( $metadata ) {
	if ( empty( $metadata['name'] ) || 0 !== strpos( $metadata['name'], 'praxis/' ) ) {
		return $metadata;
	}

	/**
	 * Filters a Praxis block's metadata (its block.json) before registration.
	 *
	 * @param array  $metadata Block metadata.
	 * @param string $name     Block name, e.g. 'praxis/callout'.
	 */
	return (array) apply_filters( 'praxis_block_metadata', $metadata, $metadata['name'] );
}
add_filter( 'block_type_metadata', 'praxis_filter_block_metadata' );

/**
 * Renders dynamic Praxis blocks from a child theme's copy of render.php.
 *
 * A child theme overrides praxis/<name> by adding blocks/<name>/render.php.
 * The copy gets the same $attributes, $content and $block variables, and the
 * block's styles, scripts and saved content stay as they are.
 *
 * @param array $settings Block type settings.
 * @param array $metadata Block metadata read from block.json.
 * @return array
 */
function praxis_block_render_template( $settings, $metadata ) {
	if ( empty( $metadata['render'] ) || empty( $metadata['name'] ) || 0 !== strpos( $metadata['name'], 'praxis/' ) ) {
		return $settings;
	}

	$slug     = substr( $metadata['name'], strlen( 'praxis/' ) );
	$template = is_child_theme() ? locate_template( 'blocks/' . $slug . '/render.php' ) : '';

	/**
	 * Filters the file that renders a dynamic Praxis block.
	 *
	 * @param string $template Path to a render.php that replaces the block's
	 *                         own, or '' to keep it.
	 * @param string $name     Block name, e.g. 'praxis/callout'.
	 */
	$template = (string) apply_filters( 'praxis_block_render_template', $template, $metadata['name'] );

	if ( '' === $template || ! is_readable( $template ) ) {
		return $settings;
	}

	// Same as core's callback for "render": "file:./render.php". The template
	// reads $attributes, $content and $block.
	$settings['render_callback'] = static function ( $attributes, $content, $block ) use ( $template ) { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter
		ob_start();
		require $template;
		return ob_get_clean();
	};

	return $settings;
}
add_filter( 'block_type_metadata_settings', 'praxis_block_render_template', 10, 2 );

/**
 * Registers block styles for core blocks.
 *
 * Their CSS lives in assets/css/blocks/, so it loads only on pages that use
 * the block, and in the editor. Block styles that theme.json can express
 * (Card, Eyebrow, Inverse) are JSON files in styles/ instead.
 */
function praxis_register_block_styles() {
	register_block_style(
		'core/group',
		array(
			'name'  => 'praxis-sticky',
			'label' => __( 'Sticky header', 'praxis' ),
		)
	);

	register_block_style(
		'core/post-terms',
		array(
			'name'  => 'praxis-pills',
			'label' => __( 'Pills', 'praxis' ),
		)
	);

	register_block_style(
		'core/list',
		array(
			'name'  => 'praxis-checklist',
			'label' => __( 'Checklist', 'praxis' ),
		)
	);

	register_block_style(
		array( 'core/categories', 'core/latest-posts' ),
		array(
			'name'  => 'praxis-plain-list',
			'label' => __( 'Plain list', 'praxis' ),
		)
	);
}
add_action( 'init', 'praxis_register_block_styles' );

/**
 * Adds the Effects panel (Animate on scroll, Aurora background) to Groups
 * and Columns in the editor. See src/js/block-effects.js.
 */
function praxis_enqueue_block_effects() {
	$asset_file = PRAXIS_DIR . '/build/js/block-effects.asset.php';
	if ( ! file_exists( $asset_file ) ) {
		return;
	}

	$asset = require $asset_file;

	wp_enqueue_script( 'praxis-block-effects', PRAXIS_URI . '/build/js/block-effects.js', $asset['dependencies'], $asset['version'], true );
	wp_set_script_translations( 'praxis-block-effects', 'praxis', PRAXIS_DIR . '/languages' );
}
add_action( 'enqueue_block_editor_assets', 'praxis_enqueue_block_effects' );

/**
 * Turns a Query block flagged `praxisRelated` (the Related posts pattern)
 * into related posts on single views: posts of the same type that share the
 * current post's categories, or its tags when it only has the default
 * category, leaving out the current post. With nothing in common it shows
 * the latest posts.
 *
 * @param array    $query Query vars built from the Query block.
 * @param WP_Block $block The Post Template block.
 * @return array
 */
function praxis_related_posts_query( $query, $block ) {
	if ( empty( $block->context['query']['praxisRelated'] ) || ! is_singular() ) {
		return $query;
	}

	$post = get_queried_object();
	if ( ! $post instanceof WP_Post ) {
		return $query;
	}

	$query['post_type']           = $post->post_type;
	$query['ignore_sticky_posts'] = true;
	$query['post__not_in']        = array_merge( isset( $query['post__not_in'] ) ? (array) $query['post__not_in'] : array(), array( $post->ID ) );

	$categories = array_values( array_diff( wp_get_post_categories( $post->ID ), array( (int) get_option( 'default_category' ) ) ) );
	if ( $categories ) {
		$query['category__in'] = $categories;
		return $query;
	}

	$tags = wp_get_post_tags( $post->ID, array( 'fields' => 'ids' ) );
	if ( $tags && ! is_wp_error( $tags ) ) {
		$query['tag__in'] = $tags;
	}

	return $query;
}
add_filter( 'query_loop_block_query_vars', 'praxis_related_posts_query', 10, 2 );

/**
 * Adds a "Praxis" category to the block inserter.
 *
 * @param array $categories Existing block categories.
 * @return array
 */
function praxis_block_categories( $categories ) {
	array_unshift(
		$categories,
		array(
			'slug'  => 'praxis',
			'title' => __( 'Praxis', 'praxis' ),
		)
	);

	return $categories;
}
add_filter( 'block_categories_all', 'praxis_block_categories' );

/**
 * Shows an admin notice when blocks haven't been built yet.
 */
function praxis_missing_build_notice() {
	if ( file_exists( PRAXIS_DIR . '/build/blocks/blocks-manifest.php' ) || ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}

	printf(
		'<div class="notice notice-warning"><p>%s</p></div>',
		esc_html__( 'Praxis: custom blocks have not been built. Run `npm install && npm run build` in the theme directory.', 'praxis' )
	);
}
add_action( 'admin_notices', 'praxis_missing_build_notice' );

/**
 * Enqueues per-block stylesheets from assets/css/blocks/.
 *
 * A file named core-<block>.css or praxis-<block>.css is loaded only on pages
 * that contain core/<block> or praxis/<block>, and in the editor. Use it for
 * the few rules theme.json can't express. A child theme's own
 * assets/css/blocks/ works the same way and loads after the parent's.
 */
function praxis_enqueue_block_styles() {
	$themes = array(
		'praxis' => array( PRAXIS_DIR, PRAXIS_URI, PRAXIS_VERSION ),
	);
	if ( is_child_theme() ) {
		$themes['praxis-child'] = array( get_stylesheet_directory(), get_stylesheet_directory_uri(), wp_get_theme()->get( 'Version' ) );
	}

	foreach ( $themes as $prefix => $theme ) {
		list( $dir, $uri, $version ) = $theme;

		foreach ( (array) glob( $dir . '/assets/css/blocks/*.css' ) as $file ) {
			$slug = basename( $file, '.css' );
			if ( ! preg_match( '/^(core|praxis)-(.+)$/', $slug, $block ) ) {
				continue;
			}

			wp_enqueue_block_style(
				$block[1] . '/' . $block[2],
				array(
					'handle' => $prefix . '-' . $slug,
					'src'    => $uri . '/assets/css/blocks/' . $slug . '.css',
					'path'   => $file,
					'ver'    => $version,
				)
			);
		}
	}
}
add_action( 'init', 'praxis_enqueue_block_styles' );
