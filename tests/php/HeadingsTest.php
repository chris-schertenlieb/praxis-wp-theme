<?php
/**
 * Tests for heading ids and the Table of Contents list (inc/headings.php).
 *
 * @package Praxis
 */

namespace Praxis\Tests;

/**
 * Headings tests.
 */
class HeadingsTest extends TestCase {

	public function test_unique_heading_ids_get_numbered_suffixes() {
		$used = array();

		$this->assertSame( 'intro', praxis_unique_heading_id( 'Intro', $used ) );
		$this->assertSame( 'intro-2', praxis_unique_heading_id( 'Intro', $used ) );
		$this->assertSame( 'intro-3', praxis_unique_heading_id( 'Intro', $used ) );
		$this->assertSame( 'section', praxis_unique_heading_id( '', $used ) );
		$this->assertSame( 'section-2', praxis_unique_heading_id( '!!!', $used ) );
	}

	public function test_heading_text_strips_tags_and_collapses_whitespace() {
		$this->assertSame( 'Q&A time', praxis_heading_text( "<h2>Q&amp;A\n  <em>time</em></h2>" ) );
	}

	public function test_toc_nests_headings_under_the_closest_lower_level() {
		$headings = array(
			array(
				'level' => 2,
				'id'    => 'a',
				'text'  => 'A',
			),
			array(
				'level' => 3,
				'id'    => 'b',
				'text'  => 'B',
			),
			array(
				'level' => 3,
				'id'    => 'c',
				'text'  => 'C',
			),
			array(
				'level' => 2,
				'id'    => 'd',
				'text'  => 'D',
			),
			// A skipped level still nests under the H2 before it.
			array(
				'level' => 4,
				'id'    => 'e',
				'text'  => 'E',
			),
		);

		$list = '<ul class="wp-block-praxis-table-of-contents__list">';
		$this->assertSame(
			$list . '<li><a href="#a">A</a>' . $list . '<li><a href="#b">B</a></li><li><a href="#c">C</a></li></ul></li>'
			. '<li><a href="#d">D</a>' . $list . '<li><a href="#e">E</a></li></ul></li></ul>',
			praxis_toc_list( $headings )
		);
	}

	public function test_toc_escapes_text_and_supports_ordered_lists() {
		$headings = array(
			array(
				'level' => 2,
				'id'    => 'q-a',
				'text'  => 'Q&A',
			),
		);

		$this->assertSame(
			'<ol class="wp-block-praxis-table-of-contents__list"><li><a href="#q-a">Q&amp;A</a></li></ol>',
			praxis_toc_list( $headings, 'ol' )
		);
	}
}
