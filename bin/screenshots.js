/**
 * Full-page screenshots of the site's pages, to compare the design before and after a change.
 *
 *   npm run screenshots -- <output-dir> [page,page…]
 *   node bin/compare-screenshots.js <before-dir> <after-dir> <diff-dir>
 *
 * SITE_URL overrides the local address. Motion is reduced and videos are hidden, so two runs of the same page match.
 */
/* eslint-disable no-console */
const fs = require( 'fs' );
const { chromium } = require( '@playwright/test' );

const BASE = process.env.SITE_URL || 'http://localhost/TanklessBlock';
const PAGES = {
	home: '/',
	homev2: '/homev2/',
	installation: '/installation/',
	repair: '/repair/',
	maintenance: '/maintenance/',
	about: '/about/',
	blog: '/blog/',
	contact: '/contact-us/',
	post: '/how-do-tankless-water-heaters-work/',
	notfound: '/does-not-exist-404/',
};
const WIDTHS = [ 1440, 768, 390 ];
const MODES = [ 'light', 'dark' ];

const [ out, list ] = process.argv.slice( 2 );

if ( ! out ) {
	console.log( 'Usage: node bin/screenshots.js <output-dir> [page,page…]' );
	process.exit( 1 );
}

async function shoot( context, name, key ) {
	const page = await context.newPage();
	const errors = [];

	page.on( 'pageerror', ( error ) => errors.push( error.message ) );
	page.on( 'response', ( response ) => {
		if ( response.status() >= 400 ) {
			errors.push( `${ response.status() } ${ response.url() }` );
		}
	} );
	await page.goto( BASE + PAGES[ name ], {
		waitUntil: 'load',
		timeout: 60000,
	} );
	await page.evaluate( async () => {
		document
			.querySelectorAll( 'img[loading="lazy"]' )
			.forEach( ( image ) => ( image.loading = 'eager' ) );
		for ( let y = 0; y < document.body.scrollHeight; y += 400 ) {
			window.scrollTo( 0, y );
			await new Promise( ( done ) => setTimeout( done, 40 ) );
		}
		window.scrollTo( 0, 0 );
		await document.fonts.ready;
	} );
	await page
		.waitForLoadState( 'networkidle', { timeout: 15000 } )
		.catch( () => {} );
	await page.evaluate( () =>
		document.querySelectorAll( 'video' ).forEach( ( video ) => {
			video.pause();
			video.removeAttribute( 'autoplay' );
			video.style.visibility = 'hidden';
		} )
	);
	await page.waitForTimeout( 1200 );
	await page.screenshot( {
		path: `${ out }/${ key }.png`,
		fullPage: true,
		animations: 'disabled',
	} );

	const result = {
		height: await page.evaluate( () => document.body.scrollHeight ),
		errors: [ ...new Set( errors ) ],
	};
	await page.close();

	return result;
}

( async () => {
	const names = list ? list.split( ',' ) : Object.keys( PAGES );
	const report = {};

	fs.mkdirSync( out, { recursive: true } );
	const browser = await chromium.launch();

	for ( const mode of MODES ) {
		for ( const width of WIDTHS ) {
			const context = await browser.newContext( {
				viewport: { width, height: 900 },
				reducedMotion: 'reduce',
			} );
			await context.addInitScript(
				( theme ) => window.localStorage.setItem( 'theme', theme ),
				mode
			);

			for ( const name of names ) {
				const key = `${ name }-${ width }-${ mode }`;
				report[ key ] = await shoot( context, name, key );
				report[ key ].errors.forEach( ( error ) =>
					console.log( `${ key }: ${ error }` )
				);
			}

			await context.close();
		}
	}

	await browser.close();

	const file = `${ out }/report.json`;
	const previous = fs.existsSync( file )
		? JSON.parse( fs.readFileSync( file ) )
		: {};
	fs.writeFileSync(
		file,
		JSON.stringify( { ...previous, ...report }, null, 1 )
	);
	console.log( `${ Object.keys( report ).length } screenshots in ${ out }` );
} )();
