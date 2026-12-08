<?php
/**
 * Recommended plugins: the list shown on Appearance → Praxis, with each
 * plugin's install status. Installing and activating happen in the browser
 * through core's /wp/v2/plugins REST endpoint, so core's capability checks
 * and DISALLOW_FILE_MODS apply. There's no install code here.
 *
 * @package Praxis
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Returns the recommended plugins, sorted by name.
 *
 * @return array[] Each with 'slug' (WordPress.org slug, '' when not published),
 *                 'name', 'description' and 'coming_soon'.
 */
function praxis_recommended_plugins() {
	$plugins = array(
		array(
			'slug'        => 'antispam-bee',
			'name'        => 'Antispam Bee',
			'description' => __( 'Blocks comment spam without CAPTCHAs or an outside account.', 'praxis' ),
		),
		array(
			'slug'        => 'complianz-gdpr',
			'name'        => 'Complianz',
			'description' => __( 'Cookie consent and privacy documents, for sites with analytics or embeds.', 'praxis' ),
		),
		array(
			'slug'        => 'contact-form-7',
			'name'        => 'Contact Form 7',
			'description' => __( 'Contact forms.', 'praxis' ),
		),
		array(
			'slug'        => 'create-block-theme',
			'name'        => 'Create Block Theme',
			'description' => __( 'Saves Site Editor changes into the theme’s files, or exports the theme as a zip, with no code.', 'praxis' ),
		),
		array(
			'slug'        => 'flamingo',
			'name'        => 'Flamingo',
			'description' => __( 'Saves Contact Form 7 messages in wp-admin.', 'praxis' ),
		),
		array(
			'slug'        => '',
			'name'        => 'Praxis Environment Indicator',
			'description' => __( 'Shows which environment (local, staging or production) you’re working in.', 'praxis' ),
			'coming_soon' => true,
		),
		array(
			'slug'        => 'redirection',
			'name'        => 'Redirection',
			'description' => __( 'Manages redirects and logs pages that aren’t found.', 'praxis' ),
		),
		array(
			'slug'        => 'search-with-typesense',
			'name'        => 'Search with Typesense',
			'description' => __( 'Fast, typo-tolerant search, styled by Praxis. Needs a Typesense server (Typesense Cloud or self-hosted).', 'praxis' ),
		),
		array(
			'slug'        => 'shortpixel-image-optimiser',
			'name'        => 'ShortPixel Image Optimizer',
			'description' => __( 'Compresses images and creates WebP and AVIF versions.', 'praxis' ),
		),
		array(
			'slug'        => 'stream',
			'name'        => 'Stream',
			'description' => __( 'Logs who changed what in wp-admin.', 'praxis' ),
		),
		array(
			'slug'        => 'urban-insight-promobar',
			'name'        => 'Urban Insight Promobar',
			'description' => __( 'A dismissible announcement bar at the top of the site, with scheduling.', 'praxis' ),
		),
		array(
			'slug'        => 'wordfence',
			'name'        => 'Wordfence',
			'description' => __( 'Firewall, malware scanner and login security.', 'praxis' ),
		),
		array(
			'slug'        => 'wp-mail-smtp',
			'name'        => 'WP Mail SMTP',
			'description' => __( 'Sends site email through an SMTP or email service, so it arrives.', 'praxis' ),
		),
		array(
			'slug'        => 'duplicate-post',
			'name'        => 'Yoast Duplicate Post',
			'description' => __( 'Copies posts and pages, or rewrites and republishes them.', 'praxis' ),
		),
		array(
			'slug'        => 'wordpress-seo',
			'name'        => 'Yoast SEO',
			'description' => __( 'SEO titles and descriptions, XML sitemaps and structured data.', 'praxis' ),
		),
	);

	/**
	 * Filters the recommended plugins on Appearance → Praxis.
	 *
	 * @param array[] $plugins Each with 'slug' (WordPress.org slug), 'name',
	 *                         'description' and optionally 'coming_soon' (shown
	 *                         but not installable).
	 */
	$plugins = (array) apply_filters( 'praxis_recommended_plugins', $plugins );

	$plugins = array_values(
		array_filter(
			array_map(
				function ( $plugin ) {
					$plugin                = wp_parse_args(
						(array) $plugin,
						array(
							'slug'        => '',
							'name'        => '',
							'description' => '',
							'coming_soon' => false,
						)
					);
					$plugin['slug']        = sanitize_key( $plugin['slug'] );
					$plugin['coming_soon'] = (bool) $plugin['coming_soon'] || '' === $plugin['slug'];
					return $plugin;
				},
				$plugins
			),
			function ( $plugin ) {
				return '' !== $plugin['name'];
			}
		)
	);

	usort(
		$plugins,
		function ( $a, $b ) {
			return strnatcasecmp( $a['name'], $b['name'] );
		}
	);

	return $plugins;
}

/**
 * Returns the recommended plugins with their status on this site, plus what
 * the current user may do, for the settings page.
 *
 * @return array With 'plugins' (each plugin plus 'url', 'plugin', the REST
 *               id of the installed plugin or '', and 'status': 'not-installed',
 *               'inactive' or 'active'), 'canInstall', 'canActivate' and
 *               'fileMods' (false when DISALLOW_FILE_MODS is set).
 */
function praxis_get_recommended_plugins_status() {
	if ( ! function_exists( 'get_plugins' ) ) {
		require_once ABSPATH . 'wp-admin/includes/plugin.php';
	}

	$installed = array();
	foreach ( array_keys( get_plugins() ) as $file ) {
		$dir = dirname( $file );
		if ( '.' !== $dir && ! isset( $installed[ $dir ] ) ) {
			$installed[ $dir ] = $file;
		}
	}

	$plugins = array();
	foreach ( praxis_recommended_plugins() as $plugin ) {
		$file = $plugin['slug'] && isset( $installed[ $plugin['slug'] ] ) ? $installed[ $plugin['slug'] ] : '';

		$status = 'not-installed';
		if ( $file ) {
			$status = is_plugin_active( $file ) ? 'active' : 'inactive';
		}

		$plugins[] = $plugin + array(
			'url'    => $plugin['slug'] ? 'https://wordpress.org/plugins/' . $plugin['slug'] . '/' : '',
			'plugin' => $file ? preg_replace( '/\.php$/', '', $file ) : '',
			'status' => $status,
		);
	}

	$file_mods = wp_is_file_mod_allowed( 'praxis_recommended_plugins' );

	return array(
		'plugins'     => $plugins,
		'canInstall'  => $file_mods && current_user_can( 'install_plugins' ),
		'canActivate' => current_user_can( 'activate_plugins' ),
		'fileMods'    => $file_mods,
	);
}
