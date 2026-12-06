/**
 * Builds the installable theme zips: dist/praxis-<version>.zip and
 * dist/praxis-child-<version>.zip.
 *
 * Each zip holds one top-level folder named after the theme, which is what
 * Appearance → Themes → Add New → Upload expects. Files matching the theme's
 * .distignore (gitignore syntax) are left out.
 *
 * Run `npm run build` first; `npm run release` does both.
 *
 * Usage: node bin/zip.mjs
 */
import { existsSync, mkdirSync, readdirSync, readFileSync, rmSync } from 'node:fs';
import { join, relative, sep } from 'node:path';
import AdmZip from 'adm-zip';
import ignore from 'ignore';
import { ROOT, THEMES, fail, themeVersion } from './lib.mjs';

const DIST = join( ROOT, 'dist' );

/**
 * Lists every file under a folder, as forward-slash paths relative to it,
 * skipping anything the .distignore rules exclude.
 *
 * @param {string} base Theme folder.
 * @param {Object} ig   `ignore` instance with the theme's rules.
 * @return {string[]} Relative file paths, sorted.
 */
function listFiles( base, ig ) {
	const files = [];
	const walk = ( dir ) => {
		for ( const entry of readdirSync( dir, { withFileTypes: true } ) ) {
			const abs = join( dir, entry.name );
			const rel = relative( base, abs ).split( sep ).join( '/' );
			if ( entry.isDirectory() ) {
				if ( ! ig.ignores( `${ rel }/` ) ) {
					walk( abs );
				}
			} else if ( entry.isFile() && ! ig.ignores( rel ) ) {
				files.push( rel );
			}
		}
	};
	walk( base );
	return files.sort();
}

// The parent theme loads its blocks and editor scripts from build/.
if ( ! existsSync( join( ROOT, 'praxis/build/blocks/blocks-manifest.php' ) ) ) {
	fail( 'praxis/build/ is missing. Run `npm run build` first.' );
}

const versions = THEMES.map( themeVersion );
if ( new Set( versions ).size !== 1 ) {
	fail(
		`Theme versions differ (${ THEMES.map( ( t, i ) => `${ t } ${ versions[ i ] }` ).join( ', ' ) }). ` +
			'Run `npm run bump -- <version>` to line them up.'
	);
}

mkdirSync( DIST, { recursive: true } );

for ( const theme of THEMES ) {
	const base = join( ROOT, theme );
	const ig = ignore();
	const distignore = join( base, '.distignore' );
	if ( existsSync( distignore ) ) {
		ig.add( readFileSync( distignore, 'utf8' ) );
	}

	const files = listFiles( base, ig );
	const zip = new AdmZip();
	for ( const file of files ) {
		const folder = file.includes( '/' ) ? file.slice( 0, file.lastIndexOf( '/' ) ) : '';
		zip.addLocalFile( join( base, file ), folder ? `${ theme }/${ folder }` : theme );
	}

	const out = join( DIST, `${ theme }-${ themeVersion( theme ) }.zip` );
	rmSync( out, { force: true } );
	zip.writeZip( out );
	process.stdout.write( `${ relative( ROOT, out ).split( sep ).join( '/' ) }: ${ files.length } files\n` );
}
