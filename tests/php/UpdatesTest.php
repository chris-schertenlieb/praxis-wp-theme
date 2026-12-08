<?php
/**
 * Tests for theme updates from GitHub Releases (inc/updates.php).
 *
 * @package Praxis
 */

namespace Praxis\Tests;

use Brain\Monkey\Filters;
use Brain\Monkey\Functions;

/**
 * Update checker tests.
 */
class UpdatesTest extends TestCase {

	/**
	 * Builds a GitHub release as the REST API returns it.
	 *
	 * @param array $overrides Fields to change.
	 * @return array
	 */
	private function release( $overrides = array() ) {
		return array_merge(
			array(
				'tag_name'   => 'v1.2.0',
				'html_url'   => 'https://github.com/owner/repo/releases/tag/v1.2.0',
				'draft'      => false,
				'prerelease' => false,
				'assets'     => array(
					array(
						'name'                 => 'praxis-child-1.2.0.zip',
						'browser_download_url' => 'https://github.com/owner/repo/releases/download/v1.2.0/praxis-child-1.2.0.zip',
					),
					array(
						'name'                 => 'praxis-1.2.0.zip',
						'browser_download_url' => 'https://github.com/owner/repo/releases/download/v1.2.0/praxis-1.2.0.zip',
					),
				),
			),
			$overrides
		);
	}

	public function test_reads_the_repository_from_a_github_url() {
		$this->assertSame( 'owner/repo', praxis_update_repo( 'https://github.com/owner/repo' ) );
		$this->assertSame( 'owner/repo', praxis_update_repo( 'https://github.com/owner/repo/' ) );
		$this->assertSame( 'owner/my.repo', praxis_update_repo( 'https://github.com/owner/my.repo.git' ) );
		$this->assertSame( '', praxis_update_repo( 'https://gitlab.com/owner/repo' ) );
		$this->assertSame( '', praxis_update_repo( 'https://github.com/owner' ) );
		$this->assertSame( '', praxis_update_repo( 'https://github.com/owner/repo/releases' ) );
		$this->assertSame( '', praxis_update_repo( '' ) );
	}

	public function test_offers_the_parent_theme_zip_of_the_release() {
		$this->assertSame(
			array(
				'theme'   => 'praxis',
				'version' => '1.2.0',
				'url'     => 'https://github.com/owner/repo/releases/tag/v1.2.0',
				'package' => 'https://github.com/owner/repo/releases/download/v1.2.0/praxis-1.2.0.zip',
			),
			praxis_update_from_release( $this->release(), 'praxis' )
		);
	}

	public function test_ignores_drafts_prereleases_and_releases_without_the_zip() {
		$this->assertFalse( praxis_update_from_release( $this->release( array( 'draft' => true ) ), 'praxis' ) );
		$this->assertFalse( praxis_update_from_release( $this->release( array( 'prerelease' => true ) ), 'praxis' ) );
		$this->assertFalse( praxis_update_from_release( $this->release( array( 'assets' => array() ) ), 'praxis' ) );
		$this->assertFalse( praxis_update_from_release( $this->release( array( 'tag_name' => 'v2.0.0' ) ), 'praxis' ) );
		$this->assertFalse( praxis_update_from_release( array(), 'praxis' ) );
	}

	public function test_answers_only_for_the_active_parent_theme() {
		Functions\when( 'get_template' )->justReturn( 'praxis' );
		Functions\when( 'get_site_transient' )->justReturn(
			array(
				'repo'    => 'owner/repo',
				'release' => $this->release(),
			)
		);

		$headers = array( 'UpdateURI' => 'https://github.com/owner/repo' );

		$update = praxis_check_for_update( false, $headers, 'praxis' );
		$this->assertSame( '1.2.0', $update['version'] );

		$this->assertFalse( praxis_check_for_update( false, $headers, 'other-theme' ) );
		$this->assertFalse( praxis_check_for_update( false, array( 'UpdateURI' => 'https://example.com/' ), 'praxis' ) );
	}

	public function test_can_be_switched_off() {
		Functions\when( 'get_template' )->justReturn( 'praxis' );
		Filters\expectApplied( 'praxis_github_updates' )->once()->andReturn( false );

		$this->assertFalse( praxis_check_for_update( false, array( 'UpdateURI' => 'https://github.com/owner/repo' ), 'praxis' ) );
	}
}
