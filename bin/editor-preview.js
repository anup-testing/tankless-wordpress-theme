/**
 * Screenshot of a page in the block editor's canvas, without signing in: WordPress's block editor components render
 * the page's blocks, with the editor's styles, inside a blank page.
 *
 *   npm run build && node bin/editor-preview.js <page-slug> <output.png> [width] [insert]
 *
 * With `insert`, a new copy of every section block is inserted instead of showing the page's content (the page still
 * supplies the editor's settings). Prints each top-level block with the number of blocks inside it, and any element
 * wider than the canvas.
 */
/* eslint-disable no-console */
const { execFileSync } = require( 'child_process' );
const path = require( 'path' );
const { chromium } = require( '@playwright/test' );

const [ slug, output, width = '1280', mode ] = process.argv.slice( 2 );

if ( ! output ) {
	console.log(
		'Usage: node bin/editor-preview.js <page-slug> <output.png> [width] [insert]'
	);
	process.exit( 1 );
}

const data = JSON.parse(
	execFileSync( 'wp', [ 'eval-file', 'bin/editor-preview-data.php', slug ], {
		cwd: path.resolve( __dirname, '..' ),
		encoding: 'utf8',
		maxBuffer: 64 * 1024 * 1024,
	} )
);

( async () => {
	const browser = await chromium.launch();
	const page = await browser.newPage( {
		viewport: { width: Number( width ), height: 900 },
		reducedMotion: 'reduce',
	} );
	const url = `${ data.home }/__editor-preview__`;
	const errors = [];

	page.on( 'pageerror', ( error ) => errors.push( error.message ) );
	await page.route( url, ( route ) =>
		route.fulfill( {
			contentType: 'text/html',
			body: `<!doctype html><meta charset="utf-8"><style>body{margin:0}#editor,#editor div{width:100%}#editor iframe{width:100%;border:0;display:block;flex:1}</style><div id="editor"></div>${ data.scripts }`,
		} )
	);
	await page.goto( url, { waitUntil: 'load' } );

	await page.evaluate(
		async ( { content, settings, insert } ) => {
			const { element, blocks, blockEditor, blockLibrary } = window.wp;
			blockLibrary.registerCoreBlocks();

			for ( const src of window.themeScripts ) {
				await new Promise( ( done, fail ) => {
					const script = document.createElement( 'script' );
					script.src = src;
					script.onload = done;
					script.onerror = () => fail( new Error( src ) );
					document.head.append( script );
				} );
			}

			const h = element.createElement;
			const initial = insert
				? blocks
						.getBlockTypes()
						.filter( ( type ) =>
							type.name.startsWith( 'tankless/' )
						)
						.map( ( type ) => blocks.createBlock( type.name ) )
				: blocks.parse( content );

			function Editor() {
				const [ value, setValue ] = element.useState( initial );
				window.editorBlocks = value;

				return h(
					blockEditor.BlockEditorProvider,
					{
						value,
						settings,
						onInput: setValue,
						onChange: setValue,
					},
					h(
						blockEditor.BlockCanvas,
						{ height: '900px', styles: settings.styles },
						h( blockEditor.BlockList, {
							className:
								'wp-block-post-content is-layout-constrained has-global-padding',
							// The theme's content and wide widths, so blocks can be wide or full width.
							layout: {
								type: 'constrained',
								...settings.__experimentalFeatures?.layout,
							},
						} )
					)
				);
			}

			element
				.createRoot( document.getElementById( 'editor' ) )
				.render( h( Editor ) );
		},
		{
			content: data.content,
			settings: data.settings,
			insert: mode === 'insert',
		}
	);

	const frameElement = await page.waitForSelector( 'iframe' );
	await frameElement.evaluate( ( node, value ) => {
		node.style.width = `${ value }px`;
		node.style.minWidth = `${ value }px`;
	}, Number( width ) );
	const frame = await frameElement.contentFrame();
	await frame.waitForSelector( '.is-root-container > *' );
	await page.waitForLoadState( 'networkidle' ).catch( () => {} );

	// Grow the canvas to the whole page, so one screenshot shows all of it.
	const height = await frame.evaluate( () => document.body.scrollHeight );
	await page.setViewportSize( { width: Number( width ), height: 900 } );
	await frameElement.evaluate( ( node, value ) => {
		node.style.height = `${ value }px`;
		node.parentElement.style.height = `${ value }px`;
	}, height );
	await page.setViewportSize( { width: Number( width ), height } );
	await page.waitForTimeout( 1500 );
	await page.screenshot( { path: output, fullPage: true } );

	const report = await frame.evaluate( () => ( {
		height: document.body.scrollHeight,
		canvas: document.documentElement.clientWidth,
		scrollWidth: document.documentElement.scrollWidth,
		wide: [ ...document.querySelectorAll( '.is-root-container *' ) ]
			.filter(
				( node ) =>
					node.getBoundingClientRect().right >
					document.documentElement.clientWidth + 1
			)
			.slice( 0, 5 )
			.map( ( node ) => node.className.toString().slice( 0, 80 ) ),
	} ) );

	const inserted = await page.evaluate( () =>
		window.editorBlocks.map( ( block ) => {
			const { serialize, parse } = window.wp.blocks;
			const [ saved ] = parse( serialize( [ block ] ) );

			return `${ block.name }: ${
				block.innerBlocks.length
			} inside, class "${ block.attributes.className || '' }", anchor "${
				block.attributes.anchor || ''
			}", valid ${ saved.isValid }`;
		} )
	);

	await browser.close();
	inserted.forEach( ( line ) => console.log( line ) );
	console.log( JSON.stringify( report ) );
	errors.forEach( ( error ) => console.log( `script error: ${ error }` ) );
} )();
