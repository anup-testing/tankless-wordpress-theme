/**
 * Checks that block markup opens in the editor without "This block contains unexpected or invalid content".
 *
 * Parses, with WordPress's own block library and the built Tankless blocks:
 * - every block's default content,
 * - every theme pattern, published page, post and synced pattern,
 * - or, when files are named, only those files.
 *
 * Needs a local WordPress with the theme active, WP-CLI and Playwright's Chromium. No login: the editor scripts are
 * loaded into a blank page.
 *
 *   npm run build && npm run verify:blocks [-- file.html …]
 */
/* eslint-disable no-console */
const { execFileSync } = require( 'child_process' );
const fs = require( 'fs' );
const path = require( 'path' );
const { chromium } = require( '@playwright/test' );

const theme = path.resolve( __dirname, '..' );
const wp = ( ...args ) =>
	execFileSync( 'wp', args, {
		cwd: theme,
		encoding: 'utf8',
		maxBuffer: 64 * 1024 * 1024,
	} );

const files = process.argv.slice( 2 );
const data = JSON.parse(
	wp(
		'eval-file',
		'bin/verify-blocks-data.php',
		files.length ? 'defaults-only' : 'all'
	)
);

files.forEach( ( file ) => {
	data.contents[ file ] = fs.readFileSync( file, 'utf8' );
} );

( async () => {
	const browser = await chromium.launch();
	const page = await browser.newPage();
	const url = `${ data.home }/__verify-blocks__`;
	const errors = [];

	page.on( 'pageerror', ( error ) => errors.push( error.message ) );
	await page.route( url, ( route ) =>
		route.fulfill( {
			contentType: 'text/html',
			body: `<!doctype html><meta charset="utf-8">${ data.scripts }`,
		} )
	);
	await page.goto( url, { waitUntil: 'load' } );

	const report = await page.evaluate( ( contents ) => {
		const { blocks, blockLibrary } = window.wp;
		blockLibrary.registerCoreBlocks();

		// The theme's block scripts register after the core blocks.
		return new Promise( ( resolve ) => {
			const load = ( src ) =>
				new Promise( ( done, fail ) => {
					const script = document.createElement( 'script' );
					script.src = src;
					script.onload = done;
					script.onerror = () => fail( new Error( src ) );
					document.head.append( script );
				} );

			window.themeScripts
				.reduce(
					( chain, src ) => chain.then( () => load( src ) ),
					Promise.resolve()
				)
				.then( () => {
					const problems = [];
					const walk = ( list, source ) =>
						list.forEach( ( block ) => {
							if (
								block.name === 'core/missing' ||
								! block.isValid
							) {
								problems.push(
									`${ source }: ${
										block.attributes.originalName ||
										block.name
									}\n    ${ (
										block.originalContent || ''
									).slice( 0, 240 ) }`
								);
							}
							walk( block.innerBlocks, source );
						} );

					Object.entries( contents ).forEach( ( [ source, html ] ) =>
						walk( blocks.parse( html ), source )
					);
					resolve( {
						problems,
						registered: blocks
							.getBlockTypes()
							.filter( ( type ) =>
								type.name.startsWith( 'tankless/' )
							).length,
					} );
				} );
		} );
	}, data.contents );

	await browser.close();

	console.log(
		`${ Object.keys( data.contents ).length } sources checked, ${
			report.registered
		} Tankless blocks registered.`
	);
	errors.forEach( ( error ) => console.log( `script error: ${ error }` ) );
	report.problems.forEach( ( problem ) => console.log( problem ) );

	if ( report.problems.length || errors.length || ! report.registered ) {
		process.exitCode = 1;
	}
} )();
