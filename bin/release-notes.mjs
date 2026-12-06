/**
 * Prints one version's section of CHANGELOG.md (without its heading), for
 * the GitHub Release body.
 *
 * Usage: node bin/release-notes.mjs <x.y.z>
 */
import { readFileSync } from 'node:fs';
import { join } from 'node:path';
import { ROOT, fail } from './lib.mjs';

const version = process.argv[ 2 ];
if ( ! version ) {
	fail( 'Usage: node bin/release-notes.mjs <x.y.z>' );
}

const lines = readFileSync( join( ROOT, 'CHANGELOG.md' ), 'utf8' ).split( '\n' );
const start = lines.findIndex( ( line ) => line.startsWith( `## [${ version }]` ) );
if ( start === -1 ) {
	fail( `CHANGELOG.md has no "## [${ version }]" section.` );
}

let end = lines.findIndex( ( line, i ) => i > start && ( line.startsWith( '## ' ) || /^\[[^\]]+\]: /.test( line ) ) );
if ( end === -1 ) {
	end = lines.length;
}

process.stdout.write( `${ lines.slice( start + 1, end ).join( '\n' ).trim() }\n` );
