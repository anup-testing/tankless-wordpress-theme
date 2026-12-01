/**
 * Compares two folders written by bin/screenshots.js and writes an image of every difference.
 *
 *   node bin/compare-screenshots.js <before-dir> <after-dir> <diff-dir>
 *
 * Full-page screenshots decode to hundreds of megabytes, so identical files are skipped without decoding them and each
 * other pair is compared in its own short-lived process. Run one comparison at a time.
 */
/* eslint-disable no-console */
const { execFileSync } = require( 'child_process' );
const fs = require( 'fs' );
const { PNG } = require( 'pngjs' );
const pixelmatch = require( 'pixelmatch' );

const crop = ( source, width, height ) => {
	if ( source.width === width && source.height === height ) {
		return source;
	}

	const target = new PNG( { width, height } );
	PNG.bitblt( source, target, 0, 0, width, height, 0, 0 );

	return target;
};

/**
 * Prints a line and writes the difference image when two screenshots differ.
 *
 * @param {string} beforeFile Earlier screenshot.
 * @param {string} afterFile  Later screenshot.
 * @param {string} diffFile   Where to write the difference image.
 * @param {string} name       Name to print.
 */
function comparePair( beforeFile, afterFile, diffFile, name ) {
	const a = PNG.sync.read( fs.readFileSync( beforeFile ) );
	const b = PNG.sync.read( fs.readFileSync( afterFile ) );
	const width = Math.min( a.width, b.width );
	const height = Math.min( a.height, b.height );
	const diff = new PNG( { width, height } );
	const pixels = pixelmatch(
		crop( a, width, height ).data,
		crop( b, width, height ).data,
		diff.data,
		width,
		height,
		{ threshold: 0.1 }
	);

	if ( ! pixels && a.width === b.width && a.height === b.height ) {
		return;
	}

	let first = -1;

	for ( let i = 0; i < diff.data.length; i += 4 ) {
		const [ red, green, blue ] = diff.data.subarray( i, i + 3 );

		if ( red === 255 && green === 0 && blue === 0 ) {
			first = Math.floor( i / 4 / width );
			break;
		}
	}

	const percent = ( ( 100 * pixels ) / width / height ).toFixed( 2 );
	console.log(
		`${ name }  ${ percent }%  ${ a.width }x${ a.height } -> ${ b.width }x${ b.height }  first difference at y=${ first }`
	);
	fs.writeFileSync( diffFile, PNG.sync.write( diff ) );
}

function compareFolders( before, after, out ) {
	const files = fs
		.readdirSync( after )
		.filter( ( name ) => name.endsWith( '.png' ) );
	let different = 0;
	let missing = 0;

	fs.mkdirSync( out, { recursive: true } );

	for ( const file of files ) {
		const beforeFile = `${ before }/${ file }`;
		const afterFile = `${ after }/${ file }`;

		if ( ! fs.existsSync( beforeFile ) ) {
			console.log( `${ file }  not in ${ before }` );
			missing++;
			continue;
		}

		if (
			fs.readFileSync( beforeFile ).equals( fs.readFileSync( afterFile ) )
		) {
			continue;
		}

		const output = execFileSync(
			process.execPath,
			[
				__filename,
				'--pair',
				beforeFile,
				afterFile,
				`${ out }/${ file }`,
				file,
			],
			{ encoding: 'utf8' }
		);

		if ( output ) {
			process.stdout.write( output );
			different++;
		}
	}

	console.log( `${ different } of ${ files.length - missing } differ` );
}

const args = process.argv.slice( 2 );

if ( args[ 0 ] === '--pair' ) {
	comparePair( ...args.slice( 1 ) );
} else if ( args.length === 3 ) {
	compareFolders( ...args );
} else {
	console.log(
		'Usage: node bin/compare-screenshots.js <before-dir> <after-dir> <diff-dir>'
	);
	process.exit( 1 );
}
