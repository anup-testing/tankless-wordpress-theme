/**
 * Prints the height of every section of a page next to the same page of the static reference site, and optionally
 * saves a screenshot of each section.
 *
 *   node bin/compare-sections.js <page> <reference-dir> [output-dir]
 *
 * SITE_URL overrides the local address.
 */
/* eslint-disable no-console */
const fs = require( 'fs' );
const path = require( 'path' );
const { chromium } = require( '@playwright/test' );

const BASE = process.env.SITE_URL || 'http://localhost/TanklessBlock';
const [ name, reference, out ] = process.argv.slice( 2 );

if ( ! reference ) {
	console.log(
		'Usage: node bin/compare-sections.js <page> <reference-dir> [output-dir]'
	);
	process.exit( 1 );
}

( async () => {
	const browser = await chromium.launch();
	const sources = {
		wp: name === 'home' ? `${ BASE }/` : `${ BASE }/${ name }/`,
		ref: `file://${ path.resolve(
			reference,
			name === 'home' ? 'index.html' : `${ name }.html`
		) }`,
	};

	if ( out ) {
		fs.mkdirSync( out, { recursive: true } );
	}

	for ( const width of [ 1440, 390 ] ) {
		for ( const [ label, url ] of Object.entries( sources ) ) {
			const context = await browser.newContext( {
				viewport: { width, height: 900 },
				reducedMotion: 'reduce',
			} );
			await context.addInitScript( () =>
				window.localStorage.setItem( 'theme', 'light' )
			);
			const page = await context.newPage();
			await page.goto( url, { waitUntil: 'load' } );
			await page.evaluate( async () => {
				document
					.querySelectorAll( 'img[loading="lazy"]' )
					.forEach( ( image ) => ( image.loading = 'eager' ) );
				await document.fonts.ready;
			} );
			await page.waitForTimeout( 1500 );

			const sections = await page.$$( 'main section' );
			const heights = [];

			for ( const [ i, section ] of sections.entries() ) {
				const box = await section.boundingBox();
				heights.push( Math.round( box.height ) );

				if ( out ) {
					await section.screenshot( {
						path: `${ out }/${ label }-${ width }-${ i }.png`,
						animations: 'disabled',
					} );
				}
			}

			console.log( width, label.padEnd( 3 ), heights.join( ' ' ) );
			await context.close();
		}
	}

	await browser.close();
} )();
