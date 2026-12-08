<?php
/**
 * Theme settings and the Appearance → Praxis page.
 *
 * Settings are one option, `praxis_settings`, registered with show_in_rest
 * so the React page in src/js/settings.js reads and saves it through the
 * core /wp/v2/settings endpoint. Design settings stay in Styles; this page is
 * for theme behaviour that the Site Editor has no place for, plus version
 * info, the sample content reset (POST praxis/v1/starter-content) and links
 * to the Site Editor and the docs.
 *
 * @package Praxis
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const PRAXIS_SETTINGS_OPTION = 'praxis_settings';

/**
 * Returns the default settings.
 *
 * @return array
 */
function praxis_default_settings() {
	return array(
		'blockAccents'          => true,
		'accentColor'           => 'primary',
		// Off by default, so updating Praxis never changes existing pages.
		'headerOverlay'         => false,
		// Post types left out; anything not listed (new ones included) is on.
		'headerOverlayExcluded' => array(),
		// How strongly the overlay header's scrim shades the hero behind it.
		'headerScrim'           => 'normal',
	);
}

/**
 * Returns one setting, falling back to its default.
 *
 * @param string $key Setting name, e.g. 'blockAccents'.
 * @return mixed
 */
function praxis_get_setting( $key ) {
	$settings = get_option( PRAXIS_SETTINGS_OPTION, array() );
	$settings = ( is_array( $settings ) ? $settings : array() ) + praxis_default_settings();

	return isset( $settings[ $key ] ) ? $settings[ $key ] : null;
}

/**
 * Registers the settings option, exposed to the REST API.
 */
function praxis_register_settings() {
	register_setting(
		'praxis',
		PRAXIS_SETTINGS_OPTION,
		array(
			'type'              => 'object',
			'description'       => __( 'Praxis theme settings.', 'praxis' ),
			'default'           => praxis_default_settings(),
			'sanitize_callback' => 'praxis_sanitize_settings',
			'show_in_rest'      => array(
				'schema' => array(
					'type'                 => 'object',
					'additionalProperties' => false,
					'properties'           => array(
						'blockAccents'          => array( 'type' => 'boolean' ),
						'accentColor'           => array( 'type' => 'string' ),
						'headerOverlay'         => array( 'type' => 'boolean' ),
						'headerOverlayExcluded' => array(
							'type'  => 'array',
							'items' => array( 'type' => 'string' ),
						),
						'headerScrim'           => array(
							'type' => 'string',
							'enum' => array_keys( praxis_overlay_scrim_strengths() ),
						),
					),
				),
			),
		)
	);
}
add_action( 'init', 'praxis_register_settings' );

/**
 * Sanitizes the settings option.
 *
 * @param mixed $value Submitted value.
 * @return array
 */
function praxis_sanitize_settings( $value ) {
	$value    = is_array( $value ) ? $value : array();
	$defaults = praxis_default_settings();
	$accent   = isset( $value['accentColor'] ) ? sanitize_key( $value['accentColor'] ) : '';
	$palette  = wp_list_pluck( praxis_get_palette(), 'slug' );

	// Only accept colors from the palette (when there is one to check against).
	if ( '' === $accent || ( $palette && ! in_array( $accent, $palette, true ) ) ) {
		$accent = $defaults['accentColor'];
	}

	// Only keep post types that exist and can use the overlay.
	$excluded = isset( $value['headerOverlayExcluded'] ) ? array_map( 'sanitize_key', (array) $value['headerOverlayExcluded'] ) : array();
	$excluded = array_values( array_intersect( array_unique( $excluded ), array_keys( praxis_overlay_public_post_types() ) ) );

	$scrim = isset( $value['headerScrim'] ) ? sanitize_key( $value['headerScrim'] ) : '';
	if ( ! array_key_exists( $scrim, praxis_overlay_scrim_strengths() ) ) {
		$scrim = $defaults['headerScrim'];
	}

	return array(
		'blockAccents'          => isset( $value['blockAccents'] ) ? (bool) $value['blockAccents'] : $defaults['blockAccents'],
		'accentColor'           => $accent,
		'headerOverlay'         => isset( $value['headerOverlay'] ) ? (bool) $value['headerOverlay'] : $defaults['headerOverlay'],
		'headerOverlayExcluded' => $excluded,
		'headerScrim'           => $scrim,
	);
}

/**
 * Returns the active theme palette as a list of slug, name and color.
 *
 * @return array[]
 */
function praxis_get_palette() {
	$palette = wp_get_global_settings( array( 'color', 'palette', 'theme' ) );

	return is_array( $palette ) ? array_values( $palette ) : array();
}

