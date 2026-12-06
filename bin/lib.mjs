/**
 * Shared helpers for the release scripts in bin/.
 */
import { readFileSync } from 'node:fs';
import { dirname, join } from 'node:path';
import { fileURLToPath } from 'node:url';

export const ROOT = join( dirname( fileURLToPath( import.meta.url ) ), '..' );

/** The themes that are released, in build order. */
export const THEMES = [ 'praxis', 'praxis-child' ];

/**
 * Reads the Version header from a theme's style.css.
 *
 * @param {string} theme Theme folder name.
 * @return {string} The version, e.g. "0.3.0".
 */
export function themeVersion( theme ) {
	const css = readFileSync( join( ROOT, theme, 'style.css' ), 'utf8' );
	const match = css.match( /^\s*Version:\s*(\S+)/m );
	if ( ! match ) {
		throw new Error( `${ theme }/style.css has no Version header.` );
	}
	return match[ 1 ];
}

/** Semantic version, without build metadata: 1.2.3 or 1.2.3-rc.1. */
export const SEMVER = /^\d+\.\d+\.\d+(?:-[0-9A-Za-z.-]+)?$/;

/**
 * Prints a message and exits with an error code.
 *
 * @param {string} message What went wrong.
 */
export function fail( message ) {
	process.stderr.write( `Error: ${ message }\n` );
	process.exit( 1 );
}
