<?php
/**
 * Theme updates from GitHub Releases.
 *
 * The `Update URI` header in style.css points WordPress at the theme's GitHub
 * repository. Core then asks the `update_themes_github.com` filter about the
 * theme instead of WordPress.org, and this file answers it from the latest
 * GitHub Release: if its version is newer, Dashboard → Updates and
 * Appearance → Themes offer the release's praxis-<version>.zip, and the
 * theme's auto-update switch works too.
 *
 * Drafts and pre-releases are ignored. Release zips are built and attached
 * by .github/workflows/release.yml.
 *
 * Only the active theme is checked, since this file is part of it. Remove the
 * `Update URI` header (and this file) for a build submitted to WordPress.org,
 * which delivers updates itself.
 *
 * @package Praxis
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Reads "owner/repo" from a GitHub repository URL.
 *
 * @param string $uri A URL such as https://github.com/owner/repo.
 * @return string "owner/repo", or '' when it isn't a GitHub repository URL.
 */
function praxis_update_repo( $uri ) {
	if ( preg_match( '#^https://github\.com/([A-Za-z0-9_.-]+)/([A-Za-z0-9_.-]+?)(?:\.git)?/?$#', trim( (string) $uri ), $match ) ) {
		return $match[1] . '/' . $match[2];
	}

	return '';
}

/**
 * Turns a GitHub Release (as the REST API returns it) into the update data
 * core's `update_themes_{$hostname}` filter expects.
 *
 * @param array  $release    Decoded release from the GitHub API.
 * @param string $stylesheet The theme's directory name.
 * @return array|false Update data, or false when the release can't be used:
 *                     a draft or pre-release, or one without the theme zip.
 */
function praxis_update_from_release( $release, $stylesheet ) {
	if ( ! is_array( $release ) || empty( $release['tag_name'] ) || ! empty( $release['draft'] ) || ! empty( $release['prerelease'] ) ) {
		return false;
	}

	$version = ltrim( (string) $release['tag_name'], 'vV' );
	$zip     = 'praxis-' . $version . '.zip';

	foreach ( isset( $release['assets'] ) ? (array) $release['assets'] : array() as $asset ) {
		if ( isset( $asset['name'], $asset['browser_download_url'] ) && $zip === $asset['name'] ) {
			return array(
				'theme'   => $stylesheet,
				'version' => $version,
				'url'     => isset( $release['html_url'] ) ? (string) $release['html_url'] : '',
				'package' => (string) $asset['browser_download_url'],
			);
		}
	}

	return false;
}

/**
 * Fetches the latest published release of a GitHub repository, cached for
 * six hours (one hour after a failed request). "Check again" on
 * Dashboard → Updates skips the cache.
 *
 * @param string $repo "owner/repo".
 * @return array|null Decoded release, or null when there's none or GitHub
 *                    couldn't be reached.
 */
function praxis_update_latest_release( $repo ) {
	$cached = get_site_transient( 'praxis_update_release' );
	$force  = ! empty( $_GET['force-check'] ) && current_user_can( 'update_themes' ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only, same as core.
	if ( ! $force && is_array( $cached ) && isset( $cached['repo'] ) && $repo === $cached['repo'] ) {
		return $cached['release'];
	}

	$response = wp_remote_get(
		'https://api.github.com/repos/' . $repo . '/releases/latest',
		array(
			'timeout' => 10,
			'headers' => array(
				'Accept'     => 'application/vnd.github+json',
				// GitHub requires a user agent. Core's default includes the site URL.
				'User-Agent' => 'WordPress/' . get_bloginfo( 'version' ),
			),
		)
	);

	$release = null;
	if ( ! is_wp_error( $response ) && 200 === wp_remote_retrieve_response_code( $response ) ) {
		$body    = json_decode( wp_remote_retrieve_body( $response ), true );
		$release = is_array( $body ) ? $body : null;
	}

	set_site_transient(
		'praxis_update_release',
		array(
			'repo'    => $repo,
			'release' => $release,
		),
		$release ? 6 * HOUR_IN_SECONDS : HOUR_IN_SECONDS
	);

	return $release;
}

/**
 * Answers core's update check for the active Praxis theme.
 *
 * @param array|false $update     Update data from an earlier callback, or false.
 * @param array       $theme_data The theme's headers.
 * @param string      $stylesheet The theme's directory name.
 * @return array|false
 */
function praxis_check_for_update( $update, $theme_data, $stylesheet ) {
	if ( false !== $update || get_template() !== $stylesheet ) {
		return $update;
	}

	/**
	 * Filters whether Praxis checks GitHub for theme updates.
	 *
	 * @param bool $enabled Default true.
	 */
	if ( ! apply_filters( 'praxis_github_updates', true ) ) {
		return $update;
	}

	$repo = praxis_update_repo( isset( $theme_data['UpdateURI'] ) ? $theme_data['UpdateURI'] : '' );
	if ( '' === $repo ) {
		return $update;
	}

	$release = praxis_update_latest_release( $repo );

	return $release ? praxis_update_from_release( $release, $stylesheet ) : $update;
}
add_filter( 'update_themes_github.com', 'praxis_check_for_update', 10, 3 );

/**
 * Drops the cached release whenever core clears its own update data, e.g.
 * after a theme is installed, updated or deleted.
 */
function praxis_clear_update_cache() {
	delete_site_transient( 'praxis_update_release' );
}
add_action( 'delete_site_transient_update_themes', 'praxis_clear_update_cache' );