/**
 * Adds Appearance → Praxis.
 */
function praxis_add_settings_page() {
	add_theme_page(
		__( 'Praxis', 'praxis' ),
		__( 'Praxis', 'praxis' ),
		'manage_options',
		'praxis',
		'praxis_render_settings_page'
	);
}
add_action( 'admin_menu', 'praxis_add_settings_page' );

/**
 * Prints the settings page shell. The React app in src/js/settings.js
 * renders into it.
 */
function praxis_render_settings_page() {
	// The notice shows only if the settings app doesn't load (it replaces it).
	printf(
		'<div class="wrap"><h1>%1$s</h1><div id="praxis-settings"><div class="notice notice-warning inline"><p>%2$s</p></div></div></div>',
		esc_html__( 'Praxis', 'praxis' ),
		esc_html__( 'The settings page could not load. If you installed Praxis from its source code, run npm run build in the theme folder, or install it from a release zip instead.', 'praxis' )
	);
}

/**
 * Loads the settings app on its own page only.
 *
 * @param string $hook_suffix Current admin page.
 */
function praxis_enqueue_settings_page( $hook_suffix ) {
	if ( 'appearance_page_praxis' !== $hook_suffix ) {
		return;
	}

	$asset_file = PRAXIS_DIR . '/build/js/settings.asset.php';
	if ( ! file_exists( $asset_file ) ) {
		return;
	}

	$asset = require $asset_file;

	wp_enqueue_script( 'praxis-settings', PRAXIS_URI . '/build/js/settings.js', $asset['dependencies'], $asset['version'], true );
	wp_set_script_translations( 'praxis-settings', 'praxis', PRAXIS_DIR . '/languages' );
	wp_add_inline_script(
		'praxis-settings',
		'window.praxisSettingsPage = ' . wp_json_encode(
			array(
				'palette'     => praxis_get_palette(),
				'defaults'    => praxis_default_settings(),
				'postTypes'   => array_values(
					array_map(
						function ( $type ) {
							return array(
								'slug'  => $type->name,
								'label' => $type->labels->name,
							);
						},
						praxis_overlay_public_post_types()
					)
				),
				'versions'    => praxis_get_versions(),
				'links'       => praxis_get_settings_links(),
				'starter'     => praxis_get_starter_content_status(),
				'recommended' => praxis_get_recommended_plugins_status(),
			)
		) . ';',
		'before'
	);
	wp_enqueue_style( 'wp-components' );
}
add_action( 'admin_enqueue_scripts', 'praxis_enqueue_settings_page' );

/**
 * Returns the versions shown on the settings page.
 *
 * @return array[] List of rows with a 'label' and a 'version'.
 */
function praxis_get_versions() {
	$versions = array(
		array(
			'label'   => wp_get_theme( get_template() )->get( 'Name' ),
			'version' => PRAXIS_VERSION,
		),
	);

	if ( is_child_theme() ) {
		$child      = wp_get_theme();
		$versions[] = array(
			/* translators: %s: Child theme name. */
			'label'   => sprintf( __( '%s (child theme)', 'praxis' ), $child->get( 'Name' ) ),
			'version' => $child->get( 'Version' ),
		);
	}

	$versions[] = array(
		'label'   => __( 'WordPress', 'praxis' ),
		'version' => get_bloginfo( 'version' ),
	);

	return $versions;
}

/**
 * Returns the Site Editor and documentation links shown on the settings page.
 *
 * @return array With 'siteEditor' (URL), and 'editor' and 'docs', each a
 *               list of 'label' and 'url'.
 */
function praxis_get_settings_links() {
	$editor = array(
		array(
			'label' => __( 'Styles', 'praxis' ),
			'url'   => admin_url( 'site-editor.php?p=%2Fstyles' ),
		),
		array(
			'label' => __( 'Templates', 'praxis' ),
			'url'   => admin_url( 'site-editor.php?p=%2Ftemplate' ),
		),
		array(
			'label' => __( 'Patterns', 'praxis' ),
			'url'   => admin_url( 'site-editor.php?p=%2Fpattern' ),
		),
		array(
			'label' => __( 'Navigation', 'praxis' ),
			'url'   => admin_url( 'site-editor.php?p=%2Fnavigation' ),
		),
	);

	// Docs for the installed version, not whatever is on main.
	$repo = untrailingslashit( wp_get_theme( get_template() )->get( 'ThemeURI' ) );
	$tree = $repo . '/blob/v' . PRAXIS_VERSION;
	$docs = array();

	if ( $repo ) {
		$docs[] = array(
			'label' => __( 'Designer guide', 'praxis' ),
			'url'   => $tree . '/docs/designer-guide.md',
		);
		$docs[] = array(
			'label' => __( 'Developer docs', 'praxis' ),
			'url'   => $tree . '/README.md',
		);
		$docs[] = array(
			'label' => __( 'Child theme guide', 'praxis' ),
			'url'   => $tree . '/praxis-child/README.md',
		);
	}

	return array(
		'siteEditor' => admin_url( 'site-editor.php' ),
		'editor'     => $editor,
		'docs'       => $docs,
		'start'      => praxis_get_getting_started_steps(),
	);
}

