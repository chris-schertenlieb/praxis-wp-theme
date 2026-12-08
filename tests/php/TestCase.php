<?php
/**
 * Base test case: sets up Brain Monkey, stubs the WordPress functions the
 * tested code calls, and loads the theme files under test.
 *
 * @package Praxis
 */

namespace Praxis\Tests;

use Brain\Monkey;
use Brain\Monkey\Functions;
use PHPUnit\Framework\TestCase as BaseTestCase;

/**
 * Base class for Praxis unit tests.
 */
abstract class TestCase extends BaseTestCase {

	/**
	 * The palette the stubbed wp_get_global_settings() returns.
	 *
	 * @var array[]
	 */
	protected $palette = array(
		array(
			'slug'  => 'base',
			'color' => '#ffffff',
		),
		array(
			'slug'  => 'contrast',
			'color' => '#0b1220',
		),
		array(
			'slug'  => 'primary',
			'color' => '#003d3d',
		),
		array(
			'slug'  => 'accent',
			'color' => '#bef264',
		),
	);

	/**
	 * Sets up Brain Monkey and the stubs, and loads the theme files.
	 */
	protected function setUp(): void {
		parent::setUp();
		Monkey\setUp();

		Functions\stubEscapeFunctions();
		Functions\stubTranslationFunctions();
		Functions\when( 'wp_strip_all_tags' )->alias(
			function ( $text ) {
				return trim( strip_tags( $text ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.strip_tags_strip_tags
			}
		);
		Functions\when( 'sanitize_key' )->alias(
			function ( $key ) {
				return preg_replace( '/[^a-z0-9_\-]/', '', strtolower( (string) $key ) );
			}
		);
		Functions\when( 'sanitize_title' )->alias(
			function ( $title ) {
				return trim( preg_replace( '/[^a-z0-9]+/', '-', strtolower( (string) $title ) ), '-' );
			}
		);
		Functions\when( 'wp_list_pluck' )->alias(
			function ( $items, $field ) {
				return array_column( $items, $field );
			}
		);
		Functions\when( 'wp_get_global_settings' )->alias(
			function ( $path = array() ) {
				$palette = array( 'theme' => $this->palette );
				return array( 'color', 'palette', 'theme' ) === $path ? $palette['theme'] : $palette;
			}
		);
		Functions\when( 'get_post_types' )->justReturn(
			array(
				'post'       => (object) array( 'name' => 'post' ),
				'page'       => (object) array( 'name' => 'page' ),
				'attachment' => (object) array( 'name' => 'attachment' ),
			)
		);

		require_once PRAXIS_DIR . '/inc/settings.php';
		require_once PRAXIS_DIR . '/inc/overlay-header.php';
		require_once PRAXIS_DIR . '/inc/headings.php';
		require_once PRAXIS_DIR . '/inc/updates.php';
	}

	/**
	 * Tears down Brain Monkey.
	 */
	protected function tearDown(): void {
		Monkey\tearDown();
		parent::tearDown();
	}
}
