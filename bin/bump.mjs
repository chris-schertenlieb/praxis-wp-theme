/**
 * Sets a new version everywhere it's recorded, so the themes, the build and
 * the changelog never disagree:
 *
 * - Version header in praxis/style.css and praxis-child/style.css
 * - Stable tag (and a changelog entry) in both readme.txt files
 * - praxis/package.json and its entry in package-lock.json
 * - Project-Id-Version in praxis/languages/praxis.pot
 * - CHANGELOG.md: [Unreleased] becomes the new version, dated today, under a
 *   fresh empty [Unreleased], and the compare links at the bottom follow.
 *
 * Usage: npm run bump -- <major|minor|patch|x.y.z>
 *
 * It only edits files. Review the diff, commit, then tag `v<version>` and
 * push the tag to publish a GitHub Release (.github/workflows/release.yml).
 */
import { execFileSync } from 'node:child_process';
import { readFileSync, writeFileSync } from 'node:fs';
import { join } from 'node:path';
import { ROOT, SEMVER, THEMES, fail, themeVersion } from './lib.mjs';

const REPO = 'https://github.com/chris-schertenlieb/praxis-wp-theme';

const arg = process.argv[ 2 ];
if ( ! arg ) {
	fail( 'Usage: npm run bump -- <major|minor|patch|x.y.z>' );
}

const current = themeVersion( 'praxis' );
let next = arg;
if ( [ 'major', 'minor', 'patch' ].includes( arg ) ) {
	const [ major, minor, patch ] = current.split( /[.-]/ ).map( Number );
	next = {
		major: `${ major + 1 }.0.0`,
		minor: `${ major }.${ minor + 1 }.0`,
		patch: `${ major }.${ minor }.${ patch + 1 }`,
	}[ arg ];
}
if ( ! SEMVER.test( next ) ) {
	fail( `"${ next }" is not a semantic version (x.y.z).` );
}
if ( next === current ) {
	fail( `Already at ${ current }.` );
}

// Local date, not UTC, so an evening release isn't dated tomorrow.
const now = new Date();
const today = [ now.getFullYear(), now.getMonth() + 1, now.getDate() ]
	.map( ( n ) => String( n ).padStart( 2, '0' ) )
	.join( '-' );

/**
 * Rewrites a file through a function, and fails if nothing changed, so a
 * moved header never goes unnoticed.
 *
 * @param {string}   file   Path relative to the repo root.
 * @param {Function} change Takes and returns the file's text.
 */
function edit( file, change ) {
	const path = join( ROOT, file );
	const before = readFileSync( path, 'utf8' );
	const after = change( before );
	if ( after === before ) {
		fail( `Nothing to update in ${ file }.` );
	}
	writeFileSync( path, after );
	process.stdout.write( `  ${ file }\n` );
}

process.stdout.write( `${ current } → ${ next }\n` );

for ( const theme of THEMES ) {
	edit( `${ theme }/style.css`, ( text ) => text.replace( /^(\s*Version:\s*)\S+/m, `$1${ next }` ) );

	edit( `${ theme }/readme.txt`, ( text ) => {
		text = text.replace( /^(Stable tag:\s*)\S+/m, `$1${ next }` );
		// Newest entry first, pointing at the full notes.
		const entry = `= ${ next } =\n* Released ${ today }. Full notes: ${ REPO }/blob/v${ next }/CHANGELOG.md\n\n`;
		if ( text.includes( '== Changelog ==' ) ) {
			return text.replace( /(== Changelog ==\n\n)/, `$1${ entry }` );
		}
		return text.replace( /(\n== Copyright ==|$)/, `\n== Changelog ==\n\n${ entry.trimEnd() }\n$1` );
	} );
}

edit( 'praxis/package.json', ( text ) => text.replace( /("version":\s*")[^"]+/, `$1${ next }` ) );

edit( 'package-lock.json', ( text ) =>
	text.replace( /(\n\t\t"praxis": \{\n\t\t\t"version": ")[^"]+/, `$1${ next }` )
);

edit( 'praxis/languages/praxis.pot', ( text ) =>
	text.replace( /("Project-Id-Version: Praxis )[^\\]+/, `$1${ next }` )
);

edit( 'CHANGELOG.md', ( text ) => {
	if ( ! /^## \[Unreleased\]$/m.test( text ) ) {
		fail( 'CHANGELOG.md has no "## [Unreleased]" heading.' );
	}
	text = text.replace( /^## \[Unreleased\]$/m, `## [Unreleased]\n\n## [${ next }] - ${ today }` );
	// Compare with the previous release if it was tagged (0.1.0 never was).
	const tagged = execFileSync( 'git', [ 'tag', '--list', `v${ current }` ], { cwd: ROOT, encoding: 'utf8' } ).trim();
	const link = tagged ? `${ REPO }/compare/v${ current }...v${ next }` : `${ REPO }/releases/tag/v${ next }`;
	return text.replace(
		/^\[Unreleased\]: .*$/m,
		`[Unreleased]: ${ REPO }/compare/v${ next }...HEAD\n[${ next }]: ${ link }`
	);
} );

process.stdout.write( `\nNext: review the diff, commit, then\n  git tag v${ next }\n  git push origin v${ next }\n` );
