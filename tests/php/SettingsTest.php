<?php
/**
 * Tests for settings sanitization (inc/settings.php).
 *
 * @package Praxis
 */

namespace Praxis\Tests;

/**
 * Settings tests.
 */
class SettingsTest extends TestCase {

	public function test_missing_values_fall_back_to_defaults() {
		$this->assertSame( praxis_default_settings(), praxis_sanitize_settings( null ) );
		$this->assertSame( praxis_default_settings(), praxis_sanitize_settings( array() ) );
	}

	public function test_accent_color_must_be_in_the_palette() {
		$this->assertSame( 'accent', praxis_sanitize_settings( array( 'accentColor' => 'accent' ) )['accentColor'] );
		$this->assertSame( 'primary', praxis_sanitize_settings( array( 'accentColor' => 'hotpink' ) )['accentColor'] );
		$this->assertSame( 'primary', praxis_sanitize_settings( array( 'accentColor' => '' ) )['accentColor'] );
	}

	public function test_excluded_post_types_must_exist_and_can_use_the_overlay() {
		$settings = praxis_sanitize_settings(
			array( 'headerOverlayExcluded' => array( 'post', 'post', 'nope', 'attachment', 'PAGE' ) )
		);

		$this->assertSame( array( 'post', 'page' ), $settings['headerOverlayExcluded'] );
	}

	public function test_scrim_must_be_a_known_strength() {
		$this->assertSame( 'strong', praxis_sanitize_settings( array( 'headerScrim' => 'strong' ) )['headerScrim'] );
		$this->assertSame( 'none', praxis_sanitize_settings( array( 'headerScrim' => 'none' ) )['headerScrim'] );
		$this->assertSame( 'normal', praxis_sanitize_settings( array( 'headerScrim' => 'blinding' ) )['headerScrim'] );
	}

	public function test_booleans_are_cast_and_unknown_keys_dropped() {
		$settings = praxis_sanitize_settings(
			array(
				'blockAccents'  => 0,
				'headerOverlay' => '1',
				'somethingElse' => 'x',
			)
		);

		$this->assertFalse( $settings['blockAccents'] );
		$this->assertTrue( $settings['headerOverlay'] );
		$this->assertArrayNotHasKey( 'somethingElse', $settings );
	}
}
