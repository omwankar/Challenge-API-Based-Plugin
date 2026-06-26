/**
 * Copy block.json into the build output after compilation.
 */

const fs = require( 'fs' );
const path = require( 'path' );

const source = path.join( __dirname, '..', 'blocks', 'data-table', 'block.json' );
const destination = path.join(
	__dirname,
	'..',
	'build',
	'blocks',
	'data-table',
	'block.json'
);

fs.mkdirSync( path.dirname( destination ), { recursive: true } );
fs.copyFileSync( source, destination );

console.log( 'Copied block.json to build output.' );
