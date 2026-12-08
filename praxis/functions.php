<?php
/**
 * Praxis functions and definitions.
 *
 * @package Praxis
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'PRAXIS_VERSION', wp_get_theme( get_template() )->get( 'Version' ) );
define( 'PRAXIS_DIR', get_template_directory() );
define( 'PRAXIS_URI', get_template_directory_uri() );

require_once PRAXIS_DIR . '/inc/setup.php';
require_once PRAXIS_DIR . '/inc/settings.php';
require_once PRAXIS_DIR . '/inc/accents.php';
require_once PRAXIS_DIR . '/inc/overlay-header.php';
require_once PRAXIS_DIR . '/inc/blocks.php';
require_once PRAXIS_DIR . '/inc/headings.php';
require_once PRAXIS_DIR . '/inc/patterns.php';
require_once PRAXIS_DIR . '/inc/starter-content.php';
require_once PRAXIS_DIR . '/inc/typesense.php';
require_once PRAXIS_DIR . '/inc/plugins.php';
require_once PRAXIS_DIR . '/inc/updates.php';

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	require_once PRAXIS_DIR . '/inc/cli.php';
}
