<?php
/**
 * Tests for the overlay header's hero detection (inc/overlay-header.php).
 *
 * @package Praxis
 */

namespace Praxis\Tests;

/**
 * Overlay header tests.
 */
class OverlayHeaderTest extends TestCase {

	/**
	 * Builds a parsed block.
	 *
	 * @param string|null $name   Block name.
	 * @param array       $attrs  Attributes.
	 * @param array       $inner  Inner blocks.
	 * @param string      $html   Inner HTML.
	 * @return array
	 */
	private function block( $name, $attrs = array(), $inner = array(), $html = '<div>x</div>' ) {
		return array(
			'blockName'   => $name,
			'attrs'       => $attrs,
			'innerBlocks' => $inner,
			'innerHTML'   => $html,
		);
	}

	public function test_is_dark_uses_relative_luminance() {
		$this->assertTrue( praxis_overlay_is_dark( '#000000' ) );
		$this->assertTrue( praxis_overlay_is_dark( '#0b1220' ) );
		$this->assertFalse( praxis_overlay_is_dark( '#ffffff' ) );
		$this->assertFalse( praxis_overlay_is_dark( '#fff' ) );
		$this->assertFalse( praxis_overlay_is_dark( '#bef264' ) );
	}

	public function test_resolves_hex_and_palette_colors() {
		$this->assertSame( '#123456', praxis_overlay_resolve_color( '#123456' ) );
		$this->assertSame( '#0b1220', praxis_overlay_resolve_color( 'contrast' ) );
		$this->assertSame( '#ffffff', praxis_overlay_resolve_color( 'var:preset|color|base' ) );
		$this->assertNull( praxis_overlay_resolve_color( 'missing' ) );
		$this->assertNull( praxis_overlay_resolve_color( '' ) );
	}

	public function test_full_width_cover_is_dark_unless_marked_light() {
		$this->assertSame( 'dark', praxis_overlay_hero_tone( $this->block( 'core/cover', array( 'align' => 'full' ) ) ) );
		$this->assertSame(
			'light',
			praxis_overlay_hero_tone(
				$this->block(
					'core/cover',
					array(
						'align'  => 'full',
						'isDark' => false,
					)
				)
			)
		);
	}

	public function test_only_full_width_blocks_are_heroes() {
		$this->assertNull( praxis_overlay_hero_tone( $this->block( 'core/cover' ) ) );
		$this->assertNull(
			praxis_overlay_hero_tone(
				$this->block(
					'core/group',
					array(
						'align'     => 'wide',
						'className' => 'is-style-section-inverse',
					)
				)
			)
		);
	}

	public function test_group_tone_follows_its_background() {
		$this->assertSame(
			'dark',
			praxis_overlay_hero_tone(
				$this->block(
					'core/group',
					array(
						'align'     => 'full',
						'className' => 'is-style-section-inverse',
					)
				)
			)
		);
		$this->assertSame(
			'light',
			praxis_overlay_hero_tone(
				$this->block(
					'core/group',
					array(
						'align'           => 'full',
						'backgroundColor' => 'base',
					)
				)
			)
		);
		$this->assertSame(
			'dark',
			praxis_overlay_hero_tone(
				$this->block(
					'core/group',
					array(
						'align' => 'full',
						'style' => array( 'color' => array( 'background' => '#0b1220' ) ),
					)
				)
			)
		);
	}

	public function test_section_styles_count_as_their_background_color() {
		$this->assertSame(
			'dark',
			praxis_overlay_hero_tone(
				$this->block(
					'core/group',
					array(
						'align'     => 'full',
						'className' => 'is-style-section-primary',
					)
				)
			)
		);

		// An explicit background color wins over the section style.
		$this->assertSame(
			'light',
			praxis_overlay_hero_tone(
				$this->block(
					'core/group',
					array(
						'align'           => 'full',
						'className'       => 'is-style-section-primary',
						'backgroundColor' => 'base',
					)
				)
			)
		);
	}

	public function test_group_without_a_background_is_not_a_hero() {
		$this->assertNull( praxis_overlay_hero_tone( $this->block( 'core/group', array( 'align' => 'full' ) ) ) );
	}

	public function test_scan_skips_the_header_and_whitespace_and_enters_plain_groups() {
		$blocks = array(
			$this->block( null, array(), array(), "\n\n" ),
			$this->block(
				'core/template-part',
				array(
					'slug' => 'header',
					'area' => 'header',
				)
			),
			$this->block( 'core/paragraph', array(), array(), '<p> </p>' ),
			$this->block(
				'core/group',
				array( 'tagName' => 'main' ),
				array( $this->block( 'core/cover', array( 'align' => 'full' ) ) )
			),
		);

		$this->assertSame(
			array(
				'type' => 'hero',
				'tone' => 'dark',
			),
			praxis_overlay_scan( $blocks )
		);
	}

	public function test_scan_reports_post_content_first() {
		$this->assertSame( array( 'type' => 'content' ), praxis_overlay_scan( array( $this->block( 'core/post-content' ) ) ) );
	}

	public function test_scan_stops_at_any_other_block() {
		$blocks = array(
			$this->block( 'core/heading' ),
			$this->block( 'core/cover', array( 'align' => 'full' ) ),
		);

		$this->assertSame( array( 'type' => 'none' ), praxis_overlay_scan( $blocks ) );
	}
}