/**
 * Returns the Getting started steps shown at the top of the settings page.
 *
 * @return array[] Each with a 'title', 'text' and optional 'url' and
 *                 'linkLabel'.
 */
function praxis_get_getting_started_steps() {
	return array(
		array(
			'title'     => __( 'Pick a look', 'praxis' ),
			'text'      => __( 'Choose a style variation, then adjust the palette and fonts. Every page follows.', 'praxis' ),
			'url'       => admin_url( 'site-editor.php?p=%2Fstyles' ),
			'linkLabel' => __( 'Open Styles', 'praxis' ),
		),
		array(
			'title'     => __( 'Choose a header and footer', 'praxis' ),
			'text'      => __( 'In a template, select the header or footer and choose Replace in its toolbar to try the other designs.', 'praxis' ),
			'url'       => admin_url( 'site-editor.php?p=%2Fpattern&postType=wp_template_part' ),
			'linkLabel' => __( 'Open template parts', 'praxis' ),
		),
		array(
			'title'     => __( 'Make the pages yours', 'praxis' ),
			'text'      => __( 'The sample pages are built from patterns: change the words and images, or start a new page from a page pattern.', 'praxis' ),
			'url'       => admin_url( 'edit.php?post_type=page' ),
			'linkLabel' => __( 'Open Pages', 'praxis' ),
		),
		array(
			'title' => __( 'Style sections and blocks', 'praxis' ),
			'text'  => __( 'Select a block and open the Styles tab: section styles like Inverse recolor whole bands, and Groups have Effects such as Animate on scroll.', 'praxis' ),
		),
		array(
			'title'     => __( 'Set up the menus', 'praxis' ),
			'text'      => __( 'Edit the Primary and Footer menus that the header and footer use.', 'praxis' ),
			'url'       => admin_url( 'site-editor.php?p=%2Fnavigation' ),
			'linkLabel' => __( 'Open Navigation', 'praxis' ),
		),
		array(
			'title' => __( 'Add the plugins you need', 'praxis' ),
			'text'  => __( 'Install any of the recommended plugins below in one click.', 'praxis' ),
		),
	);
}

/**
 * Returns the sample pages that still exist, for the settings page.
 *
 * @return array With 'installed' (whether starter content has run) and
 *               'pages', a list of 'key', 'title', 'url', 'editUrl' and
 *               'isFrontPage'.
 */
function praxis_get_starter_content_status() {
	$starter = get_option( PRAXIS_STARTER_OPTION );
	$ids     = is_array( $starter ) && ! empty( $starter['pages'] ) ? $starter['pages'] : array();
	$pages   = array();

	foreach ( $ids as $key => $page_id ) {
		if ( ! praxis_sample_post_exists( $ids, $key, 'page' ) ) {
			continue;
		}

		$pages[] = array(
			'key'         => $key,
			'title'       => get_post_field( 'post_title', $page_id ),
			'url'         => get_permalink( $page_id ),
			'editUrl'     => get_edit_post_link( $page_id, 'raw' ),
			'isFrontPage' => 'page' === get_option( 'show_on_front' ) && (int) get_option( 'page_on_front' ) === (int) $page_id,
		);
	}

	return array(
		'installed' => false !== $starter,
		'pages'     => $pages,
	);
}

/**
 * Registers the route the settings page uses to install or reset the
 * starter content. It does the same as `wp praxis starter-content --force`.
 */
function praxis_register_settings_routes() {
	register_rest_route(
		'praxis/v1',
		'/starter-content',
		array(
			'methods'             => WP_REST_Server::CREATABLE,
			'callback'            => 'praxis_rest_reset_starter_content',
			'permission_callback' => function () {
				return current_user_can( 'manage_options' );
			},
		)
	);
}
add_action( 'rest_api_init', 'praxis_register_settings_routes' );

/**
 * Installs or resets the starter content.
 *
 * @return WP_REST_Response The new starter content status.
 */
function praxis_rest_reset_starter_content() {
	praxis_install_starter_content( true );

	return rest_ensure_response( praxis_get_starter_content_status() );
}
